<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ForumComment extends Model {
    protected $table = 'forum_comments';
    protected $fillable = ['forum_id','user_id','comment','parent_id','mentions'];
    protected $casts = ['mentions'=>'array'];
    public function user() { return $this->belongsTo(User::class); }
    public function forum() { return $this->belongsTo(Forum::class); }
    public function replies() { return $this->hasMany(ForumComment::class,'parent_id'); }

    public function isOwnedBy(?User $user): bool {
        return $user !== null && (int) $this->user_id === (int) $user->id;
    }

    /** Edit hanya oleh penulisnya, moderator tidak boleh mengubah tulisan orang lain. */
    public function canEdit(?User $user): bool {
        return $this->isOwnedBy($user);
    }

    /** Pemilik atau moderator (guru/admin) boleh menghapus komentar. */
    public function canDelete(?User $user): bool {
        return $this->isOwnedBy($user) || Forum::isModerator($user);
    }
}
