<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Forum extends Model {
    protected $table = 'forums';
    use HasFactory;
    protected $fillable = ['user_id','title','content','jurusan_id'];
    public function user() { return $this->belongsTo(User::class); }
    public function jurusan() { return $this->belongsTo(Jurusan::class); }
    public function comments() { return $this->hasMany(ForumComment::class); }
}
