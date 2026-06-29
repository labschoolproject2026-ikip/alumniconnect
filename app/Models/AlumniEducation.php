<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AlumniEducation extends Model {
    protected $table = 'alumni_educations';
    use HasFactory;
    protected $fillable = ['user_id','institution','major','degree','start_year','end_year','ipk','is_current'];
    protected $casts = ['is_current' => 'boolean'];
    public function user() { return $this->belongsTo(User::class); }
}
