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

    {{-- Bar Chart: Siswa per Jurusan — filter: Angkatan --}}
    <div class="card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:16px">
            <div style="min-width:0">
                <div style="font-size:13px;font-weight:800;color:#0F172A">Distribusi Siswa per Jurusan</div>
                <div style="font-size:11px;color:#94A3B8;margin-top:2px">Perbandingan siswa aktif dan alumni lulus</div>
            </div>
            <select class="chart-filter" data-chart="jurusan" data-param="angkatan_id" aria-label="Filter angkatan diagram jurusan">
                <option value="">Semua Angkatan</option>
                @foreach($filterAngkatan as $a)
                    <option value="{{ $a->id }}">{{ $a->tahun }}</option>
                @endforeach
            </select>
        </div>
        <div style="position:relative">
            <canvas id="chartJurusan" height="200"></canvas>
            <div class="chart-empty" id="emptyJurusan" hidden>Tidak ada data</div>
        </div>
        <div style="display:flex;gap:14px;margin-top:12px">
            <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:#64748B">
                <div style="width:10px;height:10px;border-radius:2px;background:#2563EB"></div> Siswa Aktif
            </div>
            <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:#64748B">
                <div style="width:10px;height:10px;border-radius:2px;background:#10B981"></div> Alumni Lulus
            </div>
        </div>
    </div>

    {{-- Bar Chart: Alumni per Angkatan — filter: Jurusan --}}
    <div class="card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:16px">
            <div style="min-width:0">
                <div style="font-size:13px;font-weight:800;color:#0F172A">Alumni per Angkatan</div>
                <div style="font-size:11px;color:#94A3B8;margin-top:2px">Jumlah alumni lulus per tahun angkatan</div>
            </div>
            <select class="chart-filter" data-chart="angkatan" data-param="jurusan_id" aria-label="Filter jurusan diagram angkatan">
                <option value="">Semua Jurusan</option>
                @foreach($filterJurusan as $j)
                    <option value="{{ $j->id }}">{{ $j->name }}</option>
                @endforeach
            </select>
        </div>
        <div style="position:relative">
            <canvas id="chartAngkatan" height="200"></canvas>
            <div class="chart-empty" id="emptyAngkatan" hidden>Tidak ada data</div>
        </div>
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

    {{-- Doughnut: Status Alumni — filter: Angkatan --}}
    <div class="card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:14px">
            <div style="min-width:0">
                <div style="font-size:13px;font-weight:800;color:#0F172A">Status Alumni</div>
                <div style="font-size:11px;color:#94A3B8;margin-top:2px">Kondisi setelah lulus</div>
            </div>
            <select class="chart-filter" data-chart="status" data-param="angkatan_id" aria-label="Filter angkatan diagram status alumni">
                <option value="">Semua</option>
                @foreach($filterAngkatan as $a)
                    <option value="{{ $a->id }}">{{ $a->tahun }}</option>
                @endforeach
            </select>
        </div>
        <div style="position:relative">
            <canvas id="chartStatus" height="200"></canvas>
            <div class="chart-empty" id="emptyStatus" hidden>Tidak ada data</div>
        </div>
        <div style="margin-top:12px" id="legendStatus"></div>
    </div>

    {{-- Doughnut: Tingkat Kelulusan — filter: Jurusan --}}
    <div class="card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:14px">
            <div style="min-width:0">
                <div style="font-size:13px;font-weight:800;color:#0F172A">Tingkat Kelulusan</div>
                <div style="font-size:11px;color:#94A3B8;margin-top:2px">Komposisi status siswa</div>
            </div>
            <select class="chart-filter" data-chart="kelulusan" data-param="jurusan_id" aria-label="Filter jurusan diagram tingkat kelulusan">
                <option value="">Semua</option>
                @foreach($filterJurusan as $j)
                    <option value="{{ $j->id }}">{{ $j->name }}</option>
                @endforeach
            </select>
        </div>
        <div style="position:relative">
            <canvas id="chartKelulusan" height="200"></canvas>
            <div class="chart-empty" id="emptyKelulusan" hidden>Tidak ada data</div>
        </div>
        <div style="margin-top:12px" id="legendKelulusan"></div>
    </div>

    {{-- Statistik Platform (tidak difilter — tidak punya dimensi angkatan/jurusan) --}}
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

const CHART_URL  = @json(route('admin.dashboard.chart'));
const ST_COLORS  = ['#10B981','#2563EB','#F59E0B','#94A3B8'];
const KEL_COLORS = ['#10B981','#2563EB','#E2E8F0'];

const sum = arr => arr.reduce((a, b) => a + Number(b || 0), 0);

// ── 1. Bar Chart Jurusan ──
let jurusanFull = @json($chartJurusan['fullLabels']);

