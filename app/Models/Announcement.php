<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends Model {
    protected $table = 'announcements';
    use HasFactory;
    protected $fillable = ['title','content','category','image','created_by'];
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
