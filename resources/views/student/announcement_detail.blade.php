@extends('layouts.app')
@section('page-title','Detail Berita')
@section('content')
<div style="max-width:760px">
    <div style="margin-bottom:16px">
        <a href="/announcements" style="font-size:12px;color:#2563EB;font-weight:700;text-decoration:none">← Kembali ke Berita</a>
    </div>

    <div class="card" style="margin-bottom:16px">
        {{-- Kategori & tanggal --}}
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
            @php $icons=['Akademik'=>'📚','Prestasi'=>'🏆','Kegiatan'=>'🎨','Umum'=>'📢']; @endphp
            <span class="bdg bdg-b" style="padding:5px 14px;font-size:11px">{{ $ann->category }}</span>
            <span style="font-size:11px;color:#94A3B8">{{ $ann->created_at->format('d F Y') }}</span>
            <span style="font-size:11px;color:#94A3B8">·</span>
            <span style="font-size:11px;color:#94A3B8">oleh {{ $ann->creator->name ?? '-' }}</span>
        </div>

        {{-- Judul --}}
        <h1 style="font-size:24px;font-weight:800;color:#0F172A;line-height:1.35;margin-bottom:16px">
            {{ $ann->title }}
        </h1>

        {{-- Gambar --}}
        @if($ann->image)
        <div style="margin-bottom:20px;border-radius:12px;overflow:hidden">
            <img src="{{ Storage::url($ann->image) }}"
                 style="width:100%;max-height:420px;object-fit:cover">
        </div>
        @else
        <div style="height:200px;background:linear-gradient(135deg,#EFF6FF,#DBEAFE);
                    border-radius:12px;display:flex;align-items:center;justify-content:center;
                    font-size:64px;margin-bottom:20px">
            {{ $icons[$ann->category] ?? '📢' }}
        </div>
        @endif

        {{-- Konten --}}
        <div style="font-size:14px;color:#334155;line-height:1.85;white-space:pre-line">
            {{ $ann->content }}
        </div>

        {{-- Footer --}}
        <div style="margin-top:24px;padding-top:16px;border-top:1px solid #F1F5F9;
                    display:flex;align-items:center;gap:10px">
            <div style="width:34px;height:34px;border-radius:9px;background:#0F2744;
                        display:flex;align-items:center;justify-content:center;
                        font-weight:800;font-size:12px;color:#fff;overflow:hidden">
                @if($ann->creator && $ann->creator->profile && $ann->creator->profile->photo)
                    <img src="{{ Storage::url($ann->creator->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    {{ strtoupper(substr($ann->creator->name ?? 'AC', 0, 2)) }}
                @endif
            </div>
            <div>
                <div style="font-size:12px;font-weight:700;color:#0F172A">{{ $ann->creator->name ?? '-' }}</div>
                <div style="font-size:11px;color:#94A3B8">{{ $ann->created_at->diffForHumans() }}</div>
            </div>
        </div>
    </div>

    {{-- Berita terkait --}}
    @if($related->count())
    <div>
        <div style="font-size:13px;font-weight:800;margin-bottom:12px">Berita Terkait</div>
        @foreach($related as $r)
        <a href="/announcements/{{ $r->id }}" style="text-decoration:none">
            <div class="card" style="display:flex;gap:12px;margin-bottom:8px;transition:.15s"
                 onmouseover="this.style.borderColor='#93C5FD'" onmouseout="this.style.borderColor='#E2E8F0'">
                @if($r->image)
                    <img src="{{ Storage::url($r->image) }}" style="width:70px;height:56px;object-fit:cover;border-radius:8px;flex-shrink:0">
                @else
                    <div style="width:70px;height:56px;background:#EFF6FF;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">
                        {{ $icons[$r->category] ?? '📢' }}
                    </div>
                @endif
                <div style="flex:1">
                    <div style="font-size:13px;font-weight:700;color:#0F172A;margin-bottom:2px">{{ $r->title }}</div>
                    <div style="font-size:11px;color:#94A3B8">{{ $r->created_at->diffForHumans() }} · {{ $r->category }}</div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
