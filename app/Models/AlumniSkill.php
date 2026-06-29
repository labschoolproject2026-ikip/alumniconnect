<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniSkill extends Model
{
    protected $table = 'alumni_skills';
    protected $fillable = ['user_id', 'name', 'category'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
