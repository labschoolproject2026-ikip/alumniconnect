<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model {
    use HasFactory;
    protected $table = 'jobs';
    protected $fillable = [
        'title',
        'company',
        'location',
        'salary',
        'contact',
        'type',
        'description',
        'image',
        'jurusan_id',
        'posted_by',
        'source',
    ];

    public function jurusan()     { return $this->belongsTo(Jurusan::class); }
    public function poster()      { return $this->belongsTo(User::class, 'posted_by'); }
    public function applications(){ return $this->hasMany(JobApplication::class); }
}
