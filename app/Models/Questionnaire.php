<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model {
    protected $table    = 'questionnaires';
    protected $fillable = ['title','description','created_by','is_active','archived_at'];
    protected $casts    = ['is_active'=>'boolean','archived_at'=>'datetime'];

    public function questions() { return $this->hasMany(QuestionnaireQuestion::class); }
    public function creator()   { return $this->belongsTo(User::class,'created_by'); }
    public function answers()   { return $this->hasMany(QuestionnaireAnswer::class); }

    public function isArchived(): bool { return !is_null($this->archived_at); }

    // Scope: hanya yang belum diarsip
    public function scopeNotArchived($q) { return $q->whereNull('archived_at'); }
    // Scope: yang diarsip
    public function scopeArchived($q)    { return $q->whereNotNull('archived_at'); }
}
