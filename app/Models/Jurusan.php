<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model {
    protected $table = 'jurusan';
    protected $fillable = ['name'];

    public function classes() {
        return $this->hasMany(Classes::class);
    }

    // hasManyThrough: Jurusan -> Classes (jurusan_id) -> User (class_id)
    public function users() {
        return $this->hasManyThrough(
            User::class,    // Model tujuan
            Classes::class, // Model perantara
            'jurusan_id',   // FK di classes -> jurusan
            'class_id',     // FK di users -> classes
            'id',           // PK jurusan
            'id'            // PK classes
        );
    }
}
