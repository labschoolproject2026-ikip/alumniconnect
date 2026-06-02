<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QuestionnaireOption extends Model {
    protected $table = 'questionnaire_options';
    protected $fillable = ['question_id','option_text'];
    public function question() { return $this->belongsTo(QuestionnaireQuestion::class,'question_id'); }
}
