<?php
namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Job;
use App\Models\User;
use App\Models\Forum;
use App\Models\Questionnaire;
use App\Models\AlumniStatus;
use App\Models\MasterStatus;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'admin') return $this->adminDashboard();
        if ($user->role === 'teacher') return $this->teacherDashboard();
        return $this->studentDashboard();
    }

    private function studentDashboard()
    {
        $user = auth()->user();
        $announcements = Announcement::latest()->limit(3)->get();
        $jobs = Job::latest()->limit(3)->get();
        $forums = Forum::withCount('comments')->latest()->limit(3)->get();
        $unreadNotif = $user->notifications()->where('is_read', false)->count();
        // Kuesioner hanya untuk alumni; siswa yang belum lulus tidak menerima kuesioner
        $pendingKuisioner = $user->student_status === 'graduated'
            ? Questionnaire::where('is_active', true)->whereNull('archived_at')
                ->whereHas('questions')
                ->whereDoesntHave('questions.answers', fn($q) => $q->where('user_id', $user->id))
                ->count()
            : 0;
        return view('student.dashboard', compact('announcements','jobs','forums','unreadNotif','pendingKuisioner','user'));
    }

    private function teacherDashboard()
    {
        $totalStudents   = User::where('role','student')->where('student_status','active')->count();
        $totalNotGrad    = User::where('role','student')->where('student_status','!=','graduated')->count();
        $totalAlumni     = User::where('role','student')->where('student_status','graduated')->count();
        $activeQuestionnaires = Questionnaire::where('is_active', true)->count();
        $notGraduated    = User::where('role','student')->where('student_status','active')->count();
        return view('teacher.dashboard', compact('totalStudents','totalAlumni','activeQuestionnaires','notGraduated'));
    }

    private function adminDashboard()
    {
        $totalUsers = User::count();
        $totalStudents = User::where('role','student')->count();
        $totalAlumni    = User::where('role','student')->where('student_status','graduated')->count();
        $totalActiveStudents = User::where('role','student')->where('student_status','active')->count();
        return view('admin.dashboard', compact('totalUsers','totalStudents','totalAlumni','totalActiveStudents'));
    }
}
