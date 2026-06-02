<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AlumniExperience extends Model {
    protected $table = 'alumni_experiences';
    protected $fillable = ['user_id','title','company','type','start_date','end_date','is_current','description','portfolio_url','image'];
    protected $casts = ['is_current'=>'boolean','start_date'=>'date','end_date'=>'date'];
    public function user() { return $this->belongsTo(User::class); }
}
