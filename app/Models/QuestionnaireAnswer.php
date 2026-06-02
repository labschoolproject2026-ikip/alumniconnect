<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QuestionnaireAnswer extends Model {
    protected $table = 'questionnaire_answers';
    protected $fillable = ['user_id','question_id','option_id','answer_text'];
    public function user() { return $this->belongsTo(User::class); }
    public function question() { return $this->belongsTo(QuestionnaireQuestion::class,'question_id'); }
    public function option() { return $this->belongsTo(QuestionnaireOption::class,'option_id'); }
}
