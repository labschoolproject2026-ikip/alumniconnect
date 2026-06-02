@extends('layouts.app')
@section('page-title','Dashboard')
@section('content')

{{-- ── STAT CARDS ── --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px" class="grid-stat-cards">
@foreach([
    ['fa-users',        'Total Pengguna', $totalUsers,   'Semua role',        '#2563EB'],
    ['fa-user-graduate','Alumni',         $totalAlumni,  'Sudah lulus',       '#10B981'],
    ['fa-user-check',   'Siswa Aktif',    $active,       'Siswa aktif saat ini', '#8B5CF6'],
] as [$ico,$label,$val,$sub,$clr])
<div class="card" style="border-top:3px solid {{ $clr }};padding:16px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
        <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em">{{ $label }}</div>
        <div style="width:32px;height:32px;border-radius:8px;background:{{ $clr }}18;display:flex;align-items:center;justify-content:center">
            <i class="fa-solid {{ $ico }}" style="color:{{ $clr }};font-size:13px"></i>
        </div>
    </div>
    <div style="font-size:clamp(20px,4vw,30px);font-weight:800;color:#0F172A;line-height:1;font-variant-numeric:tabular-nums">{{ number_format($val) }}</div>
    <div style="font-size:11px;color:#94A3B8;margin-top:6px">{{ $sub }}</div>
</div>
@endforeach
</div>

{{-- ── ROW 2: Bar Chart Jurusan + Bar Chart Angkatan ── --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px" class="grid-2col">

    {{-- Bar Chart: Siswa per Jurusan --}}
    <div class="card">
        <div style="margin-bottom:16px">
            <div style="font-size:13px;font-weight:800;color:#0F172A">Distribusi Siswa per Jurusan</div>
            <div style="font-size:11px;color:#94A3B8;margin-top:2px">Perbandingan siswa aktif dan alumni lulus</div>
        </div>
        <canvas id="chartJurusan" height="200"></canvas>
        <div style="display:flex;gap:14px;margin-top:12px">
            <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:#64748B">
                <div style="width:10px;height:10px;border-radius:2px;background:#2563EB"></div> Siswa Aktif
            </div>
            <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:#64748B">
                <div style="width:10px;height:10px;border-radius:2px;background:#10B981"></div> Alumni Lulus
            </div>
        </div>
    </div>

    {{-- Bar Chart: Alumni per Angkatan --}}
    <div class="card">
        <div style="margin-bottom:16px">
            <div style="font-size:13px;font-weight:800;color:#0F172A">Alumni per Angkatan</div>
            <div style="font-size:11px;color:#94A3B8;margin-top:2px">Jumlah alumni lulus per tahun angkatan</div>
        </div>
        <canvas id="chartAngkatan" height="200"></canvas>
        <div style="display:flex;gap:14px;margin-top:12px">
            <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:#64748B">
                <div style="width:10px;height:10px;border-radius:2px;background:#8B5CF6"></div> Alumni Lulus
            </div>
            <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:#64748B">
                <div style="width:10px;height:10px;border-radius:2px;background:#E2E8F0"></div> Siswa Aktif
            </div>
        </div>
    </div>
</div>

{{-- ── ROW 3: Doughnut Status + Doughnut Kelulusan + Statistik + Aksi ── --}}
<div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:14px" class="grid-4col">

    {{-- Doughnut: Status Alumni --}}
    <div class="card">
        <div style="margin-bottom:14px">
            <div style="font-size:13px;font-weight:800;color:#0F172A">Status Alumni</div>
            <div style="font-size:11px;color:#94A3B8;margin-top:2px">Kondisi setelah lulus</div>
        </div>
        <canvas id="chartStatus" height="200"></canvas>
        <div style="margin-top:12px">
            @php $stColors=['#10B981','#2563EB','#F59E0B','#94A3B8']; @endphp
            @foreach($statusData as $i => $sd)
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px">
                <div style="display:flex;align-items:center;gap:6px;font-size:10px;color:#64748B">
                    <div style="width:8px;height:8px;border-radius:50%;background:{{ $stColors[$i % 4] }}"></div>
                    {{ $sd['name'] }}
                </div>
                <span style="font-size:10px;font-weight:700;color:#0F172A">{{ $sd['count'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Doughnut: Tingkat Kelulusan --}}
    <div class="card">
        <div style="margin-bottom:14px">
            <div style="font-size:13px;font-weight:800;color:#0F172A">Tingkat Kelulusan</div>
            <div style="font-size:11px;color:#94A3B8;margin-top:2px">Komposisi status siswa</div>
        </div>
        <canvas id="chartKelulusan" height="200"></canvas>
        <div style="margin-top:12px">
            @foreach([['#10B981','Lulus',$graduated],['#2563EB','Aktif',$active],['#E2E8F0','Lainnya',$others]] as [$clr,$lbl,$val])
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px">
                <div style="display:flex;align-items:center;gap:6px;font-size:10px;color:#64748B">
                    <div style="width:8px;height:8px;border-radius:50%;background:{{ $clr }}"></div>
                    {{ $lbl }}
                </div>
                <span style="font-size:10px;font-weight:700;color:#0F172A">{{ $val }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Statistik Platform --}}
    <div class="card">
        <div style="font-size:13px;font-weight:800;color:#0F172A;margin-bottom:14px">Statistik Platform</div>
        @foreach([
            ['fa-briefcase',      'Lowongan Kerja', $totalJobs,     '#2563EB'],
            ['fa-comments',       'Forum Diskusi',  $totalForums,   '#8B5CF6'],
            ['fa-bullhorn',       'Berita',         $totalAnnounce, '#10B981'],
            ['fa-chalkboard-user','Guru Aktif',     $totalTeacher,  '#F59E0B'],
        ] as [$ico,$lbl,$val,$clr])
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #F8FAFC;min-width:0">
            <div style="width:28px;height:28px;border-radius:7px;background:{{ $clr }}18;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fa-solid {{ $ico }}" style="color:{{ $clr }};font-size:11px"></i>
            </div>
            <div style="flex:1;font-size:12px;color:#334155;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $lbl }}</div>
            <div style="font-size:14px;font-weight:800;color:#0F172A;flex-shrink:0;font-variant-numeric:tabular-nums">{{ number_format($val) }}</div>
        </div>
        @endforeach
    </div>

    {{-- Aksi Cepat --}}
    <div class="card">
        <div style="font-size:13px;font-weight:800;color:#0F172A;margin-bottom:14px">Aksi Cepat</div>
        @foreach([
            ['/admin/users',              'fa-users',          'Manajemen User',  '#2563EB', 0],
            ['/admin/graduation',         'fa-graduation-cap', 'Set Kelulusan',   '#10B981', null],
            ['/admin/announcements/create','fa-bullhorn',      'Buat Berita',     '#8B5CF6', null],
            ['/admin/jobs/create',        'fa-briefcase',      'Tambah Lowongan', '#F59E0B', null],
            ['/directory',                'fa-address-book',   'Direktori',       '#64748B', null],
        ] as [$url,$ico,$title,$clr,$badge])
        <a href="{{ $url }}" style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:9px;text-decoration:none;margin-bottom:3px"
           onmouseover="this.style.background='#F8FAFF'" onmouseout="this.style.background='transparent'">
            <div style="width:28px;height:28px;border-radius:8px;background:{{ $clr }}18;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fa-solid {{ $ico }}" style="color:{{ $clr }};font-size:11px"></i>
            </div>
            <div style="flex:1;font-size:12px;font-weight:600;color:#0F172A">{{ $title }}</div>
            @if($badge && $badge > 0)
                <span class="bdg bdg-r" style="font-size:9px">{{ $badge }}</span>
            @endif
            <i class="fa-solid fa-chevron-right" style="font-size:9px;color:#CBD5E1"></i>
        </a>
        @endforeach
    </div>
</div>

{{-- ── CHART.JS ── --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Plus Jakarta Sans', 'Segoe UI', sans-serif";
Chart.defaults.font.size   = 11;
Chart.defaults.color       = '#94A3B8';

const grid = { color: '#F1F5F9', drawBorder: false };
const tick  = { color: '#64748B', font: { size: 10, weight: '600' } };

// ── 1. Bar Chart Jurusan ──
new Chart(document.getElementById('chartJurusan'), {
    type: 'bar',
    data: {
        labels: @json($jurusanLabels),
        datasets: [
            {
                label: 'Siswa Aktif',
                data: @json($jurusanAktif),
                backgroundColor: '#2563EB',
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Alumni Lulus',
                data: @json($jurusanLulus),
                backgroundColor: '#10B981',
                borderRadius: 6,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    title: (items) => @json($jurusanFull)[items[0].dataIndex],
                }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: tick },
            y: { grid, ticks: { ...tick, stepSize: 1 }, beginAtZero: true }
        }
    }
});

// ── 2. Bar Chart Angkatan ──
new Chart(document.getElementById('chartAngkatan'), {
    type: 'bar',
    data: {
        labels: @json($angkatanLabels),
        datasets: [
            {
                label: 'Alumni Lulus',
                data: @json($angkatanAlumni),
                backgroundColor: '#8B5CF6',
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Siswa Aktif',
                data: @json($angkatanSiswa),
                backgroundColor: '#E2E8F0',
                borderRadius: 6,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: tick },
            y: { grid, ticks: { ...tick, stepSize: 1 }, beginAtZero: true }
        }
    }
});

// ── 3. Doughnut Status Alumni ──
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: @json($statusLabels),
        datasets: [{
            data: @json($statusCounts),
            backgroundColor: ['#10B981','#2563EB','#F59E0B','#94A3B8'],
            borderWidth: 2,
            borderColor: '#ffffff',
            hoverOffset: 6,
        }]
    },
    options: {
        responsive: true,
        cutout: '70%',
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (i) => ` ${i.label}: ${i.raw} alumni` } }
        }
    }
});

// ── 4. Doughnut Kelulusan ──
new Chart(document.getElementById('chartKelulusan'), {
    type: 'doughnut',
    data: {
        labels: @json($kelulusanLabels),
        datasets: [{
            data: @json($kelulusanCounts),
            backgroundColor: ['#10B981','#2563EB','#E2E8F0'],
            borderWidth: 2,
            borderColor: '#ffffff',
            hoverOffset: 6,
        }]
    },
    options: {
        responsive: true,
        cutout: '70%',
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (i) => ` ${i.label}: ${i.raw} siswa` } }
        }
    }
});
</script>

<style>
@media (max-width: 768px) {
    .grid-stat-cards { grid-template-columns: repeat(2, 1fr) !important; }
    .grid-2col       { grid-template-columns: 1fr !important; }
    .grid-4col       { grid-template-columns: repeat(2, 1fr) !important; }
}
@media (max-width: 480px) {
    .grid-stat-cards { grid-template-columns: repeat(2, 1fr) !important; }
    .grid-4col       { grid-template-columns: 1fr !important; }
}
</style>
@endsection
