<?php
namespace App\Models;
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

    /**
     * Pencocokan berbasis aturan: bandingkan syarat lowongan dengan profil user.
     * Faktor: pengalaman (dari alumni_experiences) + jurusan.
     * Return: cocok(bool), exp_ok, jur_ok, years(float), reason(string).
     */
    public function evaluateMatch(User $user): array {
        // Total pengalaman (tahun) dari data pengalaman alumni
        $months = 0;
        foreach ($user->experiences as $e) {
            if (! $e->start_date) continue;
            $end = $e->is_current ? now() : ($e->end_date ?: $e->start_date);
            $months += $e->start_date->diffInMonths($end);
        }
        $years = round($months / 12, 1);

        $level = $this->experience_level ?: 'fresh';
        $expOk = match ($level) {
            'fresh' => true,
            'exp'   => $years > 0,
            '1'     => $years >= 1,
            '3'     => $years >= 3,
            '5'     => $years >= 5,
            default => true,
        };

        $userJur = optional(optional($user->class)->jurusan)->id;
        $jurOk   = is_null($this->jurusan_id) || $userJur === $this->jurusan_id;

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
