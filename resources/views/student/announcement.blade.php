@extends('layouts.app')
@section('page-title','Berita & Pengumuman')
@section('content')

<form method="GET" style="display:flex;gap:8px;margin-bottom:14px">
    <input class="inp" style="flex:1" name="q" value="{{ request('q') }}" placeholder="Cari berita...">
    <select class="inp" style="width:150px" name="category" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        <option value="Akademik"  {{ request('category')==='Akademik' ?'selected':'' }}>Akademik</option>
        <option value="Prestasi"  {{ request('category')==='Prestasi' ?'selected':'' }}>Prestasi</option>
        <option value="Kegiatan"  {{ request('category')==='Kegiatan' ?'selected':'' }}>Kegiatan</option>
        <option value="Umum"      {{ request('category')==='Umum'     ?'selected':'' }}>Umum</option>
    </select>
    <button type="submit" class="btn-primary" style="padding:9px 14px;font-size:12px">Cari</button>
</form>

@forelse($announcements as $ann)
<a href="/announcements/{{ $ann->id }}" style="text-decoration:none;display:block"><div class="card" style="display:flex;gap:12px;margin-bottom:10px;cursor:pointer;transition:.15s" onmouseover="this.style.borderColor='#93C5FD'" onmouseout="this.style.borderColor='#E2E8F0'">
    {{-- Tampilkan gambar jika ada, emoji jika tidak --}}
    @if($ann->image)
        <img src="{{ Storage::url($ann->image) }}"
             style="width:80px;height:64px;object-fit:cover;border-radius:9px;flex-shrink:0">
    @else
        @php $icons=['Akademik'=>'📚','Prestasi'=>'🏆','Kegiatan'=>'🎨','Umum'=>'📢']; @endphp
        <div style="width:80px;height:64px;border-radius:9px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0">
            {{ $icons[$ann->category] ?? '📢' }}
        </div>
    @endif
    <div style="flex:1">
        <div style="font-size:13px;font-weight:700;margin-bottom:3px">{{ $ann->title }}</div>
        <div style="font-size:11px;color:#94A3B8;margin-bottom:5px">
            {{ $ann->created_at->diffForHumans() }} · {{ $ann->creator->name ?? '-' }}
        </div>
        <div style="font-size:12px;color:#334155;line-height:1.6">{{ Str::limit($ann->content, 120) }}</div>
        <span class="bdg bdg-b" style="margin-top:7px">{{ $ann->category }}</span>
    </div>
</div></a>
@empty
<div class="card" style="text-align:center;padding:32px">
    <div style="font-size:32px;margin-bottom:10px">📢</div>
    <div style="font-size:13px;color:#94A3B8">Belum ada berita.</div>
</div>
@endforelse

{{ $announcements->links() }}
@endsection
