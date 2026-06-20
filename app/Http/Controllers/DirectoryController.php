<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jurusan;

class DirectoryController extends Controller
{
    public function index()
    {
        $roleFilter = request('role', 'student');

        $query = User::with('profile','class.jurusan','class.angkatan')
                     ->when(request('q'), fn($q) => $q->where('name','like','%'.request('q').'%'));

        if ($roleFilter === 'teacher') {
            $query->where('role','teacher');

        } elseif ($roleFilter === 'alumni') {
            $query->where('role','student')->where('student_status','graduated');
            if (request('jurusan_id')) {
                $query->whereHas('class', fn($c) => $c->where('jurusan_id', request('jurusan_id')));
            }
            if (request('angkatan_id')) {
                $query->whereHas('class', fn($c) => $c->where('angkatan_id', request('angkatan_id')));
            }

        } else {
            // student = siswa yang BELUM lulus
            $query->where('role','student')->where('student_status','!=','graduated');
            if (request('jurusan_id')) {
                $query->whereHas('class', fn($c) => $c->where('jurusan_id', request('jurusan_id')));
            }
            if (request('status')) {
                $query->where('student_status', request('status'));
            }
        }

        // withQueryString() — agar role, q, jurusan_id, angkatan_id, status
        // ikut terbawa ke URL halaman berikutnya saat klik Next/Prev
        $users        = $query->latest()->paginate(12)->withQueryString();
        $jurusanList  = Jurusan::all();
        $angkatanList = \App\Models\Angkatan::orderBy('tahun','desc')->get();

        return view('directory', compact('users','jurusanList','angkatanList','roleFilter'));
    }

    public function show($id)
    {
        $member = User::with(['profile','class.jurusan','class.angkatan',
                              'experiences','educations','alumniStatuses.status'])
                      ->findOrFail($id);

        return view('directory_show', compact('member'));
    }
}
