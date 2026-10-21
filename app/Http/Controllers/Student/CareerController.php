<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\AlumniExperience;
use App\Models\AlumniEducation;
use App\Models\AlumniSkill;
use App\Models\AlumniAchievement;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->student_status !== 'graduated') return redirect('/dashboard')->with('error','Fitur ini hanya untuk alumni.');
        $experiences  = $user->experiences()->latest()->get();
        $educations   = $user->educations()->latest()->get();
        $skills       = $user->skills()->orderBy('category')->orderBy('name')->get();
        $achievements = $user->achievements()->orderByDesc('year')->get();
        $summary      = optional($user->profile)->summary;
        $headline     = optional($user->profile)->headline;
        return view('student.career', compact('experiences','educations','skills','achievements','summary','headline'));
    }

    // ── Ringkasan Profil (disimpan ke profil/bio) ────────────
    public function storeSummary(Request $r)
    {
        $r->validate([
            'headline' => 'nullable|string|max:100',
            'summary'  => 'nullable|string|max:1000',
        ], [
            'summary.max'  => 'Ringkasan maksimal 1000 karakter.',
            'headline.max' => 'Headline maksimal 100 karakter.',
        ]);
        $user = auth()->user();
        $user->profile()->updateOrCreate([], ['headline' => $r->headline, 'summary' => $r->summary]);
        return back()->with('success', 'Ringkasan profil disimpan.');
    }

    // ── Pengalaman ───────────────────────────────────────────
    public function storeExperience(Request $r)
    {
        // Kalau "Masih berjalan" dicentang, tanggal selesai diabaikan
        if ($r->boolean('is_current')) {
            $r->merge(['end_date' => null]);
        }

        $r->validate([
            'title'      => 'required',
            'type'       => 'required|in:kerja,usaha,freelance,project',
            // Tanggal mulai wajib jika tanggal selesai diisi, dan tidak boleh di masa depan
            'start_date' => 'nullable|date|before_or_equal:today|required_with:end_date',
            // Tanggal selesai tidak boleh lebih awal dari tanggal mulai dan tidak boleh di masa depan
            'end_date'   => 'nullable|date|after_or_equal:start_date|before_or_equal:today',
        ], [
            'title.required'            => 'Nama jabatan wajib diisi.',
            'start_date.required_with'  => 'Isi tanggal mulai terlebih dahulu.',
            'start_date.before_or_equal'=> 'Tanggal mulai tidak boleh melewati hari ini.',
            'end_date.after_or_equal'   => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'end_date.before_or_equal'  => 'Tanggal selesai tidak boleh melewati hari ini. Centang "Masih berjalan" jika masih aktif.',
        ]);
        AlumniExperience::create(array_merge($r->only(['title','company','type','start_date','end_date','description','portfolio_url']),['user_id'=>auth()->id(),'is_current'=>$r->boolean('is_current')]));
        return back()->with('success','Pengalaman berhasil ditambahkan.');
    }
    public function destroyExperience($id)
    {
        AlumniExperience::where('id',$id)->where('user_id',auth()->id())->delete();
        return back()->with('success','Pengalaman dihapus.');
    }

    // ── Pendidikan (+ IPK) ───────────────────────────────────
    public function storeEducation(Request $r)
    {
        $r->validate([
            'institution' => 'required',
            'ipk'         => 'nullable|numeric|min:0|max:4',
        ], [
            'ipk.numeric' => 'IPK harus berupa angka.',
            'ipk.max'     => 'IPK maksimal 4.00.',
            'ipk.min'     => 'IPK tidak boleh negatif.',
        ]);
        AlumniEducation::create(array_merge($r->only(['institution','major','degree','start_year','end_year','ipk']),['user_id'=>auth()->id(),'is_current'=>$r->boolean('is_current')]));
        return back()->with('success','Pendidikan berhasil ditambahkan.');
    }
    public function destroyEducation($id)
    {
        AlumniEducation::where('id',$id)->where('user_id',auth()->id())->delete();
        return back()->with('success','Pendidikan dihapus.');
    }

    // ── Keahlian ─────────────────────────────────────────────
    public function storeSkill(Request $r)
    {
        $r->validate([
            'name'     => 'required|string|max:100',
            'category' => 'nullable|string|max:60',
        ], [
            'name.required' => 'Nama keahlian wajib diisi.',
            'name.max'      => 'Nama keahlian terlalu panjang.',
        ]);
        AlumniSkill::create([
            'user_id'  => auth()->id(),
            'name'     => $r->name,
            'category' => $r->category ?: null,
        ]);
        return back()->with('success','Keahlian berhasil ditambahkan.');
    }
    public function destroySkill($id)
    {
        AlumniSkill::where('id',$id)->where('user_id',auth()->id())->delete();
        return back()->with('success','Keahlian dihapus.');
    }

    // ── Prestasi ─────────────────────────────────────────────
    public function storeAchievement(Request $r)
    {
        $r->validate([
            'title'       => 'required|string|max:160',
            'level'       => 'nullable|string|max:40',
            'year'        => 'nullable|integer|min:1990|max:'.(date('Y')+1),
            'description' => 'nullable|string|max:500',
        ], [
            'title.required' => 'Judul prestasi wajib diisi.',
            'year.integer'   => 'Tahun harus berupa angka.',
        ]);
        AlumniAchievement::create([
            'user_id'     => auth()->id(),
            'title'       => $r->title,
            'level'       => $r->level ?: null,
            'year'        => $r->year ?: null,
            'description' => $r->description ?: null,
        ]);
        return back()->with('success','Prestasi berhasil ditambahkan.');
    }
    public function destroyAchievement($id)
    {
        AlumniAchievement::where('id',$id)->where('user_id',auth()->id())->delete();
        return back()->with('success','Prestasi dihapus.');
    }
}
