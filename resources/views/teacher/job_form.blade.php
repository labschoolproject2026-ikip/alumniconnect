@extends('layouts.app')
@section('page-title', $job ? 'Edit Lowongan' : 'Tambah Lowongan')
@section('content')
@php
    $user      = auth()->user();
    $isAdmin   = $user->role === 'admin';
    $backUrl   = $isAdmin ? '/admin/jobs' : '/jobs';
    $storeUrl  = $isAdmin ? '/admin/jobs' : '/teacher/jobs';
    $updateUrl = $job ? ($isAdmin ? '/admin/jobs/'.$job->id : '/teacher/jobs/'.$job->id) : '';
@endphp
<div style="max-width:640px">
    <div style="margin-bottom:14px">
        <a href="{{ $backUrl }}" style="font-size:12px;color:#2563EB;font-weight:700;text-decoration:none">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card">
        <div style="font-size:15px;font-weight:800;margin-bottom:6px">{{ $job ? 'Edit Info Lowongan' : 'Tambah Info Lowongan' }}</div>
        <div style="font-size:12px;color:#94A3B8;margin-bottom:20px">Informasi lowongan kerja untuk siswa dan alumni</div>

        <form method="POST" action="{{ $job ? $updateUrl : $storeUrl }}" enctype="multipart/form-data">
            @csrf
            @if($job) @method('PUT') @endif

            <div class="fr"><label class="lbl">Posisi / Jabatan *</label>
                <input class="inp" name="title" required placeholder="Contoh: Graphic Designer" value="{{ old('title',$job->title??'') }}">
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px">
                <div class="fr"><label class="lbl">Perusahaan *</label>
                    <input class="inp" name="company" required placeholder="Nama perusahaan" value="{{ old('company',$job->company??'') }}">
                </div>
                <div class="fr"><label class="lbl">Lokasi</label>
                    <input class="inp" name="location" placeholder="Kota / Remote" value="{{ old('location',$job->location??'') }}">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px">
                <div class="fr"><label class="lbl">Estimasi Gaji</label>
                    <input class="inp" name="salary" placeholder="Contoh: 3-5 juta / Negosiasi" value="{{ old('salary',$job->salary??'') }}">
                </div>
                <div class="fr"><label class="lbl">Tipe Pekerjaan</label>
                    <select class="inp" name="type">
                        <option value="">— Pilih —</option>
                        @foreach(['Magang','Full-time','Part-time','Freelance'] as $t)
                            <option value="{{ $t }}" {{ old('type',$job->type??'')===$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="fr">
                <label class="lbl">Kontak Perusahaan <span style="color:#94A3B8;font-weight:400;text-transform:none;letter-spacing:0">(email / nomor HP / link pendaftaran)</span></label>
                <input class="inp" name="contact" placeholder="hrd@perusahaan.com / 08xxx / link.pendaftaran.com" value="{{ old('contact',$job->contact??'') }}">
                <div style="font-size:10px;color:#94A3B8;margin-top:4px">Kontak ini akan ditampilkan ke siswa sebagai cara melamar.</div>
            </div>

            <div class="fr"><label class="lbl">Jurusan yang Sesuai</label>
                <select class="inp" name="jurusan_id">
                    <option value="">— Semua Jurusan —</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id }}" {{ old('jurusan_id',$job->jurusan_id??'')==$j->id?'selected':'' }}>{{ $j->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="fr"><label class="lbl">Syarat Pengalaman</label>
                @php $lvl = (string) old('experience_level', $job->experience_level ?? 'fresh'); @endphp
                <select class="inp" name="experience_level">
                    <option value="fresh" {{ $lvl==='fresh'?'selected':'' }}>Fresh graduate</option>
                    <option value="exp" {{ $lvl==='exp'?'selected':'' }}>Berpengalaman (tanpa minimal tahun)</option>
                    <option value="1" {{ $lvl==='1'?'selected':'' }}>Minimal 1 tahun</option>
                    <option value="3" {{ $lvl==='3'?'selected':'' }}>Minimal 3 tahun</option>
                    <option value="5" {{ $lvl==='5'?'selected':'' }}>Minimal 5 tahun</option>
                </select>
                <div style="font-size:10px;color:#94A3B8;margin-top:4px">Dipakai sistem untuk menandai kecocokan lowongan dengan profil pelamar.</div>
            </div>

            <div class="fr"><label class="lbl">Deskripsi & Kualifikasi *</label>
                <textarea class="inp" name="description" rows="5" required style="resize:vertical"
                    placeholder="Tulis deskripsi pekerjaan, kualifikasi yang dibutuhkan...">{{ old('description',$job->description??'') }}</textarea>
            </div>

            <div class="fr"><label class="lbl">Logo / Gambar <span style="color:#94A3B8;font-weight:400;text-transform:none;letter-spacing:0">(opsional)</span></label>
                <input class="inp" type="file" name="image" accept="image/*" style="padding:7px 13px">
                <div style="font-size:10px;color:#94A3B8;margin-top:4px">Format JPG/PNG, maksimal 2MB</div>
                @if($job && $job->image)
                    <div style="margin-top:8px;display:flex;align-items:center;gap:10px">
                        <img src="{{ Storage::url($job->image) }}" style="width:60px;height:50px;object-fit:cover;border-radius:8px">
                        <span style="font-size:10px;color:#94A3B8">Upload baru untuk mengganti.</span>
                    </div>
                @endif
            </div>

            <div style="display:flex;gap:8px;padding-top:4px">
                <button type="submit" class="btn-primary" style="flex:1">
                    <i class="fa-solid fa-floppy-disk"></i> {{ $job ? 'Simpan Perubahan' : 'Publikasikan' }}
                </button>
                <a href="{{ $backUrl }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
