<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AlumniStatus extends Model {
    protected $table = 'alumni_statuses';
    protected $fillable = ['user_id','status_id','custom_status','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    public function user() { return $this->belongsTo(User::class); }
    public function status() { return $this->belongsTo(MasterStatus::class,'status_id'); }
}
