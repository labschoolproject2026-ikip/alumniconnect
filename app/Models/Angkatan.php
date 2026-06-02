<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Angkatan extends Model {
    protected $table = 'angkatan';
    protected $fillable = ['tahun'];

    public function classes() {
        return $this->hasMany(Classes::class);
    }

    // hasManyThrough: Angkatan -> Classes (angkatan_id) -> User (class_id)
    public function users() {
        return $this->hasManyThrough(
            User::class,    // Model tujuan
            Classes::class, // Model perantara
            'angkatan_id',  // FK di classes -> angkatan
            'class_id',     // FK di users -> classes
            'id',           // PK angkatan
            'id'            // PK classes
        );
    }
}
