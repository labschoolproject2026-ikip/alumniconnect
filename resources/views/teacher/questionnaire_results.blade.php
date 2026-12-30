@extends('layouts.app')
@section('page-title','Hasil Kuisioner')
@section('content')

<div style="display:flex;align-items:center;gap:12px;margin-bottom:18px">
    <a href="/teacher/questionnaires" style="font-size:12px;color:#2563EB;font-weight:700;text-decoration:none">← Kembali</a>
    <span style="color:#E2E8F0">|</span>
    <div>
        <div style="font-size:16px;font-weight:800">{{ $q->title }}</div>
        <div style="font-size:11px;color:#94A3B8">{{ $responders->count() }} responden · {{ $q->questions->count() }} pertanyaan</div>
    </div>
</div>

{{-- STAT CARDS --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px" class="qresult-grid">
    <div class="card" style="border-left:3px solid #2563EB">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">Total Responden</div>
        <div style="font-size:32px;font-weight:800;color:#0F172A">{{ $responders->count() }}</div>
    </div>
    <div class="card" style="border-left:3px solid #8B5CF6">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">Tingkat Respons</div>
        <div style="font-size:32px;font-weight:800;color:#0F172A">{{ $responseRate }}%</div>
        <div style="font-size:11px;color:#94A3B8;margin-top:4px">{{ $respondedCount }} dari {{ $targetCount }} alumni sasaran</div>
    </div>
    <div class="card" style="border-left:3px solid #10B981">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">Total Pertanyaan</div>
        <div style="font-size:32px;font-weight:800;color:#0F172A">{{ $q->questions->count() }}</div>
    </div>
    <div class="card" style="border-left:3px solid #F59E0B">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">Status</div>
        <div style="font-size:32px;font-weight:800;color:#0F172A">{{ $q->is_active ? '🟢' : '⭕' }}</div>
        <div style="font-size:11px;color:#94A3B8;margin-top:4px">{{ $q->is_active ? 'Aktif' : 'Nonaktif' }}</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px">
    {{-- HASIL PER PERTANYAAN --}}
    <div>
        <div style="font-size:13px;font-weight:800;margin-bottom:12px">📊 Statistik Jawaban</div>
        @foreach($q->questions as $i => $question)
        @php $stat = $stats[$question->id] ?? null; @endphp
        <div class="card" style="margin-bottom:12px">
            <div style="font-size:13px;font-weight:700;margin-bottom:4px;color:#0F172A">{{ $i+1 }}. {{ $question->question }}</div>
            <div style="font-size:11px;color:#94A3B8;margin-bottom:12px">
                @if($stat && $stat['type'] === 'choice') {{ $stat['respondents'] }} responden, {{ $stat['total'] }} pilihan ·
                @else {{ $stat ? $stat['total'] : 0 }} jawaban · @endif
                @if($question->type==='single_choice') Pilihan tunggal
                @elseif($question->type==='multiple_choice') Pilihan ganda
                @else Essay @endif
            </div>

            @if($stat && $stat['type'] === 'choice')
                @php $colors = ['#2563EB','#10B981','#F59E0B','#8B5CF6','#EF4444','#06B6D4']; @endphp
                @foreach($stat['options'] as $idx => $opt)
                <div style="margin-bottom:10px">
                    <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:5px">
                        <span style="color:#334155;font-weight:500">{{ $opt['label'] }}</span>
                        <span style="font-weight:800;color:#0F172A">{{ $opt['count'] }} <span style="font-weight:400;color:#94A3B8">({{ $opt['percent'] }}%)</span></span>
                    </div>
                    <div style="height:10px;background:#F1F5F9;border-radius:99px;overflow:hidden">
                        <div style="height:100%;width:{{ $opt['percent'] }}%;background:{{ $colors[$idx % count($colors)] }};border-radius:99px;transition:width .5s ease"></div>
                    </div>
                </div>
                @endforeach
            @elseif($stat && $stat['type'] === 'text')
                @forelse($stat['answers'] as $answer)
                <div style="background:#F8FAFF;border-radius:8px;padding:8px 12px;margin-bottom:6px;font-size:12px;color:#334155;border-left:3px solid #2563EB">
                    "{{ $answer }}"
                </div>
                @empty
                <div style="font-size:12px;color:#94A3B8">Belum ada jawaban essay.</div>
                @endforelse
            @else
                <div style="font-size:12px;color:#94A3B8">Belum ada jawaban.</div>
            @endif
        </div>
        @endforeach
    </div>

    {{-- DAFTAR RESPONDEN --}}
    <div>
        <div style="font-size:13px;font-weight:800;margin-bottom:12px">👥 Daftar Responden</div>
        @forelse($responders as $r)
        <div class="card" style="display:flex;align-items:center;gap:10px;margin-bottom:8px;padding:12px 14px">
            <div style="width:36px;height:36px;border-radius:9px;background:#0F2744;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:#fff;flex-shrink:0;overflow:hidden">
                @if($r->profile && $r->profile->photo)
                    <img src="{{ Storage::url($r->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    @if($r->profile && $r->profile->photo)<img src="{{ Storage::url($r->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">@else{{ strtoupper(substr($r->name,0,2)) }}@endif
                @endif
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-size:13px;font-weight:700;color:#0F172A;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $r->name }}</div>
                <div style="font-size:11px;color:#94A3B8;margin-top:1px">
                    {{ $r->class->name ?? 'Alumni' }}
                    @if($r->class && $r->class->jurusan) · {{ $r->class->jurusan->name }} @endif
                </div>
            </div>
            <span class="bdg bdg-g" style="flex-shrink:0">✓ Diisi</span>
        </div>
        @empty
        <div class="card" style="text-align:center;padding:32px">
            <div style="font-size:32px;margin-bottom:10px">📋</div>
            <div style="font-size:13px;color:#94A3B8">Belum ada yang mengisi kuisioner ini.</div>
        </div>
        @endforelse
    </div>
</div>

<style>
@media (max-width: 768px) {
    .role-grid    { grid-template-columns: 1fr 1fr !important; }
    .teacher-stat-grid { grid-template-columns: repeat(2,1fr) !important; }
    .qresult-grid { grid-template-columns: 1fr !important; }
    .verif-grid   { grid-template-columns: 1fr 1fr !important; }
}
@media (max-width: 480px) {
    .role-grid    { grid-template-columns: 1fr !important; }
    .teacher-stat-grid { grid-template-columns: 1fr 1fr !important; }
}
</style>
@endsection
