<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// ══ PUBLIC ══
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/login',  [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::get('/register',  [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register'])->middleware('throttle:register');
Route::get('/classes/filter', [AuthController::class,'getClasses']);
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class,'showForgotPassword']);
Route::post('/forgot-password', [AuthController::class,'sendResetLink']);
Route::get('/reset-password/{token}', [AuthController::class,'showResetPassword']);
Route::post('/reset-password', [AuthController::class,'resetPassword']);

// Verifikasi email
Route::get('/email/verify/{id}/{hash}', function (\Illuminate\Http\Request $request, $id, $hash) {
    $user = \App\Models\User::findOrFail($id);
    if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        return redirect('/login')->withErrors(['email' => 'Link verifikasi tidak valid atau sudah kedaluwarsa.']);
    }
    if (! $user->hasVerifiedEmail()) {
        $user->forceFill(['email_verified_at' => now()])->save();
    }
    return redirect('/login')->with('success', 'Email berhasil diverifikasi! Silakan login sekarang.');
})->name('verification.verify');

Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');
    Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', 'Link verifikasi dikirim ulang ke email kamu.');
    })->middleware(['throttle:6,1'])->name('verification.send');
});

// ══ AUTH – semua role ══
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    Route::get('/profile',           [\App\Http\Controllers\Student\ProfileController::class,'index'])->name('profile');
    Route::post('/profile',          [\App\Http\Controllers\Student\ProfileController::class,'store']);
    Route::patch('/profile',         [\App\Http\Controllers\Student\ProfileController::class,'update']);
    Route::post('/profile/password', [\App\Http\Controllers\Student\ProfileController::class,'updatePassword']);
    Route::post('/profile/photo',    [\App\Http\Controllers\Student\ProfileController::class,'uploadPhoto'])->name('profile.photo');
    Route::delete('/profile/photo',  [\App\Http\Controllers\Student\ProfileController::class,'deletePhoto'])->name('profile.photo.delete');

    Route::get('/directory',      [\App\Http\Controllers\DirectoryController::class,'index'])->name('directory');
    Route::get('/directory/{id}', [\App\Http\Controllers\DirectoryController::class,'show'])->name('directory.show');

    Route::get('/notifications',              [\App\Http\Controllers\NotificationController::class,'index'])->name('notifications');
    Route::get('/notifications/poll', [\App\Http\Controllers\NotificationController::class,'poll'])->name('notifications.poll');
    Route::post('/notifications/{id}/read',   [\App\Http\Controllers\NotificationController::class,'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all',    [\App\Http\Controllers\NotificationController::class,'markAllRead'])->name('notifications.read-all');
    Route::delete('/notifications/{id}',      [\App\Http\Controllers\NotificationController::class,'destroy'])->name('notifications.destroy');
    Route::delete('/notifications/read/all',  [\App\Http\Controllers\NotificationController::class,'destroyRead'])->name('notifications.destroy-read');
    Route::delete('/notifications/all/clear', [\App\Http\Controllers\NotificationController::class,'destroyAll'])->name('notifications.destroy-all');

    // PENTING: /jobs/create HARUS sebelum /jobs/{job}
    Route::middleware(['flow'])->group(function () {
        Route::get('/jobs',        [\App\Http\Controllers\JobController::class,'index'])->name('jobs.index');
        Route::get('/jobs/create', [\App\Http\Controllers\JobController::class,'create']);
        Route::get('/jobs/{job}',  [\App\Http\Controllers\JobController::class,'show'])->name('jobs.show');
    });
});

// ══ FORUM – siswa, alumni, guru & admin ══
// Guru & admin berperan sebagai moderator (hak hapus diatur di ForumController & model Forum).
Route::middleware(['auth','flow','role:student,teacher,admin'])->group(function () {
    Route::get('/forum',                                        [\App\Http\Controllers\Student\ForumController::class,'index'])->name('forum.index');
    Route::get('/forum/create',                                 [\App\Http\Controllers\Student\ForumController::class,'create'])->name('forum.create');
    Route::post('/forum',                                       [\App\Http\Controllers\Student\ForumController::class,'store'])->name('forum.store');
    Route::get('/forum/{forum}',                                [\App\Http\Controllers\Student\ForumController::class,'show'])->name('forum.show');
    Route::delete('/forum/{forum}',                             [\App\Http\Controllers\Student\ForumController::class,'destroy'])->name('forum.destroy');
    Route::post('/forum/{id}/comment',                          [\App\Http\Controllers\Student\ForumController::class,'comment'])->name('forum.comment');
    Route::get('/forum/{forum}/comment/{comment}/edit',         [\App\Http\Controllers\Student\ForumController::class,'editComment'])->name('forum.comment.edit');
    Route::patch('/forum/{forum}/comment/{comment}',            [\App\Http\Controllers\Student\ForumController::class,'updateComment'])->name('forum.comment.update');
    Route::delete('/forum/{forum}/comment/{comment}',           [\App\Http\Controllers\Student\ForumController::class,'destroyComment'])->name('forum.comment.destroy');
});

