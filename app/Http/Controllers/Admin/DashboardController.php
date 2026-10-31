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
use Illuminate\Http\Request;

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

        // ── Opsi dropdown filter ──
        $filterJurusan  = Jurusan::orderBy('name')->get(['id','name']);
        $filterAngkatan = Angkatan::orderByDesc('tahun')->get(['id','tahun']);

        // ── Data awal tiap diagram (tanpa filter) ──
        $chartJurusan   = $this->dataJurusan(null);
        $chartAngkatan  = $this->dataAngkatan(null);
        $chartStatus    = $this->dataStatus(null);
        $chartKelulusan = $this->dataKelulusan(null);

        return view('admin.dashboard', compact(
            'totalUsers','totalStudents','totalAlumni','totalTeacher',
            'totalJobs','totalForums','totalAnnounce',
            'active','graduated','others','pctGrad','pctActive',
            'filterJurusan','filterAngkatan',
            'chartJurusan','chartAngkatan','chartStatus','chartKelulusan'
        ));
    }

    /**
     * Endpoint AJAX: kembalikan data satu diagram sesuai filter yang dipilih.
     * Parameter: chart = jurusan|angkatan|status|kelulusan
     *            angkatan_id, jurusan_id (opsional, kosong = semua)
     */
    public function chartData(Request $r)
    {
        $chart      = (string) $r->query('chart');
        $angkatanId = $this->filterId($r->query('angkatan_id'));
        $jurusanId  = $this->filterId($r->query('jurusan_id'));

        return match ($chart) {
            'jurusan'   => response()->json($this->dataJurusan($angkatanId)),
            'angkatan'  => response()->json($this->dataAngkatan($jurusanId)),
            'status'    => response()->json($this->dataStatus($angkatanId)),
            'kelulusan' => response()->json($this->dataKelulusan($jurusanId)),
            default     => response()->json(['error' => 'Diagram tidak dikenal'], 422),
        };
    }

    // ════════════════════════════════════════════════
    // BUILDER DATA PER DIAGRAM
    // ════════════════════════════════════════════════

    /**
     * Filter hanya menerima angka positif; selain itu dianggap "semua data".
     */
    private function filterId($value): ?int
    {
        return is_numeric($value) && (int) $value > 0 ? (int) $value : null;
    }

    /**
     * Diagram 1 — Distribusi Siswa per Jurusan.
     * Difilter angkatan: sebaran satu angkatan di seluruh jurusan.
     */
    private function dataJurusan(?int $angkatanId): array
    {
        $jurusanList = Jurusan::all();

        $byAngkatan = fn($j, $status) => User::whereHas('class', function ($q) use ($j, $angkatanId) {
                $q->where('jurusan_id', $j->id);
                if ($angkatanId) $q->where('angkatan_id', $angkatanId);
            })
            ->where('role','student')->where('student_status',$status)->count();

        return [
            'labels' => $jurusanList->map(function ($j) {
                $words = explode(' ', $j->name);
                $skip  = ['dan','atau','di','ke','yang','untuk','dengan','dari'];
                return implode('', array_map(
                    fn($w) => strtoupper($w[0]),
                    array_filter($words, fn($w) => !in_array(strtolower($w), $skip))
                ));
            })->values(),
            'fullLabels' => $jurusanList->pluck('name')->values(),
            'aktif'      => $jurusanList->map(fn($j) => $byAngkatan($j, 'active'))->values(),
            'lulus'      => $jurusanList->map(fn($j) => $byAngkatan($j, 'graduated'))->values(),
        ];
    }

    /**
     * Diagram 2 — Alumni per Angkatan.
     * Difilter jurusan: tren alumni satu jurusan dari tahun ke tahun.
     */
    private function dataAngkatan(?int $jurusanId): array
    {
        $angkatanList = Angkatan::orderBy('tahun')->get();

        $byStatus = fn($a, $status) => User::whereHas('class', function ($q) use ($a, $jurusanId) {
                $q->where('angkatan_id', $a->id);
                if ($jurusanId) $q->where('jurusan_id', $jurusanId);
            })
            ->where('role','student')->where('student_status',$status)->count();

        return [
            'labels'  => $angkatanList->pluck('tahun')->values(),
            'alumni'  => $angkatanList->map(fn($a) => $byStatus($a, 'graduated'))->values(),
            'siswa'   => $angkatanList->map(fn($a) => $byStatus($a, 'active'))->values(),
        ];
    }

    /**
     * Diagram 3 — Status Alumni.
     * Difilter angkatan: komposisi kondisi setelah lulus pada satu angkatan.
     */
    private function dataStatus(?int $angkatanId): array
    {
        $statusData = MasterStatus::orderBy('id')->get()->map(function ($ms) use ($angkatanId) {
            $q = AlumniStatus::where('status_id', $ms->id)->where('is_active', true);
            if ($angkatanId) {
                $q->whereHas('user.class', fn($c) => $c->where('angkatan_id', $angkatanId));
            }
            return ['name' => $ms->name, 'count' => $q->count()];
        });

        return [
            'labels' => $statusData->pluck('name')->values(),
            'counts' => $statusData->pluck('count')->values(),
            'detail' => $statusData->values(),
        ];
    }

    /**
     * Diagram 4 — Tingkat Kelulusan.
     * Difilter jurusan: satu jurusan punya campuran angkatan, sehingga
     * perbandingan lulus vs aktif tetap bermakna.
     */
    private function dataKelulusan(?int $jurusanId): array
    {
        $base = fn() => User::where('role','student')
            ->when($jurusanId, fn($q) => $q->whereHas('class', fn($c) => $c->where('jurusan_id', $jurusanId)));

        $graduated = $base()->where('student_status','graduated')->count();
        $active    = $base()->where('student_status','active')->count();
        $total     = $base()->count();
        $others    = max(0, $total - $graduated - $active);

        return [
            'labels' => ['Lulus','Aktif','Lainnya'],
            'counts' => [$graduated, $active, $others],
            'detail' => [
                ['name' => 'Lulus',   'count' => $graduated],
                ['name' => 'Aktif',   'count' => $active],
                ['name' => 'Lainnya', 'count' => $others],
            ],
        ];
    }
}
