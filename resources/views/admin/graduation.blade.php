@extends('layouts.app')
@section('page-title','Kelulusan Massal')
@section('content')

<div class="info-bar">
    <i class="fa-solid fa-circle-info"></i>
    Perbarui status kelulusan siswa per angkatan. Status <strong>Lulus</strong> akan mengaktifkan menu Alumni.
</div>

{{-- Filter angkatan & jurusan --}}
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
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:20px" class="grad-stat-grid">
    @foreach([['active','Aktif','#2563EB'],['graduated','Lulus','#10B981'],['not_graduated','Tdk Lulus','#EF4444'],['transferred','Transfer','#F59E0B'],['dropout','Dropout','#94A3B8']] as [$key,$label,$clr])
    <div class="card" style="text-align:center;padding:12px;border-top:3px solid {{ $clr }}">
        <div style="font-size:24px;font-weight:800;color:#0F172A">{{ $stCounts[$key] }}</div>
        <div style="font-size:10px;color:#94A3B8;margin-top:3px">{{ $label }}</div>
    </div>
    @endforeach
</div>

<form method="POST" action="/admin/graduation/bulk">
    @csrf

    {{-- Header baris: judul + bulk action bar --}}
    <div style="display:flex;align-items:center;justify-content:space-between;
                margin-bottom:12px;flex-wrap:wrap;gap:8px">
        <div style="font-size:13px;font-weight:800">{{ $students->count() }} siswa ditemukan</div>

        {{-- Bulk bar: muncul saat ada yang dicentang --}}
        <div id="bulkBar" style="display:none;align-items:center;gap:8px;flex-wrap:wrap">
            <span id="bulkCount" style="font-size:12px;font-weight:700;color:#92400E"></span>
            <button type="button" onclick="setBulkStatus('graduated')"
                style="background:#10B981;border:none;border-radius:8px;padding:7px 14px;
                       font-size:12px;font-weight:700;color:#fff;cursor:pointer">
                <i class="fa-solid fa-graduation-cap"></i> Tandai Lulus
            </button>
            <button type="button" onclick="setBulkStatus('active')"
                style="background:#2563EB;border:none;border-radius:8px;padding:7px 14px;
                       font-size:12px;font-weight:700;color:#fff;cursor:pointer">
                <i class="fa-solid fa-rotate-left"></i> Set Aktif
            </button>
            <button type="button" onclick="clearSelection()"
                style="background:#F1F5F9;border:none;border-radius:8px;padding:7px 14px;
                       font-size:12px;font-weight:600;color:#334155;cursor:pointer">
                Batal
            </button>
        </div>
    </div>

    <div class="card" style="padding:0">
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch">
        <table class="tbl" style="min-width:540px">
            <thead>
                <tr>
                    {{-- Checkbox all --}}
                    <th style="width:36px;padding:9px 13px">
                        <input type="checkbox" id="checkAll" onchange="toggleAll(this)"
                               style="width:15px;height:15px;cursor:pointer;accent-color:#10B981">
                    </th>
                    <th style="width:28%">Nama</th>
                    <th style="width:18%">Kelas</th>
                    <th style="width:18%">Status</th>
                    <th style="width:28%">Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $s)
                @php
                    $stStyle=['active'=>['bdg-b','Aktif'],'graduated'=>['bdg-g','Lulus'],
                              'not_graduated'=>['bdg-r','Tidak Lulus'],
                              'transferred'=>['bdg-a','Transfer'],'dropout'=>['bdg-gr','Dropout']];
                    [$bc,$bl]=$stStyle[$s->student_status]??['bdg-gr','—'];
                @endphp
                <tr>
                    <td style="padding:8px 13px">
                        <input type="checkbox" name="selected_ids[]" value="{{ $s->id }}"
                               class="row-check" onchange="updateBulkBar()"
                               style="width:15px;height:15px;cursor:pointer;accent-color:#10B981">
                    </td>
                    <td>
                        <div style="font-size:13px;font-weight:700;color:#0F172A">{{ $s->name }}</div>
                        <div style="font-size:10px;color:#94A3B8">{{ $s->email }}</div>
                    </td>
                    <td style="font-size:12px;color:#64748B">{{ $s->class->name ?? '-' }}</td>
                    <td><span class="bdg {{ $bc }}">{{ $bl }}</span></td>
                    <td style="padding:8px 14px">
                        <input type="hidden" name="students[{{ $s->id }}][id]" value="{{ $s->id }}">
                        <select class="inp status-select" name="students[{{ $s->id }}][status]"
                                data-id="{{ $s->id }}"
                                style="font-size:12px;padding:7px 10px"
                                onchange="this.style.borderColor='#F59E0B'">
                            <option value="active"        {{ $s->student_status==='active'       ?'selected':'' }}>Aktif</option>
                            <option value="graduated"     {{ $s->student_status==='graduated'    ?'selected':'' }}>Graduated ✓</option>
                            <option value="not_graduated" {{ $s->student_status==='not_graduated'?'selected':'' }}>Tidak Lulus</option>
                            <option value="transferred"   {{ $s->student_status==='transferred'  ?'selected':'' }}>Transfer</option>
                            <option value="dropout"       {{ $s->student_status==='dropout'      ?'selected':'' }}>Dropout</option>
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

<style>
@media (max-width: 768px) {
    .grad-stat-grid { grid-template-columns: repeat(3,1fr) !important; }
}
@media (max-width: 480px) {
    .grad-stat-grid { grid-template-columns: repeat(2,1fr) !important; }
}
</style>

<script>
function toggleAll(cb) {
    document.querySelectorAll('.row-check').forEach(c => c.checked = cb.checked);
    updateBulkBar();
}

function updateBulkBar() {
    var checked  = document.querySelectorAll('.row-check:checked');
    var bar      = document.getElementById('bulkBar');
    var count    = document.getElementById('bulkCount');
    var checkAll = document.getElementById('checkAll');
    var all      = document.querySelectorAll('.row-check');

    if (checked.length > 0) {
        bar.style.display = 'flex';
        count.textContent = checked.length + ' siswa dipilih';
    } else {
        bar.style.display = 'none';
    }
    checkAll.indeterminate = checked.length > 0 && checked.length < all.length;
    checkAll.checked = all.length > 0 && checked.length === all.length;
}

function clearSelection() {
    document.querySelectorAll('.row-check').forEach(c => c.checked = false);
    document.getElementById('checkAll').checked = false;
    document.getElementById('checkAll').indeterminate = false;
    document.getElementById('bulkBar').style.display = 'none';
}

// Set dropdown status semua yang dicentang sekaligus
function setBulkStatus(status) {
    var checked = document.querySelectorAll('.row-check:checked');
    if (checked.length === 0) return;

    var label = status === 'graduated' ? 'Graduated ✓' : 'Aktif';
    checked.forEach(function(cb) {
        var id  = cb.value;
        var sel = document.querySelector('select[data-id="' + id + '"]');
        if (sel) {
            sel.value = status;
            sel.style.borderColor = '#F59E0B'; // highlight berubah
        }
    });

    // Tampilkan notif ringan
    var count = document.getElementById('bulkCount');
    count.textContent = checked.length + ' siswa → ' + label + ' (belum tersimpan, klik Simpan Semua)';
}
</script>
@endsection
