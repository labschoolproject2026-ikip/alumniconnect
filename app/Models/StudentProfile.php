<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StudentProfile extends Model {
    protected $table = 'student_profiles';
    protected $fillable = ['user_id','phone','address','photo','parent_name','parent_phone','instagram','bio','summary','headline','is_complete'];
    protected $casts = ['is_complete'=>'boolean'];
    public function user() { return $this->belongsTo(User::class); }
}
