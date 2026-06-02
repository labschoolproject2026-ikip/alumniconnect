@extends('layouts.app')
@section('page-title', $announcement ? 'Edit Berita' : 'Buat Berita')
@section('content')

<div style="max-width:640px">
    <div style="margin-bottom:16px">
        <a href="/teacher/announcements" style="font-size:12px;color:#2563EB;text-decoration:none;font-weight:600">← Kembali ke daftar berita</a>
    </div>

    <div class="card">
        <div style="font-size:14px;font-weight:800;margin-bottom:18px">
            {{ $announcement ? 'Edit Berita' : 'Buat Berita Baru' }}
        </div>

        <form method="POST"
              action="{{ $announcement ? '/teacher/announcements/'.$announcement->id : '/teacher/announcements' }}"
              enctype="multipart/form-data">
            @csrf
            @if($announcement) @method('PUT') @endif

            <div style="margin-bottom:13px">
                <label class="lbl">Judul Berita</label>
                <input class="inp" type="text" name="title"
                       value="{{ old('title', $announcement->title ?? '') }}"
                       required placeholder="Tulis judul berita...">
                @error('title')<div style="font-size:11px;color:#991B1B;margin-top:3px">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:13px">
                <label class="lbl">Kategori</label>
                <select class="inp" name="category" required>
                    <option value="">— Pilih Kategori —</option>
                    @foreach(['Akademik','Prestasi','Kegiatan','Umum'] as $cat)
                    <option value="{{ $cat }}" {{ old('category', $announcement->category ?? '') === $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                    @endforeach
                </select>
                @error('category')<div style="font-size:11px;color:#991B1B;margin-top:3px">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:13px">
                <label class="lbl">Isi Berita</label>
                <textarea class="inp" name="content" rows="6" required
                          style="resize:vertical"
                          placeholder="Tulis isi berita di sini...">{{ old('content', $announcement->content ?? '') }}</textarea>
                @error('content')<div style="font-size:11px;color:#991B1B;margin-top:3px">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:18px">
                <label class="lbl">Gambar (opsional)</label>
                <input class="inp" type="file" name="image" accept="image/jpg,image/jpeg,image/png"
                       style="padding:7px 13px">
                <div style="font-size:10px;color:#94A3B8;margin-top:4px">Format: JPG, PNG. Maks 2MB.</div>
                @if($announcement && $announcement->image)
                <div style="margin-top:8px;display:flex;align-items:center;gap:10px">
                    <img src="{{ Storage::url($announcement->image) }}"
                         style="width:80px;height:60px;object-fit:cover;border-radius:8px;border:1px solid #E2E8F0">
                    <span style="font-size:11px;color:#94A3B8">Gambar saat ini. Upload baru untuk mengganti.</span>
                </div>
                @endif
                @error('image')<div style="font-size:11px;color:#991B1B;margin-top:3px">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;gap:8px">
                <button type="submit" class="btn-blue" style="flex:1">
                    {{ $announcement ? 'Simpan Perubahan' : 'Publikasikan Berita' }}
                </button>
                <a href="/teacher/announcements" class="btn-outline" style="text-decoration:none;display:flex;align-items:center">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
