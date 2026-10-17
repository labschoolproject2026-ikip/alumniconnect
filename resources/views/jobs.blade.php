@extends('layouts.app')
@section('page-title','Info Lowongan')
@section('content')
@php
    $user      = auth()->user();
    $isTeacher = $user->role === 'teacher';
    $isAdmin   = $user->role === 'admin';
    $isStudent = $user->role === 'student';
    $isAlumni  = $isStudent && $user->student_status === 'graduated';
    $canManage = $isTeacher || $isAdmin;
    // Cek semua minat user sekaligus untuk efisiensi
    $userMinatIds = $isStudent
        ? \App\Models\JobApplication::where('user_id',$user->id)->pluck('job_id')->toArray()
        : [];
    $createUrl = $isAdmin ? '/admin/jobs/create' : '/jobs/create';
@endphp

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:10px">
    <div>
        <div style="font-size:18px;font-weight:800;color:#0F172A">Info Lowongan Kerja</div>
        <div style="font-size:12px;color:#94A3B8;margin-top:2px">{{ $jobs->total() }} lowongan tersedia · Hubungi perusahaan langsung untuk melamar</div>
    </div>
    <div style="display:flex;gap:8px">
        @if($isAlumni)
            <a href="#share" onclick="document.getElementById('shareForm').style.display='block';this.style.display='none'" class="btn-outline" style="font-size:12px;padding:8px 14px">
                <i class="fa-solid fa-share-nodes"></i> Bagikan Lowongan
            </a>
        @endif
        @if($canManage)
            <a href="{{ $createUrl }}" class="btn-primary" style="font-size:12px;padding:8px 14px">
                <i class="fa-solid fa-plus"></i> Tambah Lowongan
            </a>
        @endif
    </div>
</div>

{{-- Form bagikan lowongan (alumni) --}}
@if($isAlumni)
<div id="shareForm" style="display:none;margin-bottom:20px">
    <div class="card" style="border-left:4px solid #0F2744">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
            <div style="font-size:14px;font-weight:800">Bagikan Info Lowongan</div>
            <button type="button" onclick="document.getElementById('shareForm').style.display='none';document.querySelector('[onclick*=shareForm]').style.display='flex'"
                style="background:none;border:none;font-size:18px;color:#94A3B8;cursor:pointer">×</button>
        </div>
        <form method="POST" action="/alumni/jobs" enctype="multipart/form-data">
            @csrf
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px">
                <div class="fr"><label class="lbl">Posisi *</label><input class="inp" name="title" required placeholder="Contoh: Graphic Designer"></div>
                <div class="fr"><label class="lbl">Perusahaan *</label><input class="inp" name="company" required></div>
                <div class="fr"><label class="lbl">Lokasi</label><input class="inp" name="location" placeholder="Kota / Remote"></div>
                <div class="fr"><label class="lbl">Tipe</label><select class="inp" name="type"><option value="">—</option>@foreach(['Magang','Full-time','Part-time','Freelance'] as $t)<option>{{ $t }}</option>@endforeach</select></div>
                <div class="fr"><label class="lbl">Estimasi Gaji</label><input class="inp" name="salary" placeholder="Contoh: 3-5 juta / Negosiasi"></div>
                <div class="fr"><label class="lbl">Kontak / Email Perusahaan</label><input class="inp" name="contact" placeholder="hrd@perusahaan.com / 08xxx"></div>
                <div class="fr"><label class="lbl">Jurusan</label><select class="inp" name="jurusan_id"><option value="">Semua</option>@foreach(\App\Models\Jurusan::all() as $j)<option value="{{ $j->id }}">{{ $j->name }}</option>@endforeach</select></div>
                <div class="fr"><label class="lbl">Syarat Pengalaman</label><select class="inp" name="experience_level"><option value="fresh">Fresh graduate</option><option value="exp">Berpengalaman (tanpa minimal tahun)</option><option value="1">Minimal 1 tahun</option><option value="3">Minimal 3 tahun</option><option value="5">Minimal 5 tahun</option></select></div>
            </div>
            <div class="fr"><label class="lbl">Deskripsi & Cara Melamar *</label><textarea class="inp" name="description" rows="3" required style="resize:vertical" placeholder="Tulis kualifikasi, cara melamar, link pendaftaran..."></textarea></div>
            <button type="submit" class="btn-primary" style="font-size:12px"><i class="fa-solid fa-paper-plane"></i> Bagikan</button>
        </form>
    </div>
