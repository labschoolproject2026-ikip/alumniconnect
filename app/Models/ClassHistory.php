<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassHistory extends Model
{
    use HasFactory;
    protected $table = 'class_histories';
    protected $fillable = ['user_id','class_id','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    public function user() { return $this->belongsTo(User::class); }
    public function class() { return $this->belongsTo(Classes::class,'class_id'); }
}
