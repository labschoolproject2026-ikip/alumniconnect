<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BroadcastRecipient extends Model
{
    protected $fillable = ['broadcast_id','user_id','email','name','status','error','sent_at'];
    protected $casts = ['sent_at' => 'datetime'];
    public function broadcast() { return $this->belongsTo(Broadcast::class); }
    public function user()      { return $this->belongsTo(User::class); }
}