</div>
@endif

{{-- Filter --}}
<form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
    <input class="inp" style="flex:1;min-width:200px" name="q" value="{{ request('q') }}" placeholder="Cari posisi atau perusahaan...">
    <select class="inp" style="width:170px" name="jurusan_id" onchange="this.form.submit()">
        <option value="">Semua Jurusan</option>
        @foreach(\App\Models\Jurusan::all() as $j)
            <option value="{{ $j->id }}" {{ request('jurusan_id')==$j->id?'selected':'' }}>{{ $j->name }}</option>
        @endforeach
    </select>
    <select class="inp" style="width:130px" name="type" onchange="this.form.submit()">
        <option value="">Semua Tipe</option>
        @foreach(['Magang','Full-time','Part-time','Freelance'] as $t)
            <option value="{{ $t }}" {{ request('type')===$t?'selected':'' }}>{{ $t }}</option>
        @endforeach
    </select>
    @if($isStudent)
        {{-- Pertahankan tab aktif saat filter/cari dijalankan --}}
        <input type="hidden" name="tab" value="{{ $tab }}">
    @endif
    <button type="submit" class="btn-primary" style="padding:9px 16px;font-size:12px"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
</form>

{{-- Tab pencocokan (khusus siswa/alumni) --}}
@if($isStudent && $tabCounts)
@php
    $tabs = [
        'sesuai'  => ['Sesuai Profilmu', 'fa-solid fa-circle-check', '#047857', '#DCFCE7'],
        'lainnya' => ['Lainnya',         'fa-solid fa-layer-group',  '#B45309', '#FEF3C7'],
    ];
    // Tab "Lowongan Saya" hanya untuk alumni (yang bisa membagikan lowongan)
    if ($isAlumni && isset($tabCounts['milik'])) {
        $tabs['milik'] = ['Lowongan Saya', 'fa-solid fa-user-pen', '#7C3AED', '#F5F3FF'];
    }
    $tabs['semua'] = ['Semua', 'fa-solid fa-list', '#1D4ED8', '#EFF6FF'];
@endphp
{{-- Garis bawah memakai box-shadow (bukan border) agar tidak ada luapan 1px
     yang memunculkan scrollbar vertikal; scrollbar horizontal disembunyikan,
     tab tetap bisa digeser di layar kecil. --}}
<style>
    .job-tabs { scrollbar-width: none; -ms-overflow-style: none; }
    .job-tabs::-webkit-scrollbar { display: none; }
</style>
<div class="job-tabs" style="display:flex;gap:6px;margin-bottom:10px;box-shadow:inset 0 -1px 0 #E2E8F0;overflow-x:auto;overflow-y:hidden">
    @foreach($tabs as $key => [$label, $icon, $color, $bg])
        @php $active = $tab === $key; @endphp
        <a href="{{ request()->fullUrlWithQuery(['tab' => $key, 'page' => null]) }}"
           style="display:flex;align-items:center;gap:6px;padding:10px 14px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;
                  border-bottom:2px solid {{ $active ? $color : 'transparent' }};
                  color:{{ $active ? $color : '#64748B' }}">
            <i class="{{ $icon }}" style="font-size:11px"></i>
            {{ $label }}
            <span style="background:{{ $active ? $bg : '#F1F5F9' }};color:{{ $active ? $color : '#64748B' }};border-radius:999px;padding:1px 8px;font-size:10px;font-weight:800">
                {{ $tabCounts[$key] }}
            </span>
        </a>
    @endforeach
</div>

{{-- Keterangan singkat dasar pencocokan --}}
<div style="font-size:11px;color:#94A3B8;margin-bottom:14px">
    <i class="fa-solid fa-circle-info" style="font-size:10px"></i>
    @if($tab === 'sesuai')
        Lowongan yang sesuai dengan jurusan dan pengalaman kerja di profilmu.
    @elseif($tab === 'lainnya')
        Lowongan yang jurusan atau syarat pengalamannya belum sesuai dengan profilmu. Kamu tetap bisa mengajukan minat.
    @elseif($tab === 'milik')
        Lowongan yang kamu bagikan. Edit, hapus, atau lihat daftar peminatnya di sini.
    @else
        Seluruh lowongan yang tersedia.
    @endif
</div>
@endif

