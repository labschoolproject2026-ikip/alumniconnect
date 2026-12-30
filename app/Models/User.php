<?php
namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\VerifyEmailNotification;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'class_id', 'verification_status',
        'student_status', 'graduated_at',
        'email_verified_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at'        => 'datetime',
        'graduated_at'             => 'datetime',
        'password'                 => 'hashed',
    ];

    // ── Override: guru & admin tidak butuh verifikasi email ──
    public function hasVerifiedEmail(): bool
    {
        if (in_array($this->role, ['teacher', 'admin'])) {
            return true;
        }
        return $this->email_verified_at !== null;
    }

    // ── Relasi ───────────────────────────────────────────────
    public function class()           { return $this->belongsTo(Classes::class, 'class_id'); }
    public function profile()         { return $this->hasOne(StudentProfile::class); }
    public function classHistories()  { return $this->hasMany(ClassHistory::class); }
    public function questionnaireAnswers() { return $this->hasMany(QuestionnaireAnswer::class); }
    public function questionnaireSubmissions() { return $this->hasMany(QuestionnaireSubmission::class); }
    public function alumniStatuses()  { return $this->hasMany(AlumniStatus::class); }
    public function experiences()     { return $this->hasMany(AlumniExperience::class); }
    public function educations()      { return $this->hasMany(AlumniEducation::class); }
    public function skills()          { return $this->hasMany(AlumniSkill::class); }
    public function achievements()    { return $this->hasMany(AlumniAchievement::class); }
    public function forums()          { return $this->hasMany(Forum::class); }
    public function forumComments()   { return $this->hasMany(ForumComment::class); }
    public function notifications()   { return $this->hasMany(Notification::class); }
    public function jobApplications() { return $this->hasMany(JobApplication::class); }
    public function postedJobs()      { return $this->hasMany(Job::class, 'posted_by'); }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification);
    }
}
