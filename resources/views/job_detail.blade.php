@extends('layouts.app')
@section('page-title','Detail Lowongan')
@section('content')
@php
    $user           = auth()->user();
    $isStudent      = $user->role === 'student';
    $isTeacher      = $user->role === 'teacher';
    $isAdmin        = $user->role === 'admin';
    $isAlumni       = $isStudent && $user->student_status === 'graduated';
    $isOwner        = $isAlumni && $job->posted_by === $user->id;
    $isTeacherOwner = $isTeacher && $job->posted_by === $user->id;
    $minat          = $minat ?? false;
    $minatCount     = $minatCount ?? 0;
    // Admin kelola semua, guru hanya miliknya, alumni hanya miliknya
    $canManage = $isAdmin || $isTeacherOwner || $isOwner;
    $editUrl   = $isAdmin         ? '/admin/jobs/'.$job->id.'/edit'
               : ($isTeacherOwner ? '/teacher/jobs/'.$job->id.'/edit'
               : ($isOwner        ? '/alumni/jobs/'.$job->id.'/edit' : null));
    $deleteUrl = $isAdmin         ? '/admin/jobs/'.$job->id
               : ($isTeacherOwner ? '/teacher/jobs/'.$job->id
               : ($isOwner        ? '/alumni/jobs/'.$job->id : null));
    // URL lihat peminat untuk owner (alumni, guru, admin)
    $peminatUrl = $isAdmin         ? '/admin/jobs/'.$job->id.'/applicants'
                : ($isTeacherOwner ? '/teacher/jobs/'.$job->id.'/applicants'
                : ($isOwner        ? '/alumni/jobs/'.$job->id.'/applicants' : null));
@endphp