@forelse($jobs as $job)
@php
    $isOwner        = $isAlumni && $job->posted_by === $user->id;
    $isTeacherOwner = $isTeacher && $job->posted_by === $user->id;
    // Admin bisa kelola semua, guru hanya miliknya, alumni hanya miliknya
    $editUrl   = $isAdmin ? '/admin/jobs/'.$job->id.'/edit'
               : ($isTeacherOwner ? '/teacher/jobs/'.$job->id.'/edit'
               : ($isOwner        ? '/alumni/jobs/'.$job->id.'/edit' : null));
    $deleteUrl = $isAdmin ? '/admin/jobs/'.$job->id
               : ($isTeacherOwner ? '/teacher/jobs/'.$job->id
               : ($isOwner        ? '/alumni/jobs/'.$job->id : null));
@endphp
<div class="card" style="margin-bottom:12px;transition:border-color .2s"
     onmouseover="this.style.borderColor='#93C5FD'" onmouseout="this.style.borderColor='#E2E8F0'">
    <div style="display:flex;gap:14px;align-items:flex-start">
        <div style="width:48px;height:48px;border-radius:12px;background:#F1F5F9;border:1px solid #E2E8F0;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:16px;color:#0F2744;flex-shrink:0;overflow:hidden">
            @if($job->image)<img src="{{ Storage::url($job->image) }}" style="width:100%;height:100%;object-fit:cover">
            @else {{ strtoupper(substr($job->company,0,2)) }} @endif
        </div>
        <div style="flex:1;min-width:0">
            <div style="font-size:15px;font-weight:800;color:#0F172A;margin-bottom:2px">{{ $job->title }}</div>
            <div style="font-size:12px;color:#334155;font-weight:600">{{ $job->company }}</div>
            <div style="font-size:11px;color:#94A3B8;margin-top:2px;display:flex;gap:12px;flex-wrap:wrap">
                @if($job->location)<span><i class="fa-solid fa-location-dot" style="font-size:10px"></i> {{ $job->location }}</span>@endif
                @if($job->poster)<span><i class="fa-solid fa-user" style="font-size:10px"></i> Dibagikan oleh {{ $job->poster->name }}</span>@endif
                <span><i class="fa-regular fa-clock" style="font-size:10px"></i> {{ $job->created_at->diffForHumans() }}</span>
            </div>
            <div style="margin-top:8px;display:flex;gap:6px;flex-wrap:wrap">
                @if($job->jurusan)<span class="bdg bdg-dkv"><i class="fa-solid fa-graduation-cap" style="font-size:9px"></i> {{ $job->jurusan->name }}</span>@endif
                @if($job->type)<span class="bdg bdg-g">{{ $job->type }}</span>@endif
                <span class="bdg" style="background:#EFF6FF;color:#1D4ED8"><i class="fa-solid fa-briefcase" style="font-size:9px"></i> {{ $job->experienceLabel() }}</span>
                @if($job->salary)<span class="bdg" style="background:#ECFDF5;color:#065F46">Rp {{ $job->salary }}</span>@endif
                @if($job->source==='alumni')<span class="bdg" style="background:#F5F3FF;color:#7C3AED"><i class="fa-solid fa-user-graduate" style="font-size:9px"></i> Alumni Share</span>@endif
                @if($job->minat_count > 0)<span class="bdg" style="background:#FEF3C7;color:#92400E"><i class="fa-solid fa-heart" style="font-size:9px"></i> {{ $job->minat_count }} berminat</span>@endif
                @if($isStudent && !$isOwner)
                    @php $m = $job->evaluateMatch($user); @endphp
                    @if($m['cocok'])
                        <span class="bdg" style="background:#DCFCE7;color:#047857"><i class="fa-solid fa-circle-check" style="font-size:9px"></i> Cocok dengan profilmu</span>
                    @else
                        <span class="bdg" style="background:#FEF2F2;color:#B91C1C"><i class="fa-solid fa-circle-exclamation" style="font-size:9px"></i> Kurang sesuai</span>
                    @endif
                @endif
            </div>
            <div style="font-size:12px;color:#64748B;margin-top:8px;line-height:1.6;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical">
                {{ $job->description }}
            </div>
        </div>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:12px;padding-top:12px;border-top:1px solid #F1F5F9;flex-wrap:wrap;gap:8px">
        <div style="font-size:11px;color:#94A3B8">Dipost {{ $job->created_at->format('d M Y') }}</div>
        <div style="display:flex;gap:8px;align-items:center">
            <a href="/jobs/{{ $job->id }}" class="btn-outline" style="padding:7px 14px;font-size:12px">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Detail
            </a>
            @if($isStudent && !$isOwner)
                @php $sudahMinat = in_array($job->id, $userMinatIds); @endphp
                @if($sudahMinat)
                    <span style="background:#D1FAE5;border:1px solid #6EE7B7;border-radius:8px;padding:7px 14px;font-size:12px;font-weight:700;color:#065F46;display:flex;align-items:center;gap:5px">
                        <i class="fa-solid fa-circle-check" style="color:#10B981"></i> Sudah Diajukan
                    </span>
                @else
                    <a href="/jobs/{{ $job->id }}" class="btn-primary" style="padding:7px 14px;font-size:12px;display:flex;align-items:center;gap:5px">
                        <i class="fa-regular fa-paper-plane"></i> Ajukan Minat
                    </a>
                @endif
            @endif
            @if($editUrl)
                @php
                    $appCount   = $job->applications()->count();
                    $peminatUrl = $isAdmin ? '/admin/jobs/'.$job->id.'/applicants'
                                : ($isOwner ? '/alumni/jobs/'.$job->id.'/applicants'
                                : '/teacher/jobs/'.$job->id.'/applicants');
                @endphp
                <a href="{{ $peminatUrl }}" class="btn-sm" style="font-size:11px">
                    <i class="fa-solid fa-users"></i> {{ $appCount }} Minat
                </a>
                <a href="{{ $editUrl }}" class="btn-sm"><i class="fa-solid fa-pen"></i> Edit</a>
                <form method="POST" action="{{ $deleteUrl }}" id="delJobList" onsubmit="event.preventDefault();var _f=this;showConfirm({type:'danger',title:'Hapus Lowongan',message:'Lowongan ini beserta semua data peminat akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){_f.submit()}})">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i></button>
                </form>
            @endif
        </div>
    </div>
