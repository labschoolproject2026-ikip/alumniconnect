@extends('layouts.app')
@section('page-title', 'Forum Diskusi')
@section('content')
<div style="display:flex;gap:8px;margin-bottom:14px">
    <input class="inp" style="flex:1" placeholder="Cari diskusi...">
    <a href="/forum/create" class="btn-primary" style="padding:9px 18px;font-size:12px;text-decoration:none;display:flex;align-items:center">+ Buat Post</a>
</div>
@forelse($forums as $forum)
<div class="card" style="margin-bottom:9px;cursor:pointer">
    <div style="display:flex;gap:10px">
        <div style="width:32px;height:32px;border-radius:9px;background:#0F2744;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:11px;color:#fff;flex-shrink:0">
                @if($forum->user->profile && $forum->user->profile->photo)
                    <img src="{{ Storage::url($forum->user->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">
                @else {{ strtoupper(substr($forum->user->name,0,2)) }} @endif
            </div>
        <div style="flex:1">
            <a href="/forum/{{ $forum->id }}" style="font-size:13px;font-weight:700;margin-bottom:3px;display:block;color:#0F172A;text-decoration:none">{{ $forum->title }}</a>
            <div style="font-size:12px;color:#94A3B8;line-height:1.5">{{ Str::limit($forum->content,100) }}</div>
            <div style="margin-top:8px;display:flex;align-items:center;gap:10px">
                <span style="font-size:11px;color:#64748B;font-weight:600">{{ $forum->user->name }}@include('student._forum_role_badge', ['u' => $forum->user])</span>
                <span style="font-size:11px;color:#94A3B8">{{ $forum->created_at->diffForHumans() }}</span>
                <span class="bdg bdg-gr">💬 {{ $forum->comments_count }}</span>
                @if($forum->jurusan)<span class="bdg bdg-dkv">{{ $forum->jurusan->name }}</span>@endif
            </div>
        </div>
    </div>
</div>
@empty
<div class="card"><p style="color:#94A3B8;font-size:12px">Belum ada diskusi. Jadilah yang pertama!</p></div>
@endforelse
@endsection
