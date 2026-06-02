@extends('layouts.app')
@section('page-title','Kelulusan Massal')
@section('content')

<div class="info-bar">
    <i class="fa-solid fa-circle-info"></i>
    Bulk update status kelulusan per angkatan. Status <strong>Graduated</strong> akan mengaktifkan menu Alumni.
</div>

<form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
    <select class="inp" style="width:180px" name="angkatan_id">
        <option value="">— Pilih Angkatan —</option>
        @foreach($angkatanList as $a)
            <option value="{{ $a->id }}" {{ request('angkatan_id')==$a->id?'selected':'' }}>Angkatan {{ $a->tahun }}</option>
        @endforeach
    </select>
    <select class="inp" style="width:210px" name="jurusan_id">
        <option value="">— Semua Jurusan —</option>
        @foreach($jurusanList as $j)
            <option value="{{ $j->id }}" {{ request('jurusan_id')==$j->id?'selected':'' }}>{{ $j->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-primary" style="padding:9px 18px;font-size:12px">
        <i class="fa-solid fa-search"></i> Tampilkan Data
    </button>
</form>

@if($students->count())
@php
    $stCounts=['active'=>0,'graduated'=>0,'not_graduated'=>0,'transferred'=>0,'dropout'=>0];
    foreach($students as $s){ if(isset($stCounts[$s->student_status])) $stCounts[$s->student_status]++; }
@endphp

{{-- Stat cards --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:20px">
    @foreach([['active','Aktif','#2563EB'],['graduated','Lulus','#10B981'],['not_graduated','Tdk Lulus','#EF4444'],['transferred','Transfer','#F59E0B'],['dropout','Dropout','#94A3B8']] as [$key,$label,$clr])
    <div class="card" style="text-align:center;padding:12px;border-top:3px solid {{ $clr }}">
        <div style="font-size:24px;font-weight:800;color:#0F172A">{{ $stCounts[$key] }}</div>
        <div style="font-size:10px;color:#94A3B8;margin-top:3px">{{ $label }}</div>
    </div>
    @endforeach
</div>

<form method="POST" action="/admin/graduation/bulk">
    @csrf
    <div style="margin-bottom:12px">
        <div style="font-size:13px;font-weight:800">{{ $students->count() }} siswa ditemukan</div>
    </div>
    <div class="card" style="padding:0">
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch">
        <table class="tbl" style="min-width:540px">
            <thead>
                <tr>
                    <th style="width:30%">Nama</th>
                    <th style="width:20%">Kelas</th>
                    <th style="width:20%">Status</th>
                    <th style="width:30%">Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $s)
                @php
                    $stStyle=['active'=>['bdg-b','Aktif'],'graduated'=>['bdg-g','Lulus'],'not_graduated'=>['bdg-r','Tidak Lulus'],'transferred'=>['bdg-a','Transfer'],'dropout'=>['bdg-gr','Dropout']];
                    [$bc,$bl]=$stStyle[$s->student_status]??['bdg-gr','—'];
                @endphp
                <tr>
                    <td>
                        <div style="font-size:13px;font-weight:700;color:#0F172A">{{ $s->name }}</div>
                        <div style="font-size:10px;color:#94A3B8">{{ $s->email }}</div>
                    </td>
                    <td style="font-size:12px;color:#64748B">{{ $s->class->name ?? '-' }}</td>
                    <td><span class="bdg {{ $bc }}">{{ $bl }}</span></td>
                    <td style="padding:8px 14px">
                        <input type="hidden" name="students[{{ $s->id }}][id]" value="{{ $s->id }}">
                        <select class="inp" name="students[{{ $s->id }}][status]"
                            style="font-size:12px;padding:7px 10px;position:relative;z-index:10"
                            onchange="this.style.borderColor='#F59E0B'">
                            <option value="active"        {{ $s->student_status==='active'?'selected':'' }}>Aktif</option>
                            <option value="graduated"     {{ $s->student_status==='graduated'?'selected':'' }}>Graduated ✓</option>
                            <option value="not_graduated" {{ $s->student_status==='not_graduated'?'selected':'' }}>Tidak Lulus</option>
                            <option value="transferred"   {{ $s->student_status==='transferred'?'selected':'' }}>Transfer</option>
                            <option value="dropout"       {{ $s->student_status==='dropout'?'selected':'' }}>Dropout</option>
                        </select>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
    <div style="margin-top:14px;display:flex;justify-content:flex-end">
        <button type="submit" class="btn-primary" style="padding:11px 28px;font-size:13px">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Semua
        </button>
    </div>
</form>
@else
<div class="card" style="text-align:center;padding:40px">
    <i class="fa-solid fa-graduation-cap" style="font-size:40px;color:#CBD5E1;margin-bottom:14px;display:block"></i>
    <div style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:6px">Pilih angkatan terlebih dahulu</div>
    <div style="font-size:12px;color:#94A3B8">Pilih angkatan dan jurusan untuk menampilkan data siswa.</div>
</div>
@endif
@endsection