</div>
@empty
<div class="card" style="text-align:center;padding:48px">
    <i class="fa-solid fa-briefcase" style="font-size:40px;color:#CBD5E1;margin-bottom:14px;display:block"></i>
    @if($isStudent && $tab === 'sesuai')
        <div style="font-size:14px;font-weight:700;margin-bottom:6px">Belum ada lowongan yang sesuai profilmu</div>
        <div style="font-size:12px;color:#94A3B8;margin-bottom:14px">
            Lengkapi pengalaman kerja di profil kariermu agar pencocokan lebih akurat, atau lihat lowongan lainnya.
        </div>
        <div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap">
            <a href="/alumni/career" class="btn-outline" style="font-size:12px;padding:7px 14px">
                <i class="fa-solid fa-user-pen"></i> Lengkapi Karier
            </a>
            <a href="{{ request()->fullUrlWithQuery(['tab' => 'lainnya', 'page' => null]) }}" class="btn-primary" style="font-size:12px;padding:7px 14px">
                <i class="fa-solid fa-layer-group"></i> Lihat Lainnya
            </a>
        </div>
    @elseif($isAlumni && $tab === 'milik' && ! (request('q') || request('jurusan_id') || request('type')))
        <div style="font-size:14px;font-weight:700;margin-bottom:6px">Kamu belum membagikan lowongan</div>
        <div style="font-size:12px;color:#94A3B8;margin-bottom:14px">
            Punya info lowongan dari tempat kerjamu? Bagikan ke adik kelas dan sesama alumni.
        </div>
        <button type="button" class="btn-primary" style="font-size:12px;padding:7px 14px"
                onclick="document.getElementById('shareForm').style.display='block';window.scrollTo({top:0,behavior:'smooth'})">
            <i class="fa-solid fa-share-nodes"></i> Bagikan Lowongan
        </button>
    @elseif(request('q') || request('jurusan_id') || request('type'))
        <div style="font-size:14px;font-weight:700;margin-bottom:6px">Tidak ada lowongan yang cocok dengan filter</div>
        <div style="font-size:12px;color:#94A3B8">Coba ubah kata kunci atau filter pencarian.</div>
    @else
        <div style="font-size:14px;font-weight:700;margin-bottom:6px">Belum ada lowongan</div>
        <div style="font-size:12px;color:#94A3B8">Lowongan akan muncul di sini setelah ditambahkan.</div>
    @endif
</div>
@endforelse
{{ $jobs->links() }}
@endsection
