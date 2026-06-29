<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Broadcast extends Model
{
    protected $fillable = ['sender_id','subject','message','filter_summary','recipients_count'];
    public function sender()     { return $this->belongsTo(User::class, 'sender_id'); }
    public function recipients() { return $this->hasMany(BroadcastRecipient::class); }
}
