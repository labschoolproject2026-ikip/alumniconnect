@extends('layouts.app')
@section('page-title', 'Dashboard')
@section('content')
<div style="display:grid;grid-template-columns:repeat(4,1fr)" class="teacher-stat-grid;gap:12px;margin-bottom:18px">
    <div class="card"><div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px">Siswa Aktif</div><div style="font-size:clamp(18px,3vw,28px);font-weight:800;font-variant-numeric:tabular-nums">{{ number_format($totalStudents) }}</div></div>
    <div class="card"><div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px">Kuisioner Aktif</div><div style="font-size:clamp(18px,3vw,28px);font-weight:800;font-variant-numeric:tabular-nums">{{ number_format($activeQuestionnaires) }}</div></div>
    <div class="card"><div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px">Belum Lulus</div><div style="font-size:clamp(18px,3vw,28px);font-weight:800;font-variant-numeric:tabular-nums">{{ number_format($notGraduated) }}</div></div>
    <div class="card"><div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px">Alumni</div><div style="font-size:clamp(18px,3vw,28px);font-weight:800;font-variant-numeric:tabular-nums">{{ number_format($totalAlumni) }}</div></div>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px">
    <div class="card">
        <div style="font-size:13px;font-weight:800;margin-bottom:12px">Progress Kelulusan per Jurusan</div>
        @foreach(\App\Models\Jurusan::all() as $j)
        @php
            $total = \App\Models\User::whereHas('class', fn($q) => $q->where('jurusan_id', $j->id))->where('role','student')->count();
            $lulus = \App\Models\User::whereHas('class', fn($q) => $q->where('jurusan_id', $j->id))->where('role','student')->where('student_status','graduated')->count();
            $pct = $total > 0 ? round($lulus / $total * 100) : 0;
        @endphp
        <div style="margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:3px"><span style="color:#334155">{{ $j->name }}</span><span style="font-weight:700">{{ $pct }}%</span></div>
            <div style="height:6px;background:#E2E8F0;border-radius:99px;overflow:hidden"><div style="height:100%;border-radius:99px;background:#2563EB;width:{{ $pct }}%"></div></div>
        </div>
        @endforeach
    </div>
    <div class="card">
        <div style="font-size:13px;font-weight:800;margin-bottom:12px">Aksi Cepat</div>
        <a href="/teacher/graduation" style="display:block;background:#F1F5F9;border-radius:9px;padding:12px 14px;margin-bottom:8px;text-decoration:none;color:#0F172A;font-size:13px;font-weight:600">🎓 Set Status Kelulusan</a>
        <a href="/teacher/questionnaires" style="display:block;background:#F1F5F9;border-radius:9px;padding:12px 14px;margin-bottom:8px;text-decoration:none;color:#0F172A;font-size:13px;font-weight:600">📋 Kelola Kuisioner</a>
        <a href="/teacher/announcements" style="display:block;background:#F1F5F9;border-radius:9px;padding:12px 14px;text-decoration:none;color:#0F172A;font-size:13px;font-weight:600">📢 Buat Berita</a>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .role-grid    { grid-template-columns: 1fr 1fr !important; }
    .teacher-stat-grid { grid-template-columns: repeat(2,1fr) !important; }
    .qresult-grid { grid-template-columns: 1fr !important; }
    .stats-grid   { grid-template-columns: 1fr 1fr !important; }
}
@media (max-width: 480px) {
    .role-grid    { grid-template-columns: 1fr !important; }
    .teacher-stat-grid { grid-template-columns: 1fr 1fr !important; }
}
</style>
@endsection
