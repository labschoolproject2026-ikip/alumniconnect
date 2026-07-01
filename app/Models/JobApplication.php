<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JobApplication extends Model {
    protected $table = 'job_applications';
    protected $fillable = ['job_id','user_id','status','note'];
    public function job() { return $this->belongsTo(Job::class); }
    public function user() { return $this->belongsTo(User::class); }
}
