@extends('layouts.app')
@section('page-title','Ekspor Data')
@section('content')

{{-- EKSPOR SISWA --}}
<div class="card" style="margin-bottom:16px">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div style="display:flex;align-items:center;gap:14px">
            <div style="width:48px;height:48px;border-radius:12px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fa-solid fa-user-graduate" style="color:#2563EB;font-size:22px"></i>
            </div>
            <div>
                <div style="font-size:14px;font-weight:800;color:#0F172A">Data Siswa Aktif</div>
                <div style="font-size:12px;color:#64748B;margin-top:2px">
                    {{ number_format($totalSiswa) }} siswa · Kolom: Nama, Email, Jurusan, Angkatan, Kelas, Tgl Daftar
                </div>
            </div>
        </div>
        <a href="{{ route('admin.export.siswa') }}"
           style="display:inline-flex;align-items:center;gap:8px;background:#2563EB;color:#fff;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap">
            <i class="fa-solid fa-file-excel"></i> Ekspor Siswa
        </a>
    </div>
</div>

{{-- EKSPOR ALUMNI --}}
<div class="card" style="margin-bottom:16px">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div style="display:flex;align-items:center;gap:14px">
            <div style="width:48px;height:48px;border-radius:12px;background:#F5F3FF;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fa-solid fa-users" style="color:#7C3AED;font-size:22px"></i>
            </div>
            <div>
                <div style="font-size:14px;font-weight:800;color:#0F172A">Data Alumni</div>
                <div style="font-size:12px;color:#64748B;margin-top:2px">
                    {{ number_format($totalAlumni) }} alumni · Kolom: Nama, Email, Jurusan, Status Alumni, Pengalaman Kerja, Pendidikan
                </div>
            </div>
        </div>
        <a href="{{ route('admin.export.alumni') }}"
           style="display:inline-flex;align-items:center;gap:8px;background:#7C3AED;color:#fff;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap">
            <i class="fa-solid fa-file-excel"></i> Ekspor Alumni
        </a>
    </div>
</div>

{{-- EKSPOR KUESIONER --}}
<div class="card">
    <div style="font-size:14px;font-weight:800;margin-bottom:14px;display:flex;align-items:center;gap:8px">
        <i class="fa-solid fa-clipboard-list" style="color:#D97706"></i>
        Hasil Kuesioner
    </div>

    @forelse($kuesioners as $q)
    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #F1F5F9;flex-wrap:wrap;gap:10px">
        <div style="flex:1;min-width:0">
            <div style="font-size:13px;font-weight:700;color:#0F172A;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                {{ $q->title }}
                @if($q->isArchived())
                    <span class="bdg bdg-gr"><i class="fa-solid fa-box-archive" style="margin-right:3px"></i>Diarsipkan</span>
                @elseif($q->is_active)
                    <span class="bdg bdg-g">Aktif</span>
                @else
                    <span class="bdg bdg-gr">Nonaktif</span>
                @endif
            </div>
            <div style="font-size:11px;color:#94A3B8;margin-top:3px">
                {{ $q->questions_count }} pertanyaan ·
                <strong style="color:#0F172A">{{ number_format($q->responden_count) }}</strong> responden ·
                Dibuat {{ $q->created_at->format('d M Y') }}
            </div>
        </div>
        @if($q->responden_count > 0)
            <a href="{{ route('admin.export.kuesioner', $q->id) }}"
               style="display:inline-flex;align-items:center;gap:6px;background:#FFFBEB;border:1px solid #FDE68A;color:#92400E;padding:8px 16px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap">
                <i class="fa-solid fa-file-excel"></i> Ekspor Hasil
            </a>
        @else
            <span style="font-size:11px;color:#CBD5E1;font-style:italic">Belum ada responden</span>
        @endif
    </div>
    @empty
    <div style="text-align:center;padding:20px 0;color:#94A3B8;font-size:12px">
        Belum ada kuesioner yang tersedia.
    </div>
    @endforelse
</div>
@endsection
