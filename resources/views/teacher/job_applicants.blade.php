@extends('layouts.app')
@section('page-title','Daftar Peminat')
@section('content')
<div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
    <a href="/jobs" style="font-size:12px;color:#2563EB;font-weight:700;text-decoration:none">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
    <span style="color:#E2E8F0">|</span>
    <span style="font-size:12px;color:#94A3B8">{{ $applications->count() }} peminat</span>
</div>

{{-- Info lowongan --}}
<div class="card" style="margin-bottom:18px;display:flex;gap:14px;align-items:center">
    <div style="width:48px;height:48px;border-radius:12px;background:#F1F5F9;border:1px solid #E2E8F0;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:16px;color:#0F2744;flex-shrink:0">
        {{ strtoupper(substr($job->company,0,2)) }}
    </div>
    <div style="flex:1">
        <div style="font-size:15px;font-weight:800;color:#0F172A">{{ $job->title }}</div>
        <div style="font-size:12px;color:#94A3B8">{{ $job->company }} · {{ $job->location }}</div>
    </div>
    <div style="text-align:right">
        <div style="font-size:28px;font-weight:800;color:#0F172A">{{ $applications->count() }}</div>
        <div style="font-size:11px;color:#94A3B8">orang berminat</div>
    </div>
</div>

@if($applications->count())
<div style="font-size:13px;font-weight:800;color:#0F172A;margin-bottom:12px">
    <i class="fa-solid fa-heart" style="color:#EF4444;margin-right:6px"></i>
    Siswa & Alumni yang Berminat
</div>
@endif

@forelse($applications as $app)
<div class="card" style="display:flex;align-items:center;gap:12px;margin-bottom:10px">
    {{-- Avatar --}}
    <a href="/directory/{{ $app->user->id }}" style="flex-shrink:0;text-decoration:none">
        <div style="width:44px;height:44px;border-radius:11px;background:#0F2744;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;color:#fff;overflow:hidden">
            @if($app->user->profile && $app->user->profile->photo)
                <img src="{{ Storage::url($app->user->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">
            @else
                {{ strtoupper(substr($app->user->name,0,2)) }}
            @endif
        </div>
    </a>

    {{-- Info user --}}
    <div style="flex:1;min-width:0">
        <a href="/directory/{{ $app->user->id }}" style="text-decoration:none">
            <div style="font-size:13px;font-weight:700;color:#0F172A">{{ $app->user->name }}</div>
        </a>
        <div style="font-size:11px;color:#94A3B8;margin-top:2px">
            {{ $app->user->class->name ?? 'Alumni' }}
            @if($app->user->class && $app->user->class->jurusan)
                · {{ $app->user->class->jurusan->name }}
            @endif
        </div>
        <div style="display:flex;gap:10px;margin-top:4px;flex-wrap:wrap">
            @if($app->user->profile && $app->user->profile->instagram)
                <span style="font-size:11px;color:#7C3AED">
                    <i class="fa-brands fa-instagram" style="font-size:10px"></i> {{ $app->user->profile->instagram }}
                </span>
            @endif
            @if($app->user->profile && $app->user->profile->phone)
                <span style="font-size:11px;color:#64748B">
                    <i class="fa-solid fa-phone" style="font-size:10px"></i> {{ $app->user->profile->phone }}
                </span>
            @endif
        </div>
        @if($app->note)
            <div style="font-size:11px;color:#475569;margin-top:6px;padding:7px 10px;background:#F8FAFC;border-radius:8px;border:1px solid #E2E8F0">
                <i class="fa-solid fa-quote-left" style="font-size:9px;color:#94A3B8"></i> {{ $app->note }}
            </div>
        @endif
    </div>

    {{-- Status & waktu --}}
    <div style="text-align:right;flex-shrink:0">
        <span class="bdg bdg-b" style="margin-bottom:6px;display:inline-block">Berminat</span>
        <div style="font-size:10px;color:#94A3B8">{{ $app->created_at->diffForHumans() }}</div>

    </div>
</div>
@empty
<div class="card" style="text-align:center;padding:48px">
    <i class="fa-regular fa-heart" style="font-size:40px;color:#CBD5E1;margin-bottom:14px;display:block"></i>
    <div style="font-size:14px;font-weight:700;margin-bottom:6px">Belum ada yang berminat</div>
    <div style="font-size:12px;color:#94A3B8">Siswa dan alumni yang tertarik akan muncul di sini.</div>
</div>
@endforelse
@endsection
