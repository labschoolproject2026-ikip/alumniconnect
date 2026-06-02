<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Classes extends Model {
    protected $table = 'classes';
    protected $fillable = ['name','jurusan_id','angkatan_id','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    public function jurusan() { return $this->belongsTo(Jurusan::class); }
    public function angkatan() { return $this->belongsTo(Angkatan::class); }
    public function leader() { return $this->belongsTo(User::class); }
    public function students() { return $this->hasMany(User::class,'class_id'); }
}
