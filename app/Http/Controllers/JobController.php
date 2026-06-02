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
        $jobs = Job::with('jurusan','poster')->withCount('applications as minat_count')
            ->when(request('q'), fn($q) =>
                $q->where('title','like','%'.request('q').'%')
                  ->orWhere('company','like','%'.request('q').'%'))
            ->when(request('jurusan_id'), fn($q) => $q->where('jurusan_id', request('jurusan_id')))
            ->when(request('type'), fn($q) => $q->where('type', request('type')))
            ->latest()->paginate(10);

        $jurusanList = Jurusan::all();
        $role = auth()->user()->role;
        return view('jobs', compact('jobs','jurusanList','role'));
    }

    public function show(Job $job)
    {
        $user = auth()->user();
        $minat   = false;
        $minatCount = $job->applications()->count();
        if ($user->role === 'student') {
            $minat = JobApplication::where('user_id',$user->id)->where('job_id',$job->id)->exists();
        }
        return view('job_detail', compact('job','minat','minatCount'));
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
            'title'       => 'required',
            'company'     => 'required',
            'location'    => 'nullable',
            'salary'      => 'nullable',
            'type'        => 'nullable',
            'description' => 'required',
            'image'       => 'nullable|image|max:2048',
            'jurusan_id'  => 'nullable|exists:jurusan,id',
            'contact'     => 'nullable|max:255',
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
            'title'       => 'required',
            'company'     => 'required',
            'location'    => 'nullable',
            'salary'      => 'nullable',
            'type'        => 'nullable',
            'description' => 'required',
            'image'       => 'nullable|image|max:2048',
            'jurusan_id'  => 'nullable|exists:jurusan,id',
            'contact'     => 'nullable|max:255',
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

        $exists = JobApplication::where('user_id',$user->id)->where('job_id',$id)->exists();
        if ($exists) return back()->with('info','Kamu sudah menyatakan minat pada lowongan ini.');

        $job = Job::find($id);
        JobApplication::create([
            'user_id' => $user->id,
            'job_id'  => $id,
            'status'  => 'pending',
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

        return back()->with('success','Minat berhasil dicatat! Pembuat lowongan akan melihat namamu.');
    }

    public function batalMinat($id)
    {
        $user = auth()->user();
        JobApplication::where('user_id',$user->id)->where('job_id',$id)->delete();
        return back()->with('success','Minat dibatalkan.');
    }

    public function applicants(Job $job)
    {
        $applications = JobApplication::with('user.profile','user.class.jurusan')
            ->where('job_id',$job->id)
            ->latest()->get();
        return view('teacher.job_applicants', compact('job','applications'));
    }
}
