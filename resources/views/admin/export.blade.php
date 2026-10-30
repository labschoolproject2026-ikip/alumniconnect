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
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
            <select id="siswa-jurusan" class="inp" style="width:auto;min-width:170px;padding:8px 12px;font-size:12px">
                <option value="">Semua Jurusan</option>
                @foreach($jurusanList as $j)
                    <option value="{{ $j->id }}">{{ $j->name }}</option>
                @endforeach
            </select>
            <select id="siswa-kelas" class="inp" style="width:auto;min-width:150px;padding:8px 12px;font-size:12px">
                <option value="">Semua Kelas</option>
                @foreach($classesList as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
            <select id="siswa-angkatan" class="inp" style="width:auto;min-width:130px;padding:8px 12px;font-size:12px">
                <option value="">Semua Angkatan</option>
                @foreach($angkatanList as $a)
                    <option value="{{ $a->id }}">{{ $a->tahun }}</option>
                @endforeach
            </select>
            <a id="btn-siswa"
               href="{{ route('admin.export.siswa') }}"
               style="display:inline-flex;align-items:center;gap:8px;background:#2563EB;color:#fff;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap">
                <i class="fa-solid fa-file-excel"></i> Ekspor Siswa
            </a>
        </div>
        <div id="siswa-count" style="font-size:11px;color:#2563EB;font-weight:700;margin-left:8px"></div>
        <div id="siswa-filter-info" style="font-size:11px;color:#64748B;font-style:italic;margin-left:8px"></div>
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
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
            <select id="alumni-jurusan" class="inp" style="width:auto;min-width:170px;padding:8px 12px;font-size:12px">
                <option value="">Semua Jurusan</option>
                @foreach($jurusanList as $j)
                    <option value="{{ $j->id }}">{{ $j->name }}</option>
                @endforeach
            </select>
            <select id="alumni-kelas" class="inp" style="width:auto;min-width:150px;padding:8px 12px;font-size:12px">
                <option value="">Semua Kelas</option>
                @foreach($classesList as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
            <select id="alumni-angkatan" class="inp" style="width:auto;min-width:130px;padding:8px 12px;font-size:12px">
                <option value="">Semua Angkatan</option>
                @foreach($angkatanList as $a)
                    <option value="{{ $a->id }}">{{ $a->tahun }}</option>
                @endforeach
            </select>
            <a id="btn-alumni"
               href="{{ route('admin.export.alumni') }}"
               style="display:inline-flex;align-items:center;gap:8px;background:#7C3AED;color:#fff;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap">
                <i class="fa-solid fa-file-excel"></i> Ekspor Alumni
            </a>
        </div>
        <div id="alumni-count" style="font-size:11px;color:#2563ED;font-weight:700;margin-left:8px"></div>
        <div id="alumni-filter-info" style="font-size:11px;color:#64748B;font-style:italic;margin-left:8px"></div>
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

<script>
function buildUrl(base, jurusanEl, kelasEl, angkatanEl, infoEl) {
    const params = new URLSearchParams();
    if (jurusanEl.value) params.set('jurusan_id', jurusanEl.value);
    if (kelasEl.value)   params.set('classes_id', kelasEl.value);
    if (angkatanEl.value) params.set('angkatan_id', angkatanEl.value);

    const label = [];
    if (jurusanEl.options[jurusanEl.selectedIndex]?.text && jurusanEl.value) label.push('Jurusan: '+jurusanEl.options[jurusanEl.selectedIndex].text);
    if (kelasEl.options[kelasEl.selectedIndex]?.text && kelasEl.value) label.push('Kelas: '+kelasEl.options[kelasEl.selectedIndex].text);
    if (angkatanEl.options[angkatanEl.selectedIndex]?.text && angkatanEl.value) label.push('Angkatan: '+angkatanEl.options[angkatanEl.selectedIndex].text);

    const url = base + (params.toString() ? '?'+params.toString() : '');
    infoEl.textContent = label.length ? 'Filter aktif: '+label.join(' · ') : 'Filter: semua data';
    return url;
}

// Hitung data sesuai filter via AJAX, tampilkan di halaman sebelum klik Ekspor
async function fetchCount(url, countEl) {
    try {
        const res = await fetch(url);
        const data = await res.json();
        countEl.textContent = data.count + ' data';
    } catch (e) {
        countEl.textContent = '? data';
    }
}

function initExport(btnId, jurusanId, kelasId, angkatanId, infoId, countId, countUrl) {
    const btn   = document.getElementById(btnId);
    const ju    = document.getElementById(jurusanId);
    const kl    = document.getElementById(kelasId);
    const an    = document.getElementById(angkatanId);
    const info  = document.getElementById(infoId);
    const count = document.getElementById(countId);
    const base  = btn.getAttribute('href');
    if (!btn || !ju || !kl || !an || !info || !count || !base) return;

    const refresh = () => {
        btn.href = buildUrl(base, ju, kl, an, info);
        const params = new URLSearchParams();
        if (ju.value) params.set('jurusan_id', ju.value);
        if (kl.value) params.set('classes_id', kl.value);
        if (an.value) params.set('angkatan_id', an.value);
        fetchCount(countUrl + (params.toString() ? '?' + params.toString() : ''), count);
    };

    ju.addEventListener('change', refresh);
    kl.addEventListener('change', refresh);
    an.addEventListener('change', refresh);
    refresh();
}

initExport('btn-siswa',   'siswa-jurusan',   'siswa-kelas',   'siswa-angkatan',   'siswa-filter-info',   'siswa-count',   '{{ route("admin.export.siswa.count") }}');
initExport('btn-alumni',  'alumni-jurusan',  'alumni-kelas',  'alumni-angkatan',  'alumni-filter-info',  'alumni-count',  '{{ route("admin.export.alumni.count") }}');
</script>
@endsection
