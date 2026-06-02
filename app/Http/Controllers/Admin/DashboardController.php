<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Job;
use App\Models\Forum;
use App\Models\Announcement;
use App\Models\Jurusan;
use App\Models\Angkatan;
use App\Models\MasterStatus;
use App\Models\AlumniStatus;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Stat Cards ──
        $totalUsers    = User::count();
        $totalStudents = User::where('role','student')->count();
        $totalAlumni   = User::where('role','student')->where('student_status','graduated')->count();
        $totalTeacher  = User::where('role','teacher')->count();
        $totalJobs     = Job::count();
        $totalForums   = Forum::count();
        $totalAnnounce = Announcement::count();
        $active        = User::where('role','student')->where('student_status','active')->count();
        $graduated     = User::where('role','student')->where('student_status','graduated')->count();
        $others        = max(0, $totalStudents - $graduated - $active);
        $pctGrad       = $totalStudents > 0 ? round($graduated / $totalStudents * 100) : 0;
        $pctActive     = $totalStudents > 0 ? round($active / $totalStudents * 100) : 0;

        // ── Chart 1: Siswa per Jurusan (Bar Chart) ──
        $jurusanList   = Jurusan::all();
        $jurusanLabels = $jurusanList->map(function ($j) {
            $words = explode(' ', $j->name);
            $skip  = ['dan','atau','di','ke','yang','untuk','dengan','dari'];
            return implode('', array_map(
                fn($w) => strtoupper($w[0]),
                array_filter($words, fn($w) => !in_array(strtolower($w), $skip))
            ));
        })->values();
        $jurusanAktif  = $jurusanList->map(fn($j) =>
            User::whereHas('class', fn($q) => $q->where('jurusan_id', $j->id))
                ->where('role','student')->where('student_status','active')->count()
        )->values();
        $jurusanLulus  = $jurusanList->map(fn($j) =>
            User::whereHas('class', fn($q) => $q->where('jurusan_id', $j->id))
                ->where('role','student')->where('student_status','graduated')->count()
        )->values();
        $jurusanFull   = $jurusanList->map(fn($j) => $j->name)->values();

        // ── Chart 2: Alumni per Angkatan (Bar Chart) ──
        $angkatanList   = Angkatan::orderBy('tahun')->get();
        $angkatanLabels = $angkatanList->pluck('tahun')->values();
        $angkatanAlumni = $angkatanList->map(fn($a) =>
            User::whereHas('class', fn($q) => $q->where('angkatan_id', $a->id))
                ->where('role','student')->where('student_status','graduated')->count()
        )->values();
        $angkatanSiswa  = $angkatanList->map(fn($a) =>
            User::whereHas('class', fn($q) => $q->where('angkatan_id', $a->id))
                ->where('role','student')->where('student_status','active')->count()
        )->values();

        // ── Chart 3: Status Alumni (Doughnut) ──
        $statusData   = MasterStatus::all()->map(fn($ms) => [
            'name'  => $ms->name,
            'count' => AlumniStatus::where('status_id', $ms->id)->where('is_active', true)->count(),
        ]);
        $statusLabels = $statusData->pluck('name')->values();
        $statusCounts = $statusData->pluck('count')->values();
        $totalStatus  = max(1, $statusData->sum('count'));

        // ── Chart 4: Tingkat Kelulusan (Doughnut) ──
        $kelulusanLabels = collect(['Lulus','Aktif','Lainnya']);
        $kelulusanCounts = collect([$graduated, $active, $others]);

        return view('admin.dashboard', compact(
            'totalUsers','totalStudents','totalAlumni','totalTeacher',
            'totalJobs','totalForums','totalAnnounce',
            'active','graduated','others','pctGrad','pctActive',
            'jurusanLabels','jurusanAktif','jurusanLulus','jurusanFull',
            'angkatanLabels','angkatanAlumni','angkatanSiswa',
            'statusLabels','statusCounts','totalStatus','statusData',
            'kelulusanLabels','kelulusanCounts'
        ));
    }
}
