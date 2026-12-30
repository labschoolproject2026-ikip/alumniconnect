<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionnaireSubmission extends Model
{
    public $timestamps = false;

    protected $table    = 'questionnaire_submissions';
    protected $fillable = ['user_id', 'questionnaire_id', 'submitted_at'];
    protected $casts    = ['submitted_at' => 'datetime'];

    public function user()          { return $this->belongsTo(User::class); }
    public function questionnaire() { return $this->belongsTo(Questionnaire::class); }
}
