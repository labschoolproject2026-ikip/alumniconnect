<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniAchievement extends Model
{
    protected $table = 'alumni_achievements';
    protected $fillable = ['user_id', 'title', 'level', 'year', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
