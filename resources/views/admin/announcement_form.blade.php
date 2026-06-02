@extends('layouts.app')
@section('page-title', $announcement ? 'Edit Berita' : 'Buat Berita')
@section('content')
<div style="max-width:640px">
    <div style="margin-bottom:14px"><a href="/admin/announcements" style="font-size:12px;color:#2563EB;text-decoration:none;font-weight:600">← Kembali</a></div>
    <div class="card">
        <div style="font-size:14px;font-weight:800;margin-bottom:18px">{{ $announcement ? 'Edit Berita' : 'Buat Berita Baru' }}</div>
        <form method="POST" action="{{ $announcement ? '/admin/announcements/'.$announcement->id : '/admin/announcements' }}" enctype="multipart/form-data">
            @csrf @if($announcement) @method('PUT') @endif
            <div style="margin-bottom:13px"><label class="lbl">Judul</label><input class="inp" name="title" required value="{{ old('title',$announcement->title??'') }}"></div>
            <div style="margin-bottom:13px"><label class="lbl">Kategori</label><select class="inp" name="category" required><option value="">— Pilih —</option>@foreach(['Akademik','Prestasi','Kegiatan','Umum'] as $c)<option value="{{ $c }}" {{ old('category',$announcement->category??'')===$c?'selected':'' }}>{{ $c }}</option>@endforeach</select></div>
            <div style="margin-bottom:13px"><label class="lbl">Isi Berita</label><textarea class="inp" name="content" rows="6" required style="resize:vertical">{{ old('content',$announcement->content??'') }}</textarea></div>
            <div style="margin-bottom:18px"><label class="lbl">Gambar (opsional)</label><input class="inp" type="file" name="image" accept="image/*" style="padding:7px 13px"><div style="font-size:10px;color:#94A3B8;margin-top:4px">JPG/PNG, maks 2MB</div>@if($announcement&&$announcement->image)<div style="margin-top:8px"><img src="{{ Storage::url($announcement->image) }}" style="width:80px;height:60px;object-fit:cover;border-radius:8px"></div>@endif</div>
            <div style="display:flex;gap:8px"><button type="submit" class="btn-primary" style="flex:1">{{ $announcement ? 'Simpan' : 'Publikasikan' }}</button><a href="/admin/announcements" class="btn-outline" style="text-decoration:none;display:flex;align-items:center">Batal</a></div>
        </form>
    </div>
</div>
@endsection
