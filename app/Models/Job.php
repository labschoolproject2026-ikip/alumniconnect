<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model {
    use HasFactory;
    protected $table = 'jobs';
    protected $fillable = [
        'title',
        'company',
        'location',
        'salary',
        'contact',
        'type',
        'description',
        'image',
        'jurusan_id',
        'posted_by',
        'source',
        'experience_level',
    ];

    public function jurusan()     { return $this->belongsTo(Jurusan::class); }
    public function poster()      { return $this->belongsTo(User::class, 'posted_by'); }
    public function applications(){ return $this->hasMany(JobApplication::class); }

    /** Label syarat pengalaman untuk ditampilkan ke layar. */
    public function experienceLabel(): string {
        return match ($this->experience_level ?: 'fresh') {
            'fresh' => 'Fresh graduate',
            'exp'   => 'Berpengalaman',
            '1'     => 'Min. 1 tahun',
            '3'     => 'Min. 3 tahun',
            '5'     => 'Min. 5 tahun',
            default => 'Fresh graduate',
        };
    }

    /** Total pengalaman kerja user (tahun, 1 desimal) dari data alumni_experiences. */
    public static function experienceYears(User $user): float {
        $months = 0;
        foreach ($user->experiences as $e) {
            if (! $e->start_date) continue;
            $end = $e->is_current ? now() : ($e->end_date ?: $e->start_date);
            $months += $e->start_date->diffInMonths($end);
        }
        return round($months / 12, 1);
    }

    /**
     * Daftar experience_level yang syaratnya sudah dipenuhi user.
     * Satu-satunya sumber aturan pengalaman: dipakai oleh evaluateMatch() (badge)
     * dan scopeMatchingFor() (filter tab), sehingga hasil keduanya selalu konsisten.
     */
    public static function qualifiedLevels(float $years): array {
        $levels = ['fresh'];
        if ($years > 0)  $levels[] = 'exp';
        if ($years >= 1) $levels[] = '1';
        if ($years >= 3) $levels[] = '3';
        if ($years >= 5) $levels[] = '5';
        return $levels;
    }

    /** ID jurusan user (dari kelasnya), null jika belum punya kelas. */
    public static function userJurusanId(User $user): ?int {
        $id = optional($user->class)->jurusan_id;
        return $id ? (int) $id : null;
    }

    /**
     * Scope: lowongan yang COCOK dengan profil user.
     * Cocok = (jurusan kosong ATAU sama dengan jurusan user)
     *     DAN (syarat pengalaman kosong/fresh ATAU sudah dipenuhi user).
     */
    public function scopeMatchingFor(Builder $query, User $user): Builder {
        $jurusanId = static::userJurusanId($user);
        $levels    = static::qualifiedLevels(static::experienceYears($user));

        return $query
            ->where(function (Builder $q) use ($jurusanId) {
                $q->whereNull('jurusan_id');
                if ($jurusanId) {
                    $q->orWhere('jurusan_id', $jurusanId);
                }
            })
            ->where(function (Builder $q) use ($levels) {
                // Level kosong diperlakukan sebagai 'fresh' (sama seperti evaluateMatch)
                $q->whereNull('experience_level')
                  ->orWhere('experience_level', '')
                  ->orWhereIn('experience_level', $levels);
            });
    }

    /** Scope: kebalikan dari matchingFor (lowongan yang KURANG SESUAI). */
    public function scopeNotMatchingFor(Builder $query, User $user): Builder {
        return $query->whereNot(fn (Builder $q) => $q->matchingFor($user));
    }

    /**
     * Pencocokan berbasis aturan: bandingkan syarat lowongan dengan profil user.
     * Faktor: pengalaman (dari alumni_experiences) + jurusan.
     * Return: cocok(bool), exp_ok, jur_ok, years(float), reason(string).
     */
    public function evaluateMatch(User $user): array {
        $years = static::experienceYears($user);
        $level = $this->experience_level ?: 'fresh';
        $expOk = in_array($level, static::qualifiedLevels($years), true);

        $userJur = static::userJurusanId($user);
        $jurOk   = is_null($this->jurusan_id) || $userJur === (int) $this->jurusan_id;

        $cocok = $expOk && $jurOk;

        $alasan = [];
        if (! $expOk) {
            $alasan[] = $level === 'exp'
                ? 'belum ada pengalaman (diminta sudah berpengalaman)'
                : 'pengalaman kurang (' . $this->experienceLabel() . ')';
        }
        if (! $jurOk) $alasan[] = 'jurusan berbeda';

        return [
            'cocok'  => $cocok,
            'exp_ok' => $expOk,
            'jur_ok' => $jurOk,
            'years'  => $years,
            'reason' => $cocok ? 'Cocok dengan profilmu' : ('Kurang sesuai — ' . implode(', ', $alasan)),
        ];
    }
}
