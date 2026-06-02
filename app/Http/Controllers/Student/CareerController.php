<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\AlumniExperience;
use App\Models\AlumniEducation;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->student_status !== 'graduated') return redirect('/dashboard')->with('error','Fitur ini hanya untuk alumni.');
        $experiences = $user->experiences()->latest()->get();
        $educations = $user->educations()->latest()->get();
        return view('student.career', compact('experiences','educations'));
    }
    public function storeExperience(Request $r)
    {
        $r->validate(['title'=>'required','type'=>'required|in:kerja,usaha,freelance,project','start_date'=>'nullable|date']);
        AlumniExperience::create(array_merge($r->only(['title','company','type','start_date','end_date','description','portfolio_url']),['user_id'=>auth()->id(),'is_current'=>$r->boolean('is_current')]));
        return back()->with('success','Pengalaman berhasil ditambahkan.');
    }
    public function destroyExperience($id)
    {
        AlumniExperience::where('id',$id)->where('user_id',auth()->id())->delete();
        return back()->with('success','Pengalaman dihapus.');
    }
    public function storeEducation(Request $r)
    {
        $r->validate(['institution'=>'required']);
        AlumniEducation::create(array_merge($r->only(['institution','major','degree','start_year','end_year']),['user_id'=>auth()->id(),'is_current'=>$r->boolean('is_current')]));
        return back()->with('success','Pendidikan berhasil ditambahkan.');
    }
    public function destroyEducation($id)
    {
        AlumniEducation::where('id',$id)->where('user_id',auth()->id())->delete();
        return back()->with('success','Pendidikan dihapus.');
    }
}