// ══ STUDENT – harus approved & profile lengkap ══
Route::middleware(['auth','flow','role:student'])->group(function () {

    Route::get('/announcements',      [\App\Http\Controllers\Student\AnnouncementController::class,'index'])->name('announcements');
    Route::get('/announcements/{id}', [\App\Http\Controllers\Student\AnnouncementController::class,'show'])->name('announcements.show');

    Route::get('/questionnaire',              [\App\Http\Controllers\Student\QuestionnaireController::class,'index'])->name('questionnaire');
    Route::post('/questionnaire/{id}/answer', [\App\Http\Controllers\Student\QuestionnaireController::class,'answer']);

    Route::post('/jobs/{id}/minat',   [\App\Http\Controllers\JobController::class,'minat'])->name('jobs.minat');
    Route::delete('/jobs/{id}/minat', [\App\Http\Controllers\JobController::class,'batalMinat'])->name('jobs.minat.batal');


    Route::get('/alumni/status',             [\App\Http\Controllers\Student\AlumniStatusController::class,'index'])->name('alumni.status');
    Route::post('/alumni/status',            [\App\Http\Controllers\Student\AlumniStatusController::class,'update'])->name('alumni.status.update');
    Route::get('/alumni/career',             [\App\Http\Controllers\Student\CareerController::class,'index'])->name('alumni.career');
    Route::post('/alumni/experience',        [\App\Http\Controllers\Student\CareerController::class,'storeExperience'])->name('alumni.experience.store');
    Route::delete('/alumni/experience/{id}', [\App\Http\Controllers\Student\CareerController::class,'destroyExperience'])->name('alumni.experience.destroy');
    
    Route::post('/alumni/education',         [\App\Http\Controllers\Student\CareerController::class,'storeEducation'])->name('alumni.education.store');
    Route::delete('/alumni/education/{id}',  [\App\Http\Controllers\Student\CareerController::class,'destroyEducation'])->name('alumni.education.destroy');
     // Keahlian
    Route::post('/alumni/skill',             [\App\Http\Controllers\Student\CareerController::class,'storeSkill'])->name('alumni.skill.store');
    Route::delete('/alumni/skill/{id}',      [\App\Http\Controllers\Student\CareerController::class,'destroySkill'])->name('alumni.skill.destroy');

    // Prestasi
    Route::post('/alumni/achievement',       [\App\Http\Controllers\Student\CareerController::class,'storeAchievement'])->name('alumni.achievement.store');
    Route::post('/alumni/summary', [\App\Http\Controllers\Student\CareerController::class,'storeSummary'])->name('alumni.summary.store');
    Route::delete('/alumni/achievement/{id}',[\App\Http\Controllers\Student\CareerController::class,'destroyAchievement'])->name('alumni.achievement.destroy');

    // Export CV (PDF)
    Route::get('/alumni/cv',                 [\App\Http\Controllers\Student\CvController::class,'download'])->name('alumni.cv');

    // Alumni job sharing
    Route::post('/alumni/jobs',               [\App\Http\Controllers\Student\AlumniJobController::class,'store'])->name('alumni.jobs.store');
    Route::get('/alumni/jobs/{job}/edit',     [\App\Http\Controllers\Student\AlumniJobController::class,'edit'])->name('alumni.jobs.edit');
    Route::put('/alumni/jobs/{job}',          [\App\Http\Controllers\Student\AlumniJobController::class,'update'])->name('alumni.jobs.update');
    Route::delete('/alumni/jobs/{job}',       [\App\Http\Controllers\Student\AlumniJobController::class,'destroy'])->name('alumni.jobs.destroy');
    Route::get('/alumni/jobs/{job}/applicants', [\App\Http\Controllers\JobController::class,'applicants'])->name('alumni.jobs.applicants');
});

// ══ TEACHER ══
Route::middleware(['auth','role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {

    Route::resource('/announcements', \App\Http\Controllers\Teacher\AnnouncementController::class);

    Route::get('/questionnaires',                  [\App\Http\Controllers\Teacher\QuestionnaireManagementController::class,'index'])->name('questionnaires');
    Route::post('/questionnaires',                 [\App\Http\Controllers\Teacher\QuestionnaireManagementController::class,'store'])->name('questionnaires.store');
    Route::get('/questionnaires/{id}/questions',   [\App\Http\Controllers\Teacher\QuestionnaireManagementController::class,'questions'])->name('questionnaires.questions');
    Route::get('/questionnaires/{id}/results',     [\App\Http\Controllers\Teacher\QuestionnaireManagementController::class,'results'])->name('questionnaires.results');
    Route::post('/questionnaires/{id}/questions',  [\App\Http\Controllers\Teacher\QuestionnaireManagementController::class,'storeQuestion'])->name('questionnaires.questions.store');
    Route::post('/questionnaires/{id}/toggle',     [\App\Http\Controllers\Teacher\QuestionnaireManagementController::class,'toggleActive'])->name('questionnaires.toggle');
    Route::delete('/questionnaires/{id}',          [\App\Http\Controllers\Teacher\QuestionnaireManagementController::class,'destroy'])->name('questionnaires.destroy');
    Route::post('/questionnaires/{id}/archive',    [\App\Http\Controllers\Teacher\QuestionnaireManagementController::class,'archive'])->name('questionnaires.archive');
    Route::post('/questionnaires/{id}/unarchive',  [\App\Http\Controllers\Teacher\QuestionnaireManagementController::class,'unarchive'])->name('questionnaires.unarchive');

    Route::get('/graduation',  [\App\Http\Controllers\Teacher\GraduationController::class,'index']);
    Route::post('/graduation', [\App\Http\Controllers\Teacher\GraduationController::class,'update'])->name('graduation.update');

    Route::get('/jobs/{job}/applicants', [\App\Http\Controllers\JobController::class,'applicants'])->name('jobs.applicants');
    Route::post('/jobs',           [\App\Http\Controllers\JobController::class,'store']);
    Route::get('/jobs/{job}/edit', [\App\Http\Controllers\JobController::class,'edit']);
    Route::put('/jobs/{job}',      [\App\Http\Controllers\JobController::class,'update']);
    Route::delete('/jobs/{job}',   [\App\Http\Controllers\JobController::class,'destroy']);
});