const chartJurusan = new Chart(document.getElementById('chartJurusan'), {
    type: 'bar',
    data: {
        labels: @json($chartJurusan['labels']),
        datasets: [
            {
                label: 'Siswa Aktif',
                data: @json($chartJurusan['aktif']),
                backgroundColor: '#2563EB',
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Alumni Lulus',
                data: @json($chartJurusan['lulus']),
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
                    title: (items) => jurusanFull[items[0].dataIndex] ?? items[0].label,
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
const chartAngkatan = new Chart(document.getElementById('chartAngkatan'), {
    type: 'bar',
    data: {
        labels: @json($chartAngkatan['labels']),
        datasets: [
            {
                label: 'Alumni Lulus',
                data: @json($chartAngkatan['alumni']),
                backgroundColor: '#8B5CF6',
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Siswa Aktif',
                data: @json($chartAngkatan['siswa']),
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
const chartStatus = new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: @json($chartStatus['labels']),
        datasets: [{
            data: @json($chartStatus['counts']),
            backgroundColor: ST_COLORS,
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
const chartKelulusan = new Chart(document.getElementById('chartKelulusan'), {
    type: 'doughnut',
    data: {
        labels: @json($chartKelulusan['labels']),
        datasets: [{
            data: @json($chartKelulusan['counts']),
            backgroundColor: KEL_COLORS,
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

// ── Legend dinamis (ikut berubah saat filter diganti) ──
function renderLegend(elId, detail, colors) {
    const el = document.getElementById(elId);
    el.innerHTML = detail.map((d, i) => `
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px">
            <div style="display:flex;align-items:center;gap:6px;font-size:10px;color:#64748B;min-width:0">
                <div style="width:8px;height:8px;border-radius:50%;flex-shrink:0;background:${colors[i % colors.length]}"></div>
                <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${escapeHtml(d.name)}</span>
            </div>
            <span style="font-size:10px;font-weight:700;color:#0F172A;flex-shrink:0">${Number(d.count).toLocaleString('id-ID')}</span>
        </div>`).join('');
}

function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, c => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));
}

function toggleEmpty(elId, isEmpty) {
    document.getElementById(elId).hidden = !isEmpty;
}

// ── Render awal ──
renderLegend('legendStatus',    @json($chartStatus['detail']),    ST_COLORS);
renderLegend('legendKelulusan', @json($chartKelulusan['detail']), KEL_COLORS);
toggleEmpty('emptyJurusan',   sum(@json($chartJurusan['aktif'])) + sum(@json($chartJurusan['lulus'])) === 0);
toggleEmpty('emptyAngkatan',  sum(@json($chartAngkatan['alumni'])) + sum(@json($chartAngkatan['siswa'])) === 0);
toggleEmpty('emptyStatus',    sum(@json($chartStatus['counts'])) === 0);
toggleEmpty('emptyKelulusan', sum(@json($chartKelulusan['counts'])) === 0);

// ── Handler filter per diagram ──
const RENDER = {
    jurusan(d) {
        jurusanFull = d.fullLabels;
        chartJurusan.data.labels            = d.labels;
        chartJurusan.data.datasets[0].data  = d.aktif;
        chartJurusan.data.datasets[1].data  = d.lulus;
        chartJurusan.update();
        toggleEmpty('emptyJurusan', sum(d.aktif) + sum(d.lulus) === 0);
    },
    angkatan(d) {
        chartAngkatan.data.labels           = d.labels;
        chartAngkatan.data.datasets[0].data = d.alumni;
        chartAngkatan.data.datasets[1].data = d.siswa;
        chartAngkatan.update();
        toggleEmpty('emptyAngkatan', sum(d.alumni) + sum(d.siswa) === 0);
    },
    status(d) {
        chartStatus.data.labels           = d.labels;
        chartStatus.data.datasets[0].data = d.counts;
        chartStatus.update();
        renderLegend('legendStatus', d.detail, ST_COLORS);
        toggleEmpty('emptyStatus', sum(d.counts) === 0);
    },
    kelulusan(d) {
        chartKelulusan.data.labels           = d.labels;
        chartKelulusan.data.datasets[0].data = d.counts;
        chartKelulusan.update();
        renderLegend('legendKelulusan', d.detail, KEL_COLORS);
        toggleEmpty('emptyKelulusan', sum(d.counts) === 0);
    },
};

// Simpan nilai filter tiap diagram, supaya nanti gampang ditambah dropdown kedua.
const state = { jurusan: {}, angkatan: {}, status: {}, kelulusan: {} };

document.querySelectorAll('.chart-filter').forEach(sel => {
    sel.addEventListener('change', async () => {
        const chart = sel.dataset.chart;
        state[chart][sel.dataset.param] = sel.value;

        const qs = new URLSearchParams({ chart, ...state[chart] });
        sel.disabled = true;

        try {
            const res = await fetch(`${CHART_URL}?${qs.toString()}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            RENDER[chart](await res.json());
        } catch (e) {
            console.error('Gagal memuat data diagram:', e);
        } finally {
            sel.disabled = false;
        }
    });
});
</script>

<style>
.chart-filter {
    font-size: 10px;
    font-weight: 600;
    color: #475569;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    padding: 4px 6px;
    cursor: pointer;
    max-width: 118px;
    flex-shrink: 0;
    outline: none;
    transition: border-color .15s, background .15s;
}
.chart-filter:hover  { border-color: #CBD5E1; background: #fff; }
.chart-filter:focus  { border-color: #2563EB; background: #fff; }
.chart-filter:disabled { opacity: .55; cursor: wait; }

.chart-empty {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 600;
    color: #CBD5E1;
    pointer-events: none;
}
/* Atribut hidden harus menang atas display:flex di atas */
.chart-empty[hidden] { display: none; }

@media (max-width: 768px) {
    .grid-stat-cards { grid-template-columns: repeat(2, 1fr) !important; }
    .grid-2col       { grid-template-columns: 1fr !important; }
    .grid-4col       { grid-template-columns: repeat(2, 1fr) !important; }
    .chart-filter    { max-width: 104px; }
}
@media (max-width: 480px) {
    .grid-stat-cards { grid-template-columns: repeat(2, 1fr) !important; }
    .grid-4col       { grid-template-columns: 1fr !important; }
}
</style>
@endsection
