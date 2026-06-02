<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QuestionnaireQuestion extends Model {
    protected $table = 'questionnaire_questions';
    protected $fillable = ['questionnaire_id','question','type','max_answer'];
    public function questionnaire() { return $this->belongsTo(Questionnaire::class); }
    public function options() { return $this->hasMany(QuestionnaireOption::class,'question_id'); }
    public function answers() { return $this->hasMany(QuestionnaireAnswer::class,'question_id'); }
}