// ══ ADMIN ══
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class,'index'])->name('dashboard');
    Route::get('/dashboard/chart', [\App\Http\Controllers\Admin\DashboardController::class,'chartData'])->name('dashboard.chart');

    // User management — resource kecuali create/show/edit,
    // LALU tambah 2 route baru (bulk-action HARUS sebelum /{user}/graduate)
    Route::post('/users/bulk-action', [\App\Http\Controllers\Admin\UserController::class,'bulkAction'])->name('users.bulkAction');
    Route::post('/users/{user}/graduate', function (\App\Models\User $user) {
        $user->update([
            'student_status' => 'graduated',
            'graduated_at'   => now(),
        ]);
        return back()->with('success', $user->name . ' berhasil ditandai lulus.');
    })->name('users.graduate');
    Route::resource('/users',    \App\Http\Controllers\Admin\UserController::class)->except(['create','show','edit']);

    Route::resource('/jurusan',  \App\Http\Controllers\Admin\JurusanController::class)->except(['create','show','edit']);
    Route::resource('/angkatan', \App\Http\Controllers\Admin\AngkatanController::class)->except(['create','show','edit']);
    Route::resource('/classes',  \App\Http\Controllers\Admin\ClassController::class)->except(['create','show','edit']);

    Route::get('/graduation',       [\App\Http\Controllers\Admin\GraduationController::class,'index']);
    Route::post('/graduation/bulk', [\App\Http\Controllers\Admin\GraduationController::class,'bulk'])->name('graduation.bulk');

    Route::resource('/announcements', \App\Http\Controllers\Admin\AnnouncementController::class);
    Route::get('/broadcast',                [\App\Http\Controllers\Admin\BroadcastController::class, 'index'])->name('broadcast');
    Route::get('/broadcast/count',          [\App\Http\Controllers\Admin\BroadcastController::class, 'count'])->name('broadcast.count');
    Route::get('/broadcast/search',         [\App\Http\Controllers\Admin\BroadcastController::class, 'search'])->name('broadcast.search');
    Route::post('/broadcast',               [\App\Http\Controllers\Admin\BroadcastController::class, 'send'])->name('broadcast.send');
    Route::delete('/broadcast-clear',       [\App\Http\Controllers\Admin\BroadcastController::class, 'destroyAll'])->name('broadcast.clear');
    Route::delete('/broadcast/{broadcast}', [\App\Http\Controllers\Admin\BroadcastController::class, 'destroy'])->name('broadcast.destroy');

    Route::get('/export',                [\App\Http\Controllers\Admin\ExportController::class,'index'])->name('export');
    Route::get('/export/siswa',          [\App\Http\Controllers\Admin\ExportController::class,'exportSiswa'])->name('export.siswa');
    Route::get('/export/alumni',         [\App\Http\Controllers\Admin\ExportController::class,'exportAlumni'])->name('export.alumni');
    Route::get('/export/siswa/count',    [\App\Http\Controllers\Admin\ExportController::class,'countSiswa'])->name('export.siswa.count');
    Route::get('/export/alumni/count',   [\App\Http\Controllers\Admin\ExportController::class,'countAlumni'])->name('export.alumni.count');
    Route::get('/export/kuesioner/{id}', [\App\Http\Controllers\Admin\ExportController::class,'exportKuesioner'])->name('export.kuesioner');

    Route::get('/jobs/{job}/applicants', [\App\Http\Controllers\JobController::class,'applicants']);
    Route::get('/jobs',            [\App\Http\Controllers\JobController::class,'index']);
    Route::get('/jobs/create',     [\App\Http\Controllers\JobController::class,'create'])->name('jobs.create');
    Route::post('/jobs',           [\App\Http\Controllers\JobController::class,'store'])->name('jobs.store');
    Route::get('/jobs/{job}/edit', [\App\Http\Controllers\JobController::class,'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}',      [\App\Http\Controllers\JobController::class,'update'])->name('jobs.update');
    Route::delete('/jobs/{job}',   [\App\Http\Controllers\JobController::class,'destroy'])->name('jobs.destroy');
});
