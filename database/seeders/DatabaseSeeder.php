<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Angkatan;
use App\Models\Classes;
use App\Models\StudentProfile;
use App\Models\ClassHistory;
use App\Models\MasterStatus;
use App\Models\AlumniStatus;
use App\Models\AlumniExperience;
use App\Models\AlumniEducation;
use App\Models\Announcement;
use App\Models\Job;
use App\Models\Forum;
use App\Models\Notification;
use App\Models\Questionnaire;
use App\Models\QuestionnaireQuestion;
use App\Models\QuestionnaireOption;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. JURUSAN ──
        $dkv = Jurusan::create(['name' => 'Desain Komunikasi Visual']);
        $tkr = Jurusan::create(['name' => 'Tata Kecantikan Kulit dan Rambut']);
        $bd  = Jurusan::create(['name' => 'Bisnis Digital']);

        // ── 2. ANGKATAN ──
        $ang2022 = Angkatan::create(['tahun' => 2022]);
        $ang2023 = Angkatan::create(['tahun' => 2023]);
        $ang2024 = Angkatan::create(['tahun' => 2024]);
        $ang2025 = Angkatan::create(['tahun' => 2025]);
        $ang2026 = Angkatan::create(['tahun' => 2026]);

        // ── 3. KELAS ──
        // Kelas angkatan 2022 (untuk alumni)
        $kelasDkv2022 = Classes::create(['name'=>'XII DKV 1','jurusan_id'=>$dkv->id,'angkatan_id'=>$ang2022->id,'leader_id'=>null,'is_active'=>false]);

        // Kelas angkatan 2023 (aktif)
        $kelasDkv1 = Classes::create(['name'=>'XII DKV 1','jurusan_id'=>$dkv->id,'angkatan_id'=>$ang2023->id,'leader_id'=>null,'is_active'=>true]);
        $kelasDkv2 = Classes::create(['name'=>'XII DKV 2','jurusan_id'=>$dkv->id,'angkatan_id'=>$ang2023->id,'leader_id'=>null,'is_active'=>true]);
        $kelasTkr1 = Classes::create(['name'=>'XII TKKR 1','jurusan_id'=>$tkr->id,'angkatan_id'=>$ang2023->id,'leader_id'=>null,'is_active'=>true]);
        $kelasBd1  = Classes::create(['name'=>'XII BD 1', 'jurusan_id'=>$bd->id, 'angkatan_id'=>$ang2023->id,'leader_id'=>null,'is_active'=>true]);

        // ── 4. ADMIN ──
        $admin = User::create([
            'name'                => 'Admin Siti',
            'email'               => 'admin@labschool.sch.id',
            'password'            => 'password',
            'role'                => 'admin',
            'verification_status' => 'approved',
            'student_status'      => 'active',
            'email_verified_at'   => now(),
        ]);

        // ── 5. GURU ──
        $teacher = User::create([
            'name'                => 'Bpk. Rendra Saputra',
            'email'               => 'guru@labschool.sch.id',
            'password'            => 'password',
            'role'                => 'teacher',
            'verification_status' => 'approved',
            'student_status'      => 'active',
            'email_verified_at'   => now(),
        ]);

        // ── 6. KETUA KELAS ──
        $leader = User::create([
            'name'                => 'Nadia Putri',
            'email'               => 'ketua@labschool.sch.id',
            'password'            => 'password',
            'role'                => 'student',
            'class_id'            => $kelasDkv1->id,
            'verification_status' => 'approved',
            'student_status'      => 'active',
            'email_verified_at'   => now(),
        ]);
        StudentProfile::create([
            'user_id'      => $leader->id,
            'phone'        => '081234567890',
            'address'      => 'Jl. Raya Surabaya No.10',
            'photo'        => null,
            'parent_name'  => 'Ibu Sari',
            'parent_phone' => '081298765432',
            'instagram'    => '@nadiaputri',
            'bio'          => 'Ketua kelas XII DKV 1',
            'is_complete'  => true,
        ]);
        $kelasDkv1->update(['leader_id' => $leader->id]);

        // ── 7. SISWA AKTIF ──
        $student = User::create([
            'name'                => 'Ahmad Wahyu',
            'email'               => 'siswa@labschool.sch.id',
            'password'            => 'password',
            'role'                => 'student',
            'class_id'            => $kelasDkv1->id,
            'verification_status' => 'approved',
            'student_status'      => 'active',
            'email_verified_at'   => now(),
        ]);
        StudentProfile::create([
            'user_id'      => $student->id,
            'phone'        => '081234500001',
            'address'      => 'Jl. Raya Menganti No.45, Surabaya',
            'photo'        => null,
            'parent_name'  => 'Bpk. Hendra',
            'parent_phone' => '08129000001',
            'instagram'    => '@ahmadwahyu_',
            'bio'          => 'Siswa DKV yang suka desain grafis.',
            'is_complete'  => true,
        ]);
        ClassHistory::create(['user_id'=>$student->id,'class_id'=>$kelasDkv1->id,'is_active'=>true]);

        // ── 8. SISWA PENDING ──
        $pending = User::create([
            'name'                => 'Bima Sakti',
            'email'               => 'pending@labschool.sch.id',
            'password'            => 'password',
            'role'                => 'student',
            'class_id'            => $kelasDkv1->id,
            'verification_status' => 'pending',
            'student_status'      => 'active',
            'email_verified_at'   => now(),
        ]);

        // ── 9. ALUMNI ──
        $alumni = User::create([
            'name'                => 'Rizky Alamsyah',
            'email'               => 'alumni@labschool.sch.id',
            'password'            => 'password',
            'role'                => 'student',
            'class_id'            => $kelasDkv2022->id,
            'verification_status' => 'approved',
            'student_status'      => 'graduated',
            'graduated_at'        => now()->subYear(),
            'email_verified_at'   => now(),
        ]);
        StudentProfile::create([
            'user_id'      => $alumni->id,
            'phone'        => '081234599999',
            'address'      => 'Surabaya',
            'photo'        => null,
            'parent_name'  => 'Bpk. Alam',
            'parent_phone' => '08129999999',
            'instagram'    => '@rizkyalam',
            'bio'          => 'Alumni DKV 2022, UI/UX Designer di PT Tokopedia.',
            'is_complete'  => true,
        ]);

        // ── 10. MASTER STATUS ALUMNI ──
        $sKerja     = MasterStatus::create(['name' => 'Bekerja']);
        $sKuliah    = MasterStatus::create(['name' => 'Kuliah']);
        $sWirausaha = MasterStatus::create(['name' => 'Wirausaha']);
        $sMencari   = MasterStatus::create(['name' => 'Mencari Kerja']);
        $sLainnya   = MasterStatus::create(['name' => 'Lainnya']);

        AlumniStatus::create(['user_id'=>$alumni->id,'status_id'=>$sKerja->id,'is_active'=>true]);
        AlumniStatus::create(['user_id'=>$alumni->id,'status_id'=>$sKuliah->id,'is_active'=>true]);

        AlumniExperience::create([
            'user_id'=>$alumni->id,'title'=>'UI/UX Designer','company'=>'PT Tokopedia',
            'type'=>'kerja','start_date'=>'2023-01-01','end_date'=>null,
            'is_current'=>true,'description'=>'Desain antarmuka aplikasi e-commerce.','portfolio_url'=>null,'image'=>null,
        ]);
        AlumniEducation::create([
            'user_id'=>$alumni->id,'institution'=>'Universitas Negeri Surabaya',
            'major'=>'Desain Komunikasi Visual','degree'=>'D3',
            'start_year'=>2022,'end_year'=>null,'is_current'=>true,
        ]);

        // ── 11. ANNOUNCEMENTS ──
        Announcement::create(['title'=>'Pendaftaran Prakerin Gelombang II Dibuka','content'=>'Siswa kelas XI dapat mendaftar prakerin gelombang II mulai 1 Juni 2025. Hubungi BK untuk informasi lebih lanjut.','category'=>'Akademik','image'=>null,'created_by'=>$teacher->id]);
        Announcement::create(['title'=>'Juara 1 LKS Tingkat Provinsi 2025','content'=>'Selamat kepada tim DKV SMK Labschool yang meraih juara 1 LKS bidang Desain Grafis tingkat Jawa Timur.','category'=>'Prestasi','image'=>null,'created_by'=>$teacher->id]);
        Announcement::create(['title'=>'Jadwal Ujian Akhir Semester Genap','content'=>'Ujian Akhir Semester Genap akan dilaksanakan 16-27 Juni 2025. Siswa wajib membawa kartu ujian.','category'=>'Akademik','image'=>null,'created_by'=>$admin->id]);

        // ── 12. JOBS ──
        Job::create(['title'=>'Graphic Designer Intern','company'=>'PT Kreasi Media','location'=>'Surabaya','salary'=>'1-2 juta','contact'=>'hrd@kreasimedia.com','type'=>'Magang','description'=>"Mencari intern desainer grafis untuk project branding.\n\nKualifikasi:\n- Mahir Adobe Photoshop & Illustrator\n- Kreatif dan mau belajar\n- Bisa bekerja dalam tim\n\nKirim portfolio ke hrd@kreasimedia.com",'image'=>null,'jurusan_id'=>$dkv->id,'posted_by'=>$teacher->id,'source'=>'internal']);
        Job::create(['title'=>'Beauty Consultant','company'=>'Mustika Ratu','location'=>'Gresik','salary'=>'3-4 juta','contact'=>'hrd.mustika@mustika-ratu.com','type'=>'Full-time','description'=>"Konsultan kecantikan untuk toko resmi Mustika Ratu.\n\nKualifikasi:\n- Min D3 Kecantikan\n- Komunikatif dan penampilan menarik\n- Berpengalaman lebih diutamakan\n\nWalk-in interview Senin-Jumat 09.00-12.00",'image'=>null,'jurusan_id'=>$tkr->id,'posted_by'=>$teacher->id,'source'=>'internal']);
        Job::create(['title'=>'Social Media Specialist','company'=>'Startup Surabaya','location'=>'Remote','salary'=>'2-3 juta','contact'=>'@startupsby (Instagram)','type'=>'Part-time','description'=>"Kelola konten media sosial perusahaan.\n\nTugas:\n- Buat konten kreatif\n- Jadwal posting rutin\n- Analisis engagement\n\nKerja remote, jam fleksibel. DM Instagram @startupsby",'image'=>null,'jurusan_id'=>$bd->id,'posted_by'=>$teacher->id,'source'=>'internal']);
        Job::create(['title'=>'Video Editor & Animator','company'=>'VIDIO.com','location'=>'Jakarta','salary'=>'5-7 juta','contact'=>'careers.vidio.com','type'=>'Full-time','description'=>"Editor video konten hiburan digital untuk platform streaming.\n\nKualifikasi:\n- Mahir Adobe Premiere & After Effects\n- Portfolio video yang kuat\n- Bersedia bekerja di Jakarta\n\nApply: careers.vidio.com",'image'=>null,'jurusan_id'=>$dkv->id,'posted_by'=>$alumni->id,'source'=>'alumni']);

        // ── 13. FORUM ──
        Forum::create(['user_id'=>$alumni->id,'title'=>'Tips masuk kampus DKV Negeri — share pengalaman','content'=>'Halo semua! Aku mau share pengalaman lolos SNBT jurusan DKV di UNESA tahun ini. Siapa yang mau tau?','jurusan_id'=>$dkv->id]);
        Forum::create(['user_id'=>$student->id,'title'=>'Rekomendasi software editing video untuk pemula?','content'=>'Buat teman-teman yang lagi belajar editing, menurut kalian software apa yang paling recommended?','jurusan_id'=>$dkv->id]);

        // ── 14. KUISIONER ──
        $q = Questionnaire::create(['title'=>'Tracer Study Alumni 2025','description'=>'penting','created_by'=>$teacher->id,'is_active'=>true]);
        $q1 = QuestionnaireQuestion::create(['questionnaire_id'=>$q->id,'question'=>'Apakah kamu sudah bekerja setelah lulus?','type'=>'single_choice','max_answer'=>1]);
        QuestionnaireOption::create(['question_id'=>$q1->id,'option_text'=>'Sudah bekerja']);
        QuestionnaireOption::create(['question_id'=>$q1->id,'option_text'=>'Belum bekerja']);
        QuestionnaireOption::create(['question_id'=>$q1->id,'option_text'=>'Sedang kuliah']);

        // ── 15. NOTIFICATIONS ──
        Notification::create(['user_id'=>$student->id,'title'=>'Akun Disetujui','message'=>'Akun kamu telah disetujui oleh ketua kelas. Selamat bergabung!','is_read'=>false]);
        Notification::create(['user_id'=>$student->id,'title'=>'Kuisioner Baru','message'=>'Terdapat kuisioner baru yang perlu kamu isi: Tracer Study Alumni 2025.','is_read'=>false]);
        Notification::create(['user_id'=>$alumni->id,'title'=>'Selamat, Kamu Sudah Lulus!','message'=>'Status kelulusanmu telah dikonfirmasi. Lengkapi career profile untuk peluang lebih baik.','is_read'=>false]);
        Notification::create(['user_id'=>$leader->id,'title'=>'Kamu Menjadi Ketua Kelas','message'=>'Kamu telah ditetapkan sebagai Ketua Kelas XII DKV 1. Tanggung jawabmu adalah memverifikasi anggota kelas.','is_read'=>false]);
    }
}