<div style="max-width:720px">
    <div style="margin-bottom:16px">
        <a href="/jobs" style="font-size:12px;color:#2563EB;font-weight:700;text-decoration:none">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Lowongan
        </a>
    </div>

    <div class="card" style="margin-bottom:14px">
        {{-- Header --}}
        <div style="display:flex;gap:16px;align-items:flex-start;margin-bottom:18px">
            <div style="width:64px;height:64px;border-radius:14px;background:#F1F5F9;border:1px solid #E2E8F0;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:20px;color:#0F2744;flex-shrink:0;overflow:hidden">
                @if($job->image)
                    <img src="{{ Storage::url($job->image) }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    {{ strtoupper(substr($job->company,0,2)) }}
                @endif
            </div>
            <div style="flex:1">
                <div style="font-size:20px;font-weight:800;color:#0F172A;margin-bottom:4px">{{ $job->title }}</div>
                <div style="font-size:14px;font-weight:600;color:#334155">{{ $job->company }}</div>
                <div style="font-size:12px;color:#94A3B8;margin-top:4px;display:flex;gap:14px;flex-wrap:wrap">
                    @if($job->location)
                        <span><i class="fa-solid fa-location-dot"></i> {{ $job->location }}</span>
                    @endif
                    <span><i class="fa-regular fa-clock"></i> {{ $job->created_at->diffForHumans() }}</span>
                    @if($job->poster)
                        <span><i class="fa-solid fa-user"></i> Oleh {{ $job->poster->name }}</span>
                    @endif
                </div>
            </div>
            @if($job->salary)
                <div style="background:#ECFDF5;border:1px solid #6EE7B7;border-radius:10px;padding:8px 14px;text-align:right;flex-shrink:0">
                    <div style="font-size:10px;font-weight:700;color:#065F46;text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px">Estimasi Gaji</div>
                    <div style="font-size:14px;font-weight:800;color:#065F46">Rp {{ $job->salary }}</div>
                </div>
            @endif
        </div>

        {{-- Tags --}}
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;padding-bottom:18px;border-bottom:1px solid #F1F5F9">
            @if($job->jurusan)
                <span class="bdg bdg-dkv"><i class="fa-solid fa-graduation-cap" style="font-size:9px"></i> {{ $job->jurusan->name }}</span>
            @endif
            @if($job->type)
                <span class="bdg bdg-g">{{ $job->type }}</span>
            @endif
            @if($job->source === 'alumni')
                <span class="bdg" style="background:#F5F3FF;color:#7C3AED">
                    <i class="fa-solid fa-user-graduate" style="font-size:9px"></i> Dibagikan Alumni
                </span>
            @endif
        </div>

        {{-- Deskripsi --}}
        <div style="margin-bottom:22px">
            <div style="font-size:14px;font-weight:800;color:#0F172A;margin-bottom:12px;display:flex;align-items:center;gap:8px">
                <i class="fa-solid fa-file-lines" style="color:#2563EB"></i> Deskripsi Pekerjaan
            </div>
            <div style="font-size:13px;color:#334155;line-height:1.85;white-space:pre-line">{{ $job->description }}</div>
        </div>

        {{-- Cara Melamar --}}
        <div style="background:linear-gradient(135deg,#EFF6FF,#F0FDF4);border-radius:12px;padding:18px;margin-bottom:{{ $canManage ? '18px' : '0' }}">
            <div style="font-size:14px;font-weight:800;color:#0F172A;margin-bottom:14px;display:flex;align-items:center;gap:8px">
                <i class="fa-solid fa-paper-plane" style="color:#2563EB"></i> Cara Melamar
            </div>

            @if($job->contact)
            {{-- Kontak perusahaan --}}
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;padding:12px 14px;background:#fff;border-radius:10px;border:1px solid #E2E8F0">
                <div style="width:36px;height:36px;background:#EFF6FF;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fa-solid fa-envelope" style="color:#2563EB;font-size:14px"></i>
                </div>
                <div>
                    <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px">Kontak Perusahaan</div>
                    <div style="font-size:13px;font-weight:700;color:#0F172A">{{ $job->contact }}</div>
                </div>
            </div>
            @endif

            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 14px;background:#fff;border-radius:10px;border:1px solid #E2E8F0">
                <div style="width:36px;height:36px;background:#FFFBEB;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fa-solid fa-circle-info" style="color:#F59E0B;font-size:14px"></i>
                </div>
                <div style="font-size:12px;color:#334155;line-height:1.7;margin-top:2px">
                    @if($job->contact)
                        Hubungi perusahaan melalui kontak di atas untuk mengirimkan lamaranmu.
                        Siapkan <strong>CV terbaru</strong> dan <strong>portofolio</strong> jika diperlukan.
                    @else
                        Cek deskripsi pekerjaan di atas untuk informasi cara melamar.
                        Siapkan <strong>CV terbaru</strong> dan <strong>portofolio</strong> jika diperlukan.
                    @endif
                </div>
            </div>
        </div>

        {{-- Tombol Minat untuk siswa (bukan owner) --}}
        @if($isStudent && !$isOwner)
        <div style="padding-top:16px;border-top:1px solid #F1F5F9;margin-top:4px">
            @if($minat)
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:36px;height:36px;background:#ECFDF5;border-radius:9px;display:flex;align-items:center;justify-content:center">
                            <i class="fa-solid fa-heart" style="color:#10B981;font-size:16px"></i>
                        </div>
                        <div>
                            <div style="font-size:13px;font-weight:700;color:#065F46">Kamu sudah menyatakan minat</div>
                            <div style="font-size:11px;color:#94A3B8">Pembuat lowongan dapat melihat namamu di daftar peminat</div>
                        </div>
                    </div>
                    <form method="POST" action="/jobs/{{ $job->id }}/minat" id="batalMinatForm" onsubmit="event.preventDefault();var _f=this;showConfirm({type:'warning',title:'Batalkan Minat',message:'Nama kamu akan dihapus dari daftar peminat lowongan ini.',confirmText:'Ya, Batalkan',callback:function(){_f.submit()}})">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:#FEE2E2;border:none;border-radius:8px;padding:7px 14px;font-size:12px;font-weight:700;color:#991B1B;cursor:pointer;font-family:inherit">
                            <i class="fa-solid fa-heart-crack"></i> Batalkan Minat
                        </button>
                    </form>
                </div>
            @else
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#0F172A">Tertarik dengan lowongan ini?</div>
                        <div style="font-size:11px;color:#94A3B8">
                            @if($minatCount > 0)
                                {{ $minatCount }} orang lainnya juga berminat
                            @else
                                Jadilah yang pertama menyatakan minat
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="/jobs/{{ $job->id }}/minat">
                        @csrf
                        <button type="submit" class="btn-primary" style="padding:10px 22px;font-size:13px">
                            <i class="fa-regular fa-heart"></i> Saya Minat
                        </button>
                    </form>
                </div>
            @endif
        </div>
        @endif

        {{-- Manage buttons (guru/admin/owner) --}}
        @if($canManage && $editUrl)
        <div style="display:flex;gap:8px;padding-top:16px;border-top:1px solid #F1F5F9">
            <a href="{{ $editUrl }}" class="btn-outline" style="flex:1;justify-content:center;padding:10px">
                <i class="fa-solid fa-pen"></i> Edit Lowongan
            </a>
            <a href="{{ $peminatUrl }}" class="btn-sm" style="padding:10px 14px;font-size:12px">
                <i class="fa-solid fa-users"></i> Lihat Minat
            </a>
            <form method="POST" action="{{ $deleteUrl }}" id="delJob" onsubmit="event.preventDefault();showConfirm({type:'danger',title:'Hapus Lowongan',message:'Lowongan ini beserta semua data peminat akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){document.getElementById(\'delJob\').submit()}})">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger" style="padding:10px 14px;font-size:12px">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Lowongan terkait --}}
    @php
        $related = \App\Models\Job::where('id','!=',$job->id)
            ->when($job->jurusan_id, fn($q) => $q->where('jurusan_id',$job->jurusan_id))
            ->with('jurusan')->latest()->limit(3)->get();
    @endphp
    @if($related->count())
    <div>
        <div style="font-size:13px;font-weight:800;color:#0F172A;margin-bottom:12px">Lowongan Lainnya</div>
        @foreach($related as $r)
        <a href="/jobs/{{ $r->id }}" style="text-decoration:none;display:block">
            <div class="card" style="display:flex;gap:12px;align-items:center;margin-bottom:8px;transition:border-color .2s"
                 onmouseover="this.style.borderColor='#93C5FD'" onmouseout="this.style.borderColor='#E2E8F0'">
                <div style="width:38px;height:38px;border-radius:9px;background:#F1F5F9;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:#0F2744;flex-shrink:0">
                    {{ strtoupper(substr($r->company,0,2)) }}
                </div>
                <div style="flex:1">
                    <div style="font-size:13px;font-weight:700;color:#0F172A">{{ $r->title }}</div>
                    <div style="font-size:11px;color:#94A3B8">{{ $r->company }} · {{ $r->location }}</div>
                </div>
                @if($r->type)<span class="bdg bdg-g">{{ $r->type }}</span>@endif
            </div>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
