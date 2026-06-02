<?php
namespace App\Http\Controllers\Admin;
use App\Models\Angkatan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AngkatanController extends Controller
{
    public function index() {
        return view('admin.angkatan', ['angkatanList' => Angkatan::withCount('classes')->orderBy('tahun','desc')->get()]);
    }
    public function store(Request $r) {
        $r->validate(['tahun'=>'required|integer|unique:angkatan,tahun'],
        [
            'tahun.required' => 'Tahun angkatan wajib diisi.',
            'tahun.unique' => 'Tahun angkatan sudah ada.',
            'tahun.digits' => 'Tahun harus 4 digit.',
        ]);
        Angkatan::create(['tahun'=>$r->tahun]);
        return back()->with('success','Angkatan ditambahkan.');
    }
    public function update(Request $r, Angkatan $angkatan) {
        $r->validate(['tahun'=>'required|integer'],
        [
            'tahun.required' => 'Tahun angkatan wajib diisi.',
            'tahun.unique' => 'Tahun angkatan sudah ada.',
            'tahun.digits' => 'Tahun harus 4 digit.',
        ]);
        $angkatan->update(['tahun'=>$r->tahun]);
        return back()->with('success','Angkatan diperbarui.');
    }
    public function destroy(Angkatan $angkatan) {
        $angkatan->delete();
        return back()->with('success','Angkatan dihapus.');
    }
}
