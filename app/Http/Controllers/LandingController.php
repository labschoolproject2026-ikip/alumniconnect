<?php

namespace App\Http\Controllers;

use App\Models\Forum;
use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    /**
     * Lama cache statistik (detik).
     * Landing page diakses publik, jadi angka di-cache agar tidak
     * menjalankan 4 query COUNT setiap kali halaman dibuka.
     */
    private const STATS_TTL = 600; // 10 menit

    public function index()
    {
        $stats = Cache::remember('landing.stats', self::STATS_TTL, function () {
            return [
                // Alumni = siswa yang sudah lulus (user soft-deleted otomatis dikecualikan)
                'alumni' => User::where('role', 'student')
                    ->where('student_status', 'graduated')
                    ->count(),

                'jobs'   => Job::count(),

                'forums' => Forum::count(),

                // Belum ada tabel partner, jadi dihitung dari nama perusahaan unik
                // di lowongan. TRIM + LOWER agar "PT Abc" dan "pt abc " dianggap sama.
                'partners' => Job::whereNotNull('company')
                    ->where('company', '!=', '')
                    ->distinct()
                    ->count(DB::raw('LOWER(TRIM(company))')),
            ];
        });

        return view('welcome', compact('stats'));
    }
}
