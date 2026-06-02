<?php
namespace App\Http\Controllers\Admin;
use App\Models\Classes;
use App\Models\Jurusan;
use App\Models\Angkatan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index() {
        $classes = Classes::with('jurusan','angkatan')->withCount('students')->get();
        $jurusan = Jurusan::all(); $angkatan = Angkatan::all();
        return view('admin.classes', compact('classes','jurusan','angkatan'));
    }
    public function store(Request $r) {
        $r->validate(['name'=>'required','jurusan_id'=>'required|exists:jurusan,id','angkatan_id'=>'required|exists:angkatan,id']);
        Classes::create(['name'=>$r->name,'jurusan_id'=>$r->jurusan_id,'angkatan_id'=>$r->angkatan_id,'is_active'=>true]);
        return back()->with('success','Kelas ditambahkan.');
    }
    public function update(Request $r, Classes $class) {
        $r->validate(['name'=>'required']);
        $class->update($r->only(['name','is_active']));
        return back()->with('success','Kelas diperbarui.');
    }
    public function destroy(Classes $class) {
        $class->delete();
        return back()->with('success','Kelas dihapus.');
    }
}
