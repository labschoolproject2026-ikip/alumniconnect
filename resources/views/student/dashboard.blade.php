@extends('layouts.app')
@section('page-title','Dashboard')
@section('content')

{{-- STAT CARDS --}}
@php $isAlumniDash = $user->student_status === 'graduated'; @endphp
<div style="display:grid;grid-template-columns:repeat({{ $isAlumniDash ? 5 : 4 }},1fr);gap:12px;margin-bottom:20px">
    @if($isAlumniDash)
    <div class="card" style="border-left:3px solid #2563EB">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px">Kuisioner</div>
        <div style="font-size:clamp(18px,3vw,28px);font-weight:800;color:#0F172A;font-variant-numeric:tabular-nums">{{ number_format($pendingKuisioner) }}</div>
        <div style="font-size:10px;color:#94A3B8;margin-top:4px">Belum diisi</div>
    </div>
    @endif
    <div class="card" style="border-left:3px solid #10B981">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px">Lowongan</div>
        <div style="font-size:clamp(18px,3vw,28px);font-weight:800;color:#0F172A;font-variant-numeric:tabular-nums">{{ number_format(\App\Models\Job::count()) }}</div>
        <div style="font-size:10px;color:#94A3B8;margin-top:4px">Tersedia</div>
    </div>
    <div class="card" style="border-left:3px solid #8B5CF6">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px">Forum</div>
        <div style="font-size:clamp(18px,3vw,28px);font-weight:800;color:#0F172A;font-variant-numeric:tabular-nums">{{ number_format(\App\Models\Forum::count()) }}</div>
        <div style="font-size:10px;color:#94A3B8;margin-top:4px">Diskusi aktif</div>
    </div>
    <div class="card" style="border-left:3px solid #F59E0B">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px">Notifikasi</div>
        <div style="font-size:clamp(18px,3vw,28px);font-weight:800;color:#0F172A;font-variant-numeric:tabular-nums">{{ number_format($unreadNotif) }}</div>
        <div style="font-size:10px;color:#94A3B8;margin-top:4px">Belum dibaca</div>
    </div>
    <div class="card" style="border-left:3px solid #EF4444">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px">Minat Saya</div>
        <div style="font-size:clamp(18px,3vw,28px);font-weight:800;color:#0F172A;font-variant-numeric:tabular-nums">{{ number_format(\App\Models\JobApplication::where('user_id',auth()->id())->count()) }}</div>
        <div style="font-size:10px;color:#94A3B8;margin-top:4px">Lowongan diminati</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    {{-- BERITA --}}
    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <div style="font-size:13px;font-weight:800">Berita Terbaru</div>
            <a href="/announcements" class="sec-link">Lihat semua →</a>
        </div>
        @forelse($announcements as $ann)
        <a href="/announcements/{{ $ann->id }}" style="text-decoration:none;display:block">
            <div class="card" style="display:flex;gap:11px;margin-bottom:9px;transition:.15s"
                 onmouseover="this.style.borderColor='#93C5FD'" onmouseout="this.style.borderColor='#E2E8F0'">
                @php $icons=['Akademik'=>'📚','Prestasi'=>'🏆','Kegiatan'=>'🎨','Umum'=>'📢']; @endphp
                @if($ann->image)
                    <img src="{{ Storage::url($ann->image) }}" style="width:62px;height:52px;object-fit:cover;border-radius:9px;flex-shrink:0">
                @else
                    <div style="width:62px;height:52px;border-radius:9px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0">{{ $icons[$ann->category]??'📢' }}</div>
                @endif
                <div>
                    <div style="font-size:13px;font-weight:700;color:#0F172A;margin-bottom:3px">{{ Str::limit($ann->title,45) }}</div>
                    <div style="font-size:11px;color:#94A3B8">{{ $ann->created_at->diffForHumans() }}</div>
                    <span class="bdg bdg-b" style="margin-top:5px">{{ $ann->category }}</span>
                </div>
            </div>
        </a>
        @empty
        <div class="card"><p style="color:#94A3B8;font-size:12px">Belum ada berita.</p></div>
        @endforelse
    </div>

    {{-- LOWONGAN --}}
    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <div style="font-size:13px;font-weight:800">Lowongan Terbaru</div>
            <a href="/jobs" class="sec-link">Lihat semua →</a>
        </div>
        @forelse($jobs as $job)
        <a href="/jobs/{{ $job->id }}" style="text-decoration:none;display:block">
            <div class="card" style="display:flex;gap:11px;align-items:flex-start;margin-bottom:9px;transition:.15s"
                 onmouseover="this.style.borderColor='#93C5FD'" onmouseout="this.style.borderColor='#E2E8F0'">
                <div style="width:40px;height:40px;border-radius:9px;background:#F1F5F9;border:1px solid #E2E8F0;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:#0F2744;flex-shrink:0">
                    {{ strtoupper(substr($job->company,0,2)) }}
                </div>
                <div style="flex:1">
                    <div style="font-weight:700;font-size:13px;color:#0F172A;margin-bottom:3px">{{ $job->title }}</div>
                    <div style="font-size:11px;color:#94A3B8">{{ $job->company }} · {{ $job->location }}</div>
                    <div style="margin-top:5px;display:flex;gap:5px">
                        @if($job->type)<span class="bdg bdg-g">{{ $job->type }}</span>@endif
                        @if($job->salary)<span class="bdg bdg-a">Rp {{ $job->salary }}</span>@endif
                    </div>
                </div>
            </div>
        </a>
        @empty
        <div class="card"><p style="color:#94A3B8;font-size:12px">Belum ada lowongan.</p></div>
        @endforelse
    </div>
</div>
@endsection
