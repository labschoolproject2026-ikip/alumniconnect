@extends('layouts.app')
@section('page-title','Direktori')
@section('content')

{{-- Tabs --}}
<div style="display:flex;gap:4px;margin-bottom:18px;background:#F1F5F9;padding:4px;border-radius:12px;width:fit-content;max-width:100%">
    @foreach(['student'=>'Siswa','alumni'=>'Alumni','teacher'=>'Guru'] as $key=>$label)
    <a href="/directory?role={{ $key }}"
       style="padding:8px 20px;border-radius:9px;font-size:13px;font-weight:700;text-decoration:none;transition:all .15s;white-space:nowrap;
              {{ $roleFilter===$key ? 'background:#fff;color:#0F172A;box-shadow:0 1px 4px rgba(0,0,0,.1)' : 'color:#64748B' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

{{-- Filter --}}
<form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
    <input type="hidden" name="role" value="{{ $roleFilter }}">
    <input class="inp" style="flex:1;min-width:160px" name="q" value="{{ request('q') }}"
           placeholder="Cari nama...">
    @if($roleFilter === 'student')
    <select class="inp" style="width:170px" name="jurusan_id" onchange="this.form.submit()">
        <option value="">Semua Jurusan</option>
        @foreach($jurusanList as $j)
            <option value="{{ $j->id }}" {{ request('jurusan_id')==$j->id?'selected':'' }}>{{ $j->name }}</option>
        @endforeach
    </select>
    <select class="inp" style="width:150px" name="status" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="active"        {{ request('status')==='active'       ?'selected':'' }}>Aktif</option>
        <option value="not_graduated" {{ request('status')==='not_graduated'?'selected':'' }}>Tidak Lulus</option>
        <option value="transferred"   {{ request('status')==='transferred'  ?'selected':'' }}>Transfer</option>
        <option value="dropout"       {{ request('status')==='dropout'      ?'selected':'' }}>Dropout</option>
    </select>
    @elseif($roleFilter === 'alumni')
    <select class="inp" style="width:180px" name="jurusan_id" onchange="this.form.submit()">
        <option value="">Semua Jurusan</option>
        @foreach($jurusanList as $j)
            <option value="{{ $j->id }}" {{ request('jurusan_id')==$j->id?'selected':'' }}>{{ $j->name }}</option>
        @endforeach
    </select>
    <select class="inp" style="width:150px" name="angkatan_id" onchange="this.form.submit()">
        <option value="">Semua Angkatan</option>
        @foreach($angkatanList as $ang)
            <option value="{{ $ang->id }}" {{ request('angkatan_id')==$ang->id?'selected':'' }}>
                Angkatan {{ $ang->tahun }}
            </option>
        @endforeach
    </select>
    @endif
    <button type="submit" class="btn-primary" style="padding:9px 16px;font-size:12px">
        <i class="fa-solid fa-magnifying-glass"></i> Cari
    </button>
</form>

{{-- Grid --}}
<div class="dir-grid">
    @forelse($users as $u)
    @php
        $statusConfig = [
            'active'        => ['bdg-b','Aktif',''],
            'graduated'     => ['bdg-g','Alumni',''],
            'not_graduated' => ['bdg-r','Tdk Lulus','opacity:.75'],
            'transferred'   => ['bdg-a','Transfer','opacity:.8'],
            'dropout'       => ['bdg-gr','Dropout','opacity:.7'],
        ];
        [$sc,$sl,$opacity] = $statusConfig[$u->student_status ?? 'active'] ?? ['bdg-gr','—',''];
    @endphp
    <a href="/directory/{{ $u->id }}" style="text-decoration:none">
        <div class="card dir-card" style="{{ $opacity }}">
            {{-- Avatar --}}
            <div class="dir-avatar">
                @if($u->profile && $u->profile->photo)
                    <img src="{{ Storage::url($u->profile->photo) }}"
                         style="width:100%;height:100%;object-fit:cover;border-radius:16px">
                @else
                    {{ strtoupper(substr($u->name,0,2)) }}
                @endif
                @if(in_array($u->student_status??'',['transferred','dropout']))
                    <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.5);
                                font-size:8px;color:#fff;padding:2px;text-align:center;border-radius:0 0 16px 16px">
                        {{ $u->student_status==='transferred'?'PINDAH':'DO' }}
                    </div>
                @endif
            </div>
            {{-- Nama --}}
            <div style="font-size:13px;font-weight:700;color:#0F172A;margin-bottom:3px;
                        overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $u->name }}</div>
            {{-- Sub info --}}
            <div style="font-size:10px;color:#94A3B8;margin-bottom:8px;
                        overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                @if($u->role==='teacher') Guru / Wali Kelas
                @elseif($u->class) {{ $u->class->jurusan->name ?? '' }} · {{ $u->class->angkatan->tahun ?? '' }}
                @else Alumni @endif
            </div>
            {{-- Badge --}}
            @if($u->role==='teacher')
                <span class="bdg" style="background:#FEF3C7;color:#92400E;font-size:10px">
                    <i class="fa-solid fa-chalkboard-user" style="font-size:9px"></i> Guru
                </span>
            @else
                <span class="bdg {{ $sc }}" style="font-size:10px">{{ $sl }}</span>
            @endif
            {{-- Instagram --}}
            @if($u->profile && $u->profile->instagram)
                <div style="font-size:10px;color:#7C3AED;margin-top:6px;
                            overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                    <i class="fa-brands fa-instagram" style="font-size:9px"></i> {{ $u->profile->instagram }}
                </div>
            @endif
        </div>
    </a>
    @empty
    <div style="grid-column:1/-1">
        <div class="card" style="text-align:center;padding:48px">
            <i class="fa-solid fa-address-book" style="font-size:40px;color:#CBD5E1;margin-bottom:14px;display:block"></i>
            <div style="font-size:14px;color:#94A3B8">Tidak ada hasil ditemukan.</div>
        </div>
    </div>
    @endforelse
</div>

{{-- Pagination custom --}}
<div style="margin-top:16px">{{ $users->links('vendor.pagination.custom') }}</div>

<style>
/* Grid direktori */
.dir-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
    gap: 14px;
}
/* Card direktori */
.dir-card {
    text-align: center;
    padding: 22px 14px;
    transition: all .2s;
    cursor: pointer;
}
.dir-card:hover {
    border-color: #93C5FD;
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(37,99,235,.1);
}
/* Avatar */
.dir-avatar {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    background: #0F2744;
    margin: 0 auto 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 20px;
    color: #fff;
    overflow: hidden;
    position: relative;
}

/* ── RESPONSIVE HP ── */
@media (max-width: 480px) {
    .dir-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px;
    }
    .dir-card {
        padding: 16px 10px !important;
    }
    .dir-avatar {
        width: 50px !important;
        height: 50px !important;
        font-size: 16px !important;
        border-radius: 12px !important;
        margin-bottom: 8px !important;
    }
    .dir-card > div:nth-child(2) {
        font-size: 12px !important;
    }
}
</style>
@endsection
