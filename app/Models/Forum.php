<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Forum extends Model {
    protected $table = 'forums';
    use HasFactory;
    protected $fillable = ['user_id','title','content','jurusan_id'];
    public function user() { return $this->belongsTo(User::class); }
    public function jurusan() { return $this->belongsTo(Jurusan::class); }
    public function comments() { return $this->hasMany(ForumComment::class); }

    /** Role yang berhak memoderasi (menghapus konten siapa pun) di forum. */
    public const MODERATOR_ROLES = ['teacher', 'admin'];

    public static function isModerator(?User $user): bool {
        return $user !== null && in_array($user->role, self::MODERATOR_ROLES, true);
    }

    /** Label peran untuk ditampilkan (badge & notifikasi). Null untuk siswa/alumni. */
    public static function roleLabel(?User $user): ?string {
        return match ($user?->role) {
            'teacher' => 'Guru',
            'admin'   => 'Admin',
            default   => null,
        };
    }

    public function isOwnedBy(?User $user): bool {
        return $user !== null && (int) $this->user_id === (int) $user->id;
    }

    /** Pemilik atau moderator (guru/admin) boleh menghapus postingan. */
    public function canDelete(?User $user): bool {
        return $this->isOwnedBy($user) || self::isModerator($user);
    }
}
