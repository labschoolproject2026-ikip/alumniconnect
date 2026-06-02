@extends('layouts.app')
@section('page-title','Buat Post Forum')
@section('content')
<div style="max-width:600px">
    <div style="margin-bottom:14px"><a href="/forum" style="font-size:12px;color:#2563EB;text-decoration:none;font-weight:600">← Kembali</a></div>
    <div class="card">
        <div style="font-size:14px;font-weight:800;margin-bottom:16px">Buat Post Baru</div>
        <form method="POST" action="/forum">
            @csrf
            <div class="fr" style="margin-bottom:13px"><label class="lbl">Judul</label><input class="inp" name="title" required placeholder="Tulis judul diskusi..." value="{{ old('title') }}"></div>
            <div class="fr" style="margin-bottom:13px"><label class="lbl">Jurusan (opsional)</label>
                <select class="inp" name="jurusan_id"><option value="">— Semua Jurusan —</option>@foreach($jurusanList as $j)<option value="{{ $j->id }}" {{ old('jurusan_id')==$j->id?'selected':'' }}>{{ $j->name }}</option>@endforeach</select>
            </div>
            <div class="fr" style="margin-bottom:16px"><label class="lbl">Isi</label><textarea class="inp" name="content" rows="5" required style="resize:vertical" placeholder="Tulis isi diskusi kamu...">{{ old('content') }}</textarea></div>
            <div style="display:flex;gap:8px">
                <button type="submit" class="btn-primary" style="flex:1">Publikasikan</button>
                <a href="/forum" class="btn-outline" style="text-decoration:none;display:flex;align-items:center">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
