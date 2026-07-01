<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Notification;
use App\Models\User;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlumniJobController extends Controller
{
    private function checkAlumni()
    {
        $user = auth()->user();
        if ($user->student_status !== 'graduated') abort(403,'Hanya alumni yang bisa berbagi lowongan.');
        return $user;
    }

    public function store(Request $r)
    {
        $user = $this->checkAlumni();
        $data = $r->validate([
            'title'          => 'required|max:255',
            'company'        => 'required|max:255',
            'location'       => 'nullable|max:255',
            'salary'         => 'nullable|max:100',
            'type'           => 'nullable|in:Magang,Full-time,Part-time,Freelance',
            'description'    => 'required',
            'image'          => 'nullable|image|max:2048',
            'jurusan_id'     => 'nullable|exists:jurusan,id',
            'contact'        => 'nullable|max:255',
            'experience_level' => 'nullable|in:fresh,exp,1,3,5',
        ]);
        if ($r->hasFile('image')) {
            $data['image'] = $r->file('image')->store('jobs','public');
        }
        $data['posted_by'] = $user->id;
        $data['source']    = 'alumni';
        $job = Job::create($data);

        // Notifikasi ke semua guru dan admin
        $poster = auth()->user();
        User::whereIn('role',['teacher','admin'])->each(function($u) use ($job, $poster) {
            Notification::create([
                'user_id' => $u->id,
                'title'   => 'Lowongan Baru dari Alumni',
                'message' => $poster->name . ' memposting lowongan: "' . $job->title . '" di ' . $job->company . '.',
                'is_read' => false,
            ]);
        });

        return redirect('/jobs')->with('success','Lowongan berhasil dibagikan!');
    }

    public function edit(Job $job)
    {
        $user = $this->checkAlumni();
        if ($job->posted_by !== $user->id) abort(403);
        return view('student.alumni_job_form', ['job'=>$job,'jurusan'=>Jurusan::all()]);
    }

    public function update(Request $r, Job $job)
    {
        $user = $this->checkAlumni();
        if ($job->posted_by !== $user->id) abort(403);
        $data = $r->validate([
            'title'          => 'required|max:255',
            'company'        => 'required|max:255',
            'location'       => 'nullable|max:255',
            'salary'         => 'nullable|max:100',
            'type'           => 'nullable|in:Magang,Full-time,Part-time,Freelance',
            'description'    => 'required',
            'image'          => 'nullable|image|max:2048',
            'jurusan_id'     => 'nullable|exists:jurusan,id',
            'contact'        => 'nullable|max:255',
            'experience_level' => 'nullable|in:fresh,exp,1,3,5',
        ]);
        if ($r->hasFile('image')) {
            if ($job->image) Storage::disk('public')->delete($job->image);
            $data['image'] = $r->file('image')->store('jobs','public');
        }
        $job->update($data);
        return redirect('/jobs')->with('success','Lowongan berhasil diperbarui.');
    }

    public function destroy(Job $job)
    {
        $user = $this->checkAlumni();
        if ($job->posted_by !== $user->id) abort(403);
        if ($job->image) Storage::disk('public')->delete($job->image);
        $job->delete();
        return redirect('/jobs')->with('success','Lowongan dihapus.');
    }
}
