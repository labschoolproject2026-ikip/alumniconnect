<?php
namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Jurusan;
use App\Models\JobApplication;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    public function index()
    {
        $user      = auth()->user();
        $role      = $user->role;
        $isStudent = $role === 'student';
        // Hanya alumni yang bisa membagikan lowongan, jadi tab "milik" khusus alumni
        $isAlumni  = $isStudent && $user->student_status === 'graduated';

        // Tab hanya berlaku untuk siswa/alumni. Guru & admin selalu melihat semua.
        $allowedTabs = $isAlumni
            ? ['sesuai', 'lainnya', 'milik', 'semua']
            : ['sesuai', 'lainnya', 'semua'];
        $tab = $isStudent ? request('tab', 'sesuai') : 'semua';
        if (! in_array($tab, $allowedTabs, true)) {
            $tab = 'sesuai';
        }

        if ($isStudent) {
            // Muat sekali di awal, dipakai scope & badge di view (hindari query berulang)
            $user->loadMissing('experiences', 'class');
        }

        // Filter dasar (cari, jurusan, tipe) — berlaku di semua tab
        $search = request('q');
        $base = Job::query()
            // Kondisi OR dibungkus closure agar tidak "bocor" melewati filter lain
            ->when($search, fn ($q) => $q->where(fn ($w) =>
                $w->where('title', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")))
            ->when(request('jurusan_id'), fn ($q) => $q->where('jurusan_id', request('jurusan_id')))
            ->when(request('type'), fn ($q) => $q->where('type', request('type')));

        // Lowongan milik sendiri dipisah ke tab "Lowongan Saya" dan tidak dinilai
        // kecocokannya, sehingga: Sesuai + Lainnya + Lowongan Saya = Semua.
        $notOwn = fn ($q) => $q->where(fn ($w) =>
            $w->whereNull('posted_by')->orWhere('posted_by', '!=', $user->id));
        $ownOnly = fn ($q) => $q->where('posted_by', $user->id);

        // Jumlah per tab (untuk label tab)
        $tabCounts = null;
        if ($isStudent) {
            $tabCounts = [
                'sesuai'  => (clone $base)->tap($notOwn)->matchingFor($user)->count(),
                'lainnya' => (clone $base)->tap($notOwn)->notMatchingFor($user)->count(),
                'semua'   => (clone $base)->count(),
            ];
            if ($isAlumni) {
                $tabCounts['milik'] = (clone $base)->tap($ownOnly)->count();
            }
        }

        // Filter tab diterapkan SEBELUM paginasi agar setiap halaman berisi data yang benar
        $jobs = (clone $base)
            ->with('jurusan', 'poster')
            ->withCount('applications as minat_count')
            ->when($tab === 'sesuai',  fn ($q) => $q->tap($notOwn)->matchingFor($user))
            ->when($tab === 'lainnya', fn ($q) => $q->tap($notOwn)->notMatchingFor($user))
            ->when($tab === 'milik',   fn ($q) => $q->tap($ownOnly))
            ->latest()
            ->paginate(10)
            ->withQueryString(); // tab & filter ikut terbawa saat pindah halaman

        $jurusanList = Jurusan::all();
        return view('jobs', compact('jobs', 'jurusanList', 'role', 'tab', 'tabCounts'));
    }

    public function show(Job $job)
    {
        $user = auth()->user();
        $minat   = false;
        $minatNote = null;
        $minatCount = $job->applications()->count();
        if ($user->role === 'student') {
            $app = JobApplication::where('user_id',$user->id)->where('job_id',$job->id)->first();
            $minat = (bool) $app;
            $minatNote = $app?->note;
        }
        return view('job_detail', compact('job','minat','minatCount','minatNote'));
    }

    public function create()
    {
        // Hanya guru dan admin yang bisa membuat lowongan
        $user = auth()->user();
        if ($user->role === 'student') {
            abort(403, 'Hanya guru dan admin yang dapat membuat lowongan.');
        }
        return view('teacher.job_form', ['job'=>null, 'jurusan'=>Jurusan::all()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'title'          => 'required',
            'company'        => 'required',
            'location'       => 'nullable',
            'salary'         => 'nullable',
            'type'           => 'nullable',
            'description'    => 'required',
            'image'          => 'nullable|image|max:2048',
            'jurusan_id'     => 'nullable|exists:jurusan,id',
            'contact'        => 'nullable|max:255',
            'experience_level' => 'nullable|in:fresh,exp,1,3,5',
        ],
        [
            'title.required' => 'Judul lowongan wajib diisi.',
            'company.required' => 'Nama perusahaan wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
            'type.required' => 'Tipe pekerjaan wajib diisi.',
            'description.required' => 'Deskripsi lowongan wajib diisi.',
        ]);
        if ($r->hasFile('image')) {
            $data['image'] = $r->file('image')->store('jobs','public');
        }
        $data['posted_by'] = auth()->id();
        $job = Job::create($data);

        // Notifikasi ke semua user (kecuali pembuat)
        $poster = auth()->user();
        User::where('id','!=',$poster->id)->each(function($u) use ($job) {
            Notification::create([
                'user_id' => $u->id,
                'title'   => 'Lowongan Baru',
                'message' => 'Info lowongan baru: ' . $job->title . ' di ' . $job->company . '.',
                'is_read' => false,
            ]);
        });

        return back()->with('success','Info lowongan berhasil ditambahkan.');
    }

    public function edit(Job $job)
    {
        $user = auth()->user();
        // Guru hanya bisa edit lowongan miliknya sendiri
        if ($user->role === 'teacher' && $job->posted_by !== $user->id) {
            return back()->with('error','Kamu hanya bisa mengedit lowongan yang kamu buat sendiri.');
        }
        return view('teacher.job_form', ['job'=>$job, 'jurusan'=>Jurusan::all()]);
    }

    public function update(Request $r, Job $job)
    {
        $user = auth()->user();
        if ($user->role === 'teacher' && $job->posted_by !== $user->id) {
            return back()->with('error','Kamu hanya bisa mengedit lowongan yang kamu buat sendiri.');
        }
        $data = $r->validate([
            'title'          => 'required',
            'company'        => 'required',
            'location'       => 'nullable',
            'salary'         => 'nullable',
            'type'           => 'nullable',
            'description'    => 'required',
            'image'          => 'nullable|image|max:2048',
            'jurusan_id'     => 'nullable|exists:jurusan,id',
            'contact'        => 'nullable|max:255',
            'experience_level' => 'nullable|in:fresh,exp,1,3,5',
        ],
        [
            'title.required' => 'Judul lowongan wajib diisi.',
            'company.required' => 'Nama perusahaan wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
            'type.required' => 'Tipe pekerjaan wajib diisi.',
            'description.required' => 'Deskripsi lowongan wajib diisi.',
        ]);
        if ($r->hasFile('image')) {
            if ($job->image) Storage::disk('public')->delete($job->image);
            $data['image'] = $r->file('image')->store('jobs','public');
        }
        $job->update($data);
        return back()->with('success','Info lowongan berhasil diperbarui.');
    }

    public function destroy(Job $job)
    {
        $user = auth()->user();
        // Guru hanya bisa hapus lowongan miliknya sendiri
        if ($user->role === 'teacher' && $job->posted_by !== $user->id) {
            return back()->with('error','Kamu hanya bisa menghapus lowongan yang kamu buat sendiri.');
        }
        if ($job->image) Storage::disk('public')->delete($job->image);
        $job->delete();
        return back()->with('success','Info lowongan dihapus.');
    }


    public function minat($id)
    {
        $user = auth()->user();
        if ($user->role !== 'student') abort(403);

        // Alasan tertarik WAJIB (minimal 15 karakter)
        $validated = request()->validate([
            'note' => 'required|string|min:15|max:500',
        ], [
            'note.required' => 'Tulis dulu alasan kamu tertarik ya.',
            'note.min'      => 'Alasan minimal 15 karakter.',
            'note.max'      => 'Alasan maksimal 500 karakter.',
        ]);

        $exists = JobApplication::where('user_id',$user->id)->where('job_id',$id)->exists();
        if ($exists) return back()->with('info','Kamu sudah menyatakan minat pada lowongan ini.');

        $job = Job::find($id);

        JobApplication::create([
            'user_id'   => $user->id,
            'job_id'    => $id,
            'status'    => 'pending',
            'note'      => trim($validated['note']),
        ]);

        // Notif ke poster lowongan (bukan diri sendiri)
        if ($job && $job->posted_by !== $user->id) {
            Notification::create([
                'user_id' => $job->posted_by,
                'title'   => 'Peminat Baru',
                'message' => $user->name . ' menyatakan minat pada lowongan "' . $job->title . '" di ' . $job->company . '.',
                'is_read' => false,
            ]);
        }

        return back()->with('success','Minat dicatat! Kontak perusahaan kini tampil di bawah.');
    }

    public function batalMinat($id)
    {
        $user = auth()->user();
        JobApplication::where('user_id',$user->id)->where('job_id',$id)->delete();
        return back()->with('success','Minat dibatalkan.');
    }

    public function applicants(Job $job)
    {
        $user = auth()->user();

        // Siswa/alumni hanya boleh membuka daftar peminat lowongan yang dia posting sendiri.
        // Mencegah akses lewat ganti ID di URL. Guru & admin tetap bisa melihat semua.
        if ($user->role === 'student' && (int) $job->posted_by !== (int) $user->id) {
            abort(403, 'Anda tidak berhak melihat peminat lowongan ini.');
        }

        $applications = JobApplication::with('user.profile','user.class.jurusan')
            ->where('job_id',$job->id)
            ->latest()->get();
        return view('teacher.job_applicants', compact('job','applications'));
    }
}
