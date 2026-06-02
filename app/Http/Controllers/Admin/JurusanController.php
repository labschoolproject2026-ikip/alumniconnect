<?php
namespace App\Http\Controllers\Admin;
use App\Models\Jurusan;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        // Hitung siswa per jurusan secara manual (hindari hasManyThrough issue)
        $jurusanList = Jurusan::all()->map(function($j) {
            $j->student_count = User::whereHas('class', fn($q) => $q->where('jurusan_id', $j->id))
                ->where('role','student')
                ->count();
            return $j;
        });
        return view('admin.jurusan', compact('jurusanList'));
    }

    public function store(Request $r) {
        $r->validate(['name'=>'required|unique:jurusan,name'],
        [
            'name.required' => 'Nama jurusan wajib diisi.',
            'name.unique' => 'Nama jurusan sudah ada.',
            'name.max' => 'Nama jurusan maksimal 100 karakter.',
        ]);
        Jurusan::create(['name'=>$r->name]);
        return back()->with('success','Jurusan ditambahkan.');
    }

    public function update(Request $r, Jurusan $jurusan) {
        $r->validate(['name'=>'required'],
        [
            'name.required' => 'Nama jurusan wajib diisi.',
            'name.unique' => 'Nama jurusan sudah ada.',
            'name.max' => 'Nama jurusan maksimal 100 karakter.',
        ]);
        $jurusan->update(['name'=>$r->name]);
        return back()->with('success','Jurusan diperbarui.');
    }

    public function destroy(Jurusan $jurusan) {
        $jurusan->delete();
        return back()->with('success','Jurusan dihapus.');
    }
}
