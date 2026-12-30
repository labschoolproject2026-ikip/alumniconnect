<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Broadcast;
use App\Models\BroadcastRecipient;
use App\Models\Notification;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Angkatan;
use App\Models\Questionnaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BroadcastController extends Controller
{
    /** Jenis penerima yang bisa dipilih admin. Dipakai juga oleh view. */
    public const TIPE = [
        'alumni'  => 'Alumni',
        'student' => 'Siswa Aktif',
        'teacher' => 'Guru',
        'all'     => 'Semua User',
    ];

    /** Kata benda per jenis penerima — untuk ringkasan filter & pesan error. */
    private const TIPE_NOUN = [
        'alumni'  => 'alumni',
        'student' => 'siswa aktif',
        'teacher' => 'guru',
        'all'     => 'user',
    ];

    /** Batas jumlah penerima yang boleh dipilih di mode manual. */
    private const MAX_MANUAL = 200;

    public function index()
    {
        $jurusan    = Jurusan::orderBy('name')->get();
        $angkatan   = Angkatan::orderByDesc('tahun')->get();
        $tipe       = self::TIPE;
        $kuesioner  = $this->activeQuestionnaires()->orderBy('title')->get(['id', 'title']);
        $broadcasts = Broadcast::with('sender')->withCount([
            'recipients as sent_count' => fn ($q) => $q->where('status', 'sent'),
        ])->latest()->take(15)->get();

        // Pulihkan pilihan manual kalau validasi sebelumnya gagal
        $oldPicked = collect();
        if (old('mode') === 'manual') {
            $ids = array_filter((array) old('user_ids', []), 'is_numeric');
            if ($ids) {
                $oldPicked = User::with(['class.jurusan', 'class.angkatan'])
                    ->whereIn('id', $ids)->get()
                    ->map(fn ($u) => [
                        'id'             => $u->id,
                        'name'           => $u->name,
                        'email'          => $u->email,
                        'role'           => $u->role,
                        'student_status' => $u->student_status,
                        'label'          => $this->userLabel($u),
                    ])->values();
            }
        }

        return view('admin.broadcast', compact('jurusan', 'angkatan', 'broadcasts', 'tipe', 'oldPicked', 'kuesioner'));
    }

    // AJAX: jumlah penerima sesuai filter/pilihan (tanpa mengirim apa pun)
    public function count(Request $r)
    {
        return response()->json(['count' => $this->recipientQuery($r)->count()]);
    }

    // AJAX: daftar calon penerima untuk mode "pilih penerima tertentu"
    public function search(Request $r)
    {
        $term = trim((string) $r->input('q', ''));

        $query = $this->baseQuery($r)->with(['class.jurusan', 'class.angkatan']);

        if ($term !== '') {
            $query->where(function ($w) use ($term) {
                $w->where('name', 'like', '%' . $term . '%')
                  ->orWhere('email', 'like', '%' . $term . '%');
            });
        }

        $users = $query->orderBy('name')->limit(25)->get();

        return response()->json([
            'data' => $users->map(fn ($u) => [
                'id'             => $u->id,
                'name'           => $u->name,
                'email'          => $u->email,
                'role'           => $u->role,
                'student_status' => $u->student_status,
                'label'          => $this->userLabel($u),
            ])->values(),
        ]);
    }

    public function send(Request $r)
    {
        $r->validate([
            'subject'    => 'required|string|max:150',
            'message'    => 'required|string|max:5000',
            'mode'       => 'nullable|in:filter,manual',
            'role_type'  => 'nullable|in:' . implode(',', array_keys(self::TIPE)),
            'status'     => 'nullable|in:semua,belum_kuesioner,profil_belum',
            'user_ids'   => 'nullable|array|max:' . self::MAX_MANUAL,
            'user_ids.*' => 'integer|exists:users,id',
            'questionnaire_id' => [
                'exclude_unless:status,belum_kuesioner',
                Rule::excludeIf(fn () => $r->input('mode') === 'manual' || ! $this->isStudentScope($this->resolveType($r))),
                'required',
                Rule::exists('questionnaires', 'id')->where('is_active', true)->whereNull('archived_at'),
            ],
        ], [
            'questionnaire_id.required' => 'Pilih kuesioner terlebih dahulu.',
            'questionnaire_id.exists'   => 'Kuesioner yang dipilih sudah tidak aktif.',
            'subject.required'  => 'Judul wajib diisi.',
            'message.required'  => 'Isi pesan wajib diisi.',
            'user_ids.max'      => 'Maksimal ' . self::MAX_MANUAL . ' penerima sekali kirim.',
            'user_ids.*.exists' => 'Ada penerima yang tidak ditemukan.',
        ]);

        if ($r->input('mode') === 'manual' && ! count((array) $r->input('user_ids', []))) {
            return back()->withInput()->with('error', 'Pilih minimal satu penerima dulu.');
        }

        $recipients = $this->recipientQuery($r)->get(['users.id', 'name', 'email']);

        if ($recipients->isEmpty()) {
            return back()->withInput()->with('error', $this->emptyMessage($r));
        }

        $broadcast = Broadcast::create([
            'sender_id'        => auth()->id(),
            'subject'          => $r->subject,
            'message'          => $r->message,
            'filter_summary'   => $this->filterSummary($r, $recipients->count()),
            'recipients_count' => $recipients->count(),
        ]);

        // Masukkan ke antrean (bulk insert — cepat, tidak timeout)
        $now  = now();
        $rows = $recipients->map(fn ($u) => [
            'broadcast_id' => $broadcast->id,
            'user_id'      => $u->id,
            'email'        => $u->email,
            'name'         => $u->name,
            'status'       => 'pending',
            'created_at'   => $now,
            'updated_at'   => $now,
        ])->all();
        foreach (array_chunk($rows, 500) as $chunk) {
            BroadcastRecipient::insert($chunk);
        }

        // Notifikasi di website untuk setiap penerima (proses 6.0 Kelola Notifikasi)
        $notif = $recipients->map(fn ($u) => [
            'user_id'    => $u->id,
            'title'      => 'Pesan dari Sekolah',
            'message'    => $r->subject,
            'is_read'    => false,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();
        foreach (array_chunk($notif, 500) as $chunk) {
            Notification::insert($chunk);
        }

        // Kirim sebagian langsung untuk umpan balik instan; sisanya dikirim bertahap otomatis.
        try { Artisan::call('broadcast:send', ['--limit' => 5]); } catch (\Throwable $e) {}

        return back()->with('success',
            'Broadcast dibuat untuk ' . $recipients->count() . ' penerima. '
            . 'Sebagian email langsung dikirim, sisanya diproses otomatis di latar belakang.');
    }

    // Hapus satu riwayat broadcast (penerima ikut terhapus via cascade DB)
    public function destroy(Broadcast $broadcast)
    {
        $broadcast->delete();
        return back()->with('success', 'Riwayat broadcast dihapus.');
    }

    // Hapus semua riwayat broadcast
    public function destroyAll()
    {
        Broadcast::query()->delete();
        return back()->with('success', 'Semua riwayat broadcast dihapus.');
    }

    // ── Query dasar: user aktif yang punya email, di luar pengirim ──
    private function baseQuery(Request $r)
    {
        $q = User::query()
            ->whereNotNull('email')
            ->where('email', '!=', '');

        // Jangan kirim ke diri sendiri
        if ($me = auth()->id()) {
            $q->where('id', '!=', $me);
        }

        switch ($this->resolveType($r)) {
            case 'student':
                $q->where('role', 'student')->where('student_status', '!=', 'graduated');
                break;
            case 'teacher':
                $q->where('role', 'teacher');
                break;
            case 'all':
                break;
            default: // alumni
                $q->where('role', 'student')->where('student_status', 'graduated');
        }

        return $q;
    }

    // ── Query penerima: mode filter massal atau pilihan manual ──
    private function recipientQuery(Request $r)
    {
        $q = $this->baseQuery($r);

        if ($r->input('mode') === 'manual') {
            $ids = collect((array) $r->input('user_ids', []))
                ->filter(fn ($v) => is_numeric($v))
                ->map(fn ($v) => (int) $v)
                ->unique()
                ->values()
                ->all();

            if (! $ids) {
                return $q->whereRaw('1 = 0'); // tidak ada penerima dipilih
            }

            return $q->whereIn('id', $ids);
        }

        // Filter Jurusan & Angkatan hanya berlaku untuk user yang punya kelas.
        // Guru ber-class_id NULL, jadi filter ini tidak menyaring apa pun untuk jenis "teacher".
        if ($r->filled('jurusan_id')) {
            $q->whereHas('class', fn ($c) => $c->where('jurusan_id', $r->jurusan_id));
        }
        if ($r->filled('angkatan_id')) {
            $q->whereHas('class', fn ($c) => $c->where('angkatan_id', $r->angkatan_id));
        }

        // Status keaktifan hanya bermakna untuk siswa/alumni
        if ($this->isStudentScope($this->resolveType($r))) {
            if ($r->status === 'belum_kuesioner') {
                // Belum mengisi = belum pernah mengirim, ATAU masih ada pertanyaan yang belum dijawab
                $kuesioner = $this->selectedQuestionnaire($r);
                if (! $kuesioner) {
                    return $q->whereRaw('1 = 0');
                }
                $q->where(function ($w) use ($kuesioner) {
                    $w->whereDoesntHave('questionnaireSubmissions',
                            fn ($s) => $s->where('questionnaire_id', $kuesioner->id))
                      ->orWhereExists(fn ($s) => $s->selectRaw('1')
                            ->from('questionnaire_questions as qq')
                            ->where('qq.questionnaire_id', $kuesioner->id)
                            ->whereNotExists(fn ($a) => $a->selectRaw('1')
                                ->from('questionnaire_answers as qa')
                                ->whereColumn('qa.question_id', 'qq.id')
                                ->whereColumn('qa.user_id', 'users.id')));
                });
            } elseif ($r->status === 'profil_belum') {
                $q->where(function ($w) {
                    $w->whereDoesntHave('profile')
                      ->orWhereHas('profile', fn ($p) => $p->where('is_complete', false));
                });
            }
        }

        return $q;
    }

    private function filterSummary(Request $r, int $count = 0): string
    {
        $type  = $this->resolveType($r);
        $label = self::TIPE[$type];

        if ($r->input('mode') === 'manual') {
            return Str::limit('Pilih manual: ' . $count . ' orang · ' . $label, 250, '');
        }

        $parts = [];
        if ($r->filled('jurusan_id'))  { $parts[] = 'Jurusan: ' . optional(Jurusan::find($r->jurusan_id))->name; }
        if ($r->filled('angkatan_id')) { $parts[] = 'Angkatan: ' . optional(Angkatan::find($r->angkatan_id))->tahun; }

        if ($this->isStudentScope($type)) {
            if ($r->status === 'belum_kuesioner')      { $parts[] = 'Belum mengisi kuesioner: ' . $this->selectedQuestionnaire($r)?->title; }
            elseif ($r->status === 'profil_belum')     { $parts[] = 'Profil belum lengkap'; }
        }

        if (! $parts) {
            return 'Semua ' . self::TIPE_NOUN[$type];
        }

        return Str::limit(implode(' · ', $parts) . ' · ' . $label, 250, '');
    }

    private function emptyMessage(Request $r): string
    {
        if ($r->input('mode') === 'manual') {
            return 'Penerima yang dipilih tidak bisa dipakai — mungkin emailnya kosong atau akunnya sudah dihapus.';
        }

        return 'Tidak ada ' . self::TIPE_NOUN[$this->resolveType($r)] . ' yang cocok dengan filter ini.';
    }

    private function activeQuestionnaires()
    {
        return Questionnaire::where('is_active', true)->whereNull('archived_at');
    }

    private function selectedQuestionnaire(Request $r): ?Questionnaire
    {
        return $this->activeQuestionnaires()->find((int) $r->input('questionnaire_id'));
    }

    private function resolveType(Request $r): string
    {
        $t = (string) $r->input('role_type', 'alumni');
        return array_key_exists($t, self::TIPE) ? $t : 'alumni';
    }

    private function isStudentScope(string $type): bool
    {
        return $type === 'alumni' || $type === 'student';
    }

    private function userLabel(User $u): string
    {
        if ($u->role === 'teacher') {
            return 'Guru';
        }
        if ($u->role === 'admin') {
            return 'Admin';
        }

        $parts = [$u->student_status === 'graduated' ? 'Alumni' : 'Siswa'];
        if ($u->class) {
            if ($u->class->jurusan)  { $parts[] = $u->class->jurusan->name; }
            if ($u->class->angkatan) { $parts[] = $u->class->angkatan->tahun; }
        }

        return implode(' · ', $parts);
    }
}
