<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Broadcast;
use App\Models\BroadcastRecipient;
use App\Models\Notification;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Angkatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class BroadcastController extends Controller
{
    public function index()
    {
        $jurusan    = Jurusan::orderBy('name')->get();
        $angkatan   = Angkatan::orderByDesc('tahun')->get();
        $broadcasts = Broadcast::with('sender')->withCount([
            'recipients as sent_count' => fn ($q) => $q->where('status', 'sent'),
        ])->latest()->take(15)->get();

        return view('admin.broadcast', compact('jurusan', 'angkatan', 'broadcasts'));
    }

    // AJAX: jumlah penerima sesuai filter (tanpa mengirim apa pun)
    public function count(Request $r)
    {
        return response()->json(['count' => $this->recipientQuery($r)->count()]);
    }

    public function send(Request $r)
    {
        $r->validate([
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:5000',
            'status'  => 'nullable|in:semua,belum_kuesioner,profil_belum',
        ], [
            'subject.required' => 'Judul wajib diisi.',
            'message.required' => 'Isi pesan wajib diisi.',
        ]);

        $recipients = $this->recipientQuery($r)->get(['users.id', 'name', 'email']);

        if ($recipients->isEmpty()) {
            return back()->withInput()->with('error', 'Tidak ada alumni yang cocok dengan filter ini.');
        }

        $broadcast = Broadcast::create([
            'sender_id'        => auth()->id(),
            'subject'          => $r->subject,
            'message'          => $r->message,
            'filter_summary'   => $this->filterSummary($r),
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

        // Notifikasi di website untuk setiap alumni penerima (proses 6.0 Kelola Notifikasi)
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
            'Broadcast dibuat untuk ' . $recipients->count() . ' alumni. '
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

    // ── Query penerima berdasarkan filter ──
    private function recipientQuery(Request $r)
    {
        $q = User::where('role', 'student')
              ->where('student_status', 'graduated') // hanya alumni
              ->whereNotNull('email');

        if ($r->filled('jurusan_id')) {
            $q->whereHas('class', fn ($c) => $c->where('jurusan_id', $r->jurusan_id));
        }
        if ($r->filled('angkatan_id')) {
            $q->whereHas('class', fn ($c) => $c->where('angkatan_id', $r->angkatan_id));
        }
        if ($r->status === 'belum_kuesioner') {
            // Belum mengisi = penanda masih false DAN belum punya jawaban sama sekali
            $q->where('has_filled_questionnaire', false)
              ->whereDoesntHave('questionnaireAnswers');
        } elseif ($r->status === 'profil_belum') {
            $q->where(function ($w) {
                $w->whereDoesntHave('profile')
                  ->orWhereHas('profile', fn ($p) => $p->where('is_complete', false));
            });
        }
        return $q;
    }

    private function filterSummary(Request $r): string
    {
        $parts = [];
        if ($r->filled('jurusan_id'))  { $parts[] = 'Jurusan: ' . optional(Jurusan::find($r->jurusan_id))->name; }
        if ($r->filled('angkatan_id')) { $parts[] = 'Angkatan: ' . optional(Angkatan::find($r->angkatan_id))->tahun; }
        if ($r->status === 'belum_kuesioner') { $parts[] = 'Belum mengisi kuesioner'; }
        elseif ($r->status === 'profil_belum') { $parts[] = 'Profil belum lengkap'; }
        return $parts ? implode(' · ', $parts) : 'Semua alumni';
    }
}
