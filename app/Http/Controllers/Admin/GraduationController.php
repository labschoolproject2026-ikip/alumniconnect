<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notification;
use App\Models\Angkatan;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class GraduationController extends Controller
{
    public function index()
    {
        $angkatanList = Angkatan::all();
        $jurusanList = Jurusan::all();
        $students = collect();
        if (request('angkatan_id')) {
            $students = User::where('role','student')
                                ->where(function($q) {
                    // Siswa dengan kelas sesuai filter
                    $q->whereHas('class', function($cq) {
                        $cq->where('angkatan_id', request('angkatan_id'));
                        if (request('jurusan_id')) $cq->where('jurusan_id', request('jurusan_id'));
                    });
                })
                ->with('class.jurusan','class.angkatan')
                ->get();
        }
        return view('admin.graduation', compact('angkatanList','jurusanList','students'));
    }

    public function bulk(Request $r)
    {
        foreach ($r->students as $id => $data) {
            User::where('id',$id)->update(['student_status'=>$data['status'],'graduated_at'=>$data['status']==='graduated'?now():null]);
        }
        return back()->with('success','Status kelulusan berhasil diperbarui.');
    }
}
