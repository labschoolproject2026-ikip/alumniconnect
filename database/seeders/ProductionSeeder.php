<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Angkatan;
use App\Models\Classes;
use App\Models\MasterStatus;

/**
 * ProductionSeeder — Seeder untuk lingkungan PRODUCTION
 *
 * Hanya berisi data yang WAJIB ada agar sistem bisa berjalan:
 * - 1 akun Admin utama
 * - Master Status Alumni
 * - Data master sekolah (jurusan, angkatan, kelas)
 *
 * TIDAK ada data dummy (siswa, guru, lowongan, forum, dsb.)
 *
 * Cara pakai:
 *   php artisan migrate:fresh --seeder=ProductionSeeder
 *   php artisan storage:link
 */
class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        // ══════════════════════════════════════════════
        // 1. MASTER STATUS ALUMNI
        // ══════════════════════════════════════════════
        // Ini wajib ada agar halaman Status Alumni bisa ditampilkan
        MasterStatus::firstOrCreate(['name' => 'Bekerja']);
        MasterStatus::firstOrCreate(['name' => 'Kuliah']);
        MasterStatus::firstOrCreate(['name' => 'Wirausaha']);
        MasterStatus::firstOrCreate(['name' => 'Mencari Kerja']);
        MasterStatus::firstOrCreate(['name' => 'Lainnya']);

        // ══════════════════════════════════════════════
        // 2. JURUSAN
        // Sesuaikan dengan jurusan aktual di sekolah
        // ══════════════════════════════════════════════
        $dkv = Jurusan::firstOrCreate(['name' => 'Desain Komunikasi Visual']);
        $tkr = Jurusan::firstOrCreate(['name' => 'Tata Kecantikan Kulit dan Rambut']);
        $bd  = Jurusan::firstOrCreate(['name' => 'Bisnis Digital']);

        // ══════════════════════════════════════════════
        // 3. ANGKATAN
        // Tambah setiap tahun ajaran baru via menu Admin
        // atau tambahkan di sini sebelum deploy awal
        // ══════════════════════════════════════════════
        $ang2022 = Angkatan::firstOrCreate(['tahun' => 2022]);
        $ang2023 = Angkatan::firstOrCreate(['tahun' => 2023]);
        $ang2024 = Angkatan::firstOrCreate(['tahun' => 2024]);
        $ang2025 = Angkatan::firstOrCreate(['tahun' => 2025]);
        $ang2026 = Angkatan::firstOrCreate(['tahun' => 2026]);

        // ══════════════════════════════════════════════
        // 4. KELAS
        // is_active = false  → angkatan lama (sudah lulus)
        // is_active = true   → angkatan aktif
        // ══════════════════════════════════════════════

        // Angkatan 2022 (sudah lulus)
        Classes::firstOrCreate(
            ['name' => 'XII DKV 1', 'angkatan_id' => $ang2022->id],
            ['jurusan_id' => $dkv->id, 'leader_id' => null, 'is_active' => false]
        );
        Classes::firstOrCreate(
            ['name' => 'XII TKKR 1', 'angkatan_id' => $ang2022->id],
            ['jurusan_id' => $tkr->id, 'leader_id' => null, 'is_active' => false]
        );
        Classes::firstOrCreate(
            ['name' => 'XII BD 1', 'angkatan_id' => $ang2022->id],
            ['jurusan_id' => $bd->id, 'leader_id' => null, 'is_active' => false]
        );

        // Angkatan 2023 (sudah lulus)
        Classes::firstOrCreate(
            ['name' => 'XII DKV 1', 'angkatan_id' => $ang2023->id],
            ['jurusan_id' => $dkv->id, 'leader_id' => null, 'is_active' => false]
        );
        Classes::firstOrCreate(
            ['name' => 'XII DKV 2', 'angkatan_id' => $ang2023->id],
            ['jurusan_id' => $dkv->id, 'leader_id' => null, 'is_active' => false]
        );
        Classes::firstOrCreate(
            ['name' => 'XII TKKR 1', 'angkatan_id' => $ang2023->id],
            ['jurusan_id' => $tkr->id, 'leader_id' => null, 'is_active' => false]
        );
        Classes::firstOrCreate(
            ['name' => 'XII BD 1', 'angkatan_id' => $ang2023->id],
            ['jurusan_id' => $bd->id, 'leader_id' => null, 'is_active' => false]
        );

        // Angkatan 2024 (aktif)
        Classes::firstOrCreate(
            ['name' => 'XII DKV 1', 'angkatan_id' => $ang2024->id],
            ['jurusan_id' => $dkv->id, 'leader_id' => null, 'is_active' => true]
        );
        Classes::firstOrCreate(
            ['name' => 'XII DKV 2', 'angkatan_id' => $ang2024->id],
            ['jurusan_id' => $dkv->id, 'leader_id' => null, 'is_active' => true]
        );
        Classes::firstOrCreate(
            ['name' => 'XII TKKR 1', 'angkatan_id' => $ang2024->id],
            ['jurusan_id' => $tkr->id, 'leader_id' => null, 'is_active' => true]
        );
        Classes::firstOrCreate(
            ['name' => 'XII BD 1', 'angkatan_id' => $ang2024->id],
            ['jurusan_id' => $bd->id, 'leader_id' => null, 'is_active' => true]
        );

        // Angkatan 2025 (sudah lulus)
        Classes::firstOrCreate(
            ['name' => 'XII DKV 1', 'angkatan_id' => $ang2025->id],
            ['jurusan_id' => $dkv->id, 'leader_id' => null, 'is_active' => false]
        );
        Classes::firstOrCreate(
            ['name' => 'XII DKV 2', 'angkatan_id' => $ang2025->id],
            ['jurusan_id' => $dkv->id, 'leader_id' => null, 'is_active' => false]
        );
        Classes::firstOrCreate(
            ['name' => 'XII TKKR 1', 'angkatan_id' => $ang2025->id],
            ['jurusan_id' => $tkr->id, 'leader_id' => null, 'is_active' => false]
        );
        Classes::firstOrCreate(
            ['name' => 'XII BD 1', 'angkatan_id' => $ang2025->id],
            ['jurusan_id' => $bd->id, 'leader_id' => null, 'is_active' => false]
        );

        // Angkatan 2026 (aktif — angkatan terbaru)
        Classes::firstOrCreate(
            ['name' => 'XII DKV 1', 'angkatan_id' => $ang2026->id],
            ['jurusan_id' => $dkv->id, 'leader_id' => null, 'is_active' => true]
        );
        Classes::firstOrCreate(
            ['name' => 'XII DKV 2', 'angkatan_id' => $ang2026->id],
            ['jurusan_id' => $dkv->id, 'leader_id' => null, 'is_active' => true]
        );
        Classes::firstOrCreate(
            ['name' => 'XII TKKR 1', 'angkatan_id' => $ang2026->id],
            ['jurusan_id' => $tkr->id, 'leader_id' => null, 'is_active' => true]
        );
        Classes::firstOrCreate(
            ['name' => 'XII BD 1', 'angkatan_id' => $ang2026->id],
            ['jurusan_id' => $bd->id, 'leader_id' => null, 'is_active' => true]
        );

        // ══════════════════════════════════════════════
        // 5. AKUN ADMIN UTAMA
        // ⚠️  GANTI password setelah pertama login!
        // ⚠️  Ganti email dengan email resmi sekolah!
        // ══════════════════════════════════════════════
        if (! User::where('email', 'admin@labschool.sch.id')->exists()) {
            User::create([
                'name'                => 'Administrator',
                'email'               => 'admin@labschool.sch.id',
                'password'            => 'Admin@2026!',  // Ganti segera setelah login
                'role'                => 'admin',
                'verification_status' => 'approved',
                'student_status'      => 'active',
                'email_verified_at'   => now(),
            ]);
        }

        $this->command->info('');
        $this->command->info('╔══════════════════════════════════════════════╗');
        $this->command->info('║   ProductionSeeder selesai!                  ║');
        $this->command->info('╠══════════════════════════════════════════════╣');
        $this->command->info('║  Login Admin:                                ║');
        $this->command->info('║  Email    : admin@labschool.sch.id           ║');
        $this->command->info('║  Password : Admin@2026!                      ║');
        $this->command->info('╠══════════════════════════════════════════════╣');
        $this->command->warn('║  ⚠  GANTI PASSWORD SEGERA SETELAH LOGIN!    ║');
        $this->command->info('╚══════════════════════════════════════════════╝');
        $this->command->info('');
        $this->command->info('Langkah selanjutnya:');
        $this->command->info('1. Login sebagai admin');
        $this->command->info('2. Ganti password di menu Profil');
        $this->command->info('3. Tambah akun guru via Manajemen User');
        $this->command->info('4. Sesuaikan data kelas & jurusan jika perlu');
    }
}
