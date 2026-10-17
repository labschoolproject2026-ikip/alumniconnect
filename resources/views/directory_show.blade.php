@extends('layouts.app')
@section('page-title','Profil Anggota')
@section('content')
@php
    $statusConfig = [
        'active'        => ['bdg-b','Aktif','Siswa aktif di sekolah'],
        'graduated'     => ['bdg-g','Alumni','Telah lulus dari sekolah'],
        'not_graduated' => ['bdg-r','Tidak Lulus',''],
        'transferred'   => ['bdg-a','Pindah Sekolah','Siswa telah pindah ke sekolah lain'],
        'dropout'       => ['bdg-gr','Dropout',''],
    ];
    [$sc,$sl,$sdesc] = $statusConfig[$member->student_status ?? 'active'] ?? ['bdg-gr','—',''];
@endphp

<div style="max-width:720px">
    <div style="margin-bottom:16px">
        <a href="/directory?role={{ $member->role==='teacher'?'teacher':($member->student_status==='graduated'?'alumni':'student') }}"
           style="font-size:12px;color:#2563EB;font-weight:700;text-decoration:none">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Direktori
        </a>
    </div>

    {{-- Info banner untuk status khusus --}}
    @if(in_array($member->student_status, ['transferred','dropout','not_graduated']))
    <div style="background:#FEF3C7;border:1px solid #FCD34D;border-radius:10px;padding:10px 14px;font-size:12px;color:#92400E;margin-bottom:16px;display:flex;align-items:center;gap:8px;font-weight:600">
        <i class="fa-solid fa-triangle-exclamation"></i>
        @if($member->student_status==='transferred') Siswa ini telah pindah ke sekolah lain.
        @elseif($member->student_status==='dropout') Siswa ini tidak lagi terdaftar aktif.
        @else Siswa ini dinyatakan tidak lulus.
        @endif
    </div>
    @endif

    {{-- Profil utama --}}
    <div class="card" style="margin-bottom:14px">
        <div style="display:flex;gap:18px;align-items:flex-start">
            <div style="width:80px;height:80px;border-radius:18px;background:#0F2744;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:26px;color:#fff;flex-shrink:0;overflow:hidden">
                @if($member->profile && $member->profile->photo)
                    <img src="{{ Storage::url($member->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    @if($member->profile && $member->profile->photo)<img src="{{ Storage::url($member->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">@else{{ strtoupper(substr($member->name,0,2)) }}@endif
                @endif
            </div>
            <div style="flex:1">
                <div style="font-size:20px;font-weight:800;color:#0F172A;margin-bottom:5px">{{ $member->name }}</div>
                <div style="font-size:13px;color:#334155;margin-bottom:10px">
                    @if($member->role==='teacher')
                        <i class="fa-solid fa-chalkboard-user" style="color:#F59E0B;margin-right:4px"></i> Guru / Wali Kelas
                    @else
                        {{ $member->class->name ?? 'Alumni' }}
                        @if($member->class) · {{ $member->class->jurusan->name ?? '' }} · Angkatan {{ $member->class->angkatan->tahun ?? '' }} @endif
                    @endif
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    @if($member->role==='teacher')
                        <span class="bdg" style="background:#FEF3C7;color:#92400E">
                            <i class="fa-solid fa-chalkboard-user" style="font-size:9px"></i> Guru
                        </span>
                    @else
                        <span class="bdg {{ $sc }}">{{ $sl }}</span>
                        @foreach($member->alumniStatuses->where('is_active',true) as $as)
                            <span class="bdg bdg-a">{{ $as->status->name === "Lainnya" && $as->custom_status ? $as->custom_status : $as->status->name }}</span>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        @if($member->profile && $member->profile->bio)
        <div style="margin-top:16px;padding-top:14px;border-top:1px solid #F1F5F9;font-size:13px;color:#334155;line-height:1.7">
            {{ $member->profile->bio }}
        </div>
        @endif

        {{-- Kontak --}}
        <div style="margin-top:16px;padding-top:14px;border-top:1px solid #F1F5F9;display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px">
            {{-- No. HP: hanya guru & admin --}}
            @if($member->profile && $member->profile->phone && in_array(auth()->user()->role, ['teacher','admin']))
            <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;background:#F8FAFF;border-radius:10px">
                <i class="fa-solid fa-phone" style="color:#2563EB;font-size:13px;width:16px"></i>
                <div>
                    <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.05em">No. HP</div>
                    <div style="font-size:13px;font-weight:600;color:#0F172A">{{ $member->profile->phone }}</div>
                </div>
            </div>
            @endif

            {{-- Instagram: semua role bisa lihat --}}
            @if($member->profile && $member->profile->instagram)
            <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;background:#F8FAFF;border-radius:10px">
                <i class="fa-brands fa-instagram" style="color:#7C3AED;font-size:13px;width:16px"></i>
                <div>
                    <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.05em">Instagram</div>
                    <div style="font-size:12px;font-weight:600;color:#7C3AED;word-break:break-all">{{ $member->profile->instagram }}</div>
                </div>
            </div>
            @endif

            {{-- Email: hanya guru & admin --}}
            @if($member->email && in_array(auth()->user()->role, ['teacher','admin']))
            <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;background:#F8FAFF;border-radius:10px">
                <i class="fa-solid fa-envelope" style="color:#10B981;font-size:13px;width:16px"></i>
                <div>
                    <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.05em">Email</div>
                    <div style="font-size:12px;font-weight:600;color:#0F172A;word-break:break-all;line-height:1.4">{{ $member->email }}</div>
                </div>
            </div>
            @endif

            {{-- Alamat: hanya guru & admin --}}
            @if($member->profile && $member->profile->address && in_array(auth()->user()->role, ['teacher','admin']))
            <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;background:#F8FAFF;border-radius:10px">
                <i class="fa-solid fa-location-dot" style="color:#EF4444;font-size:13px;width:16px"></i>
                <div>
                    <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.05em">Alamat</div>
                    <div style="font-size:12px;color:#0F172A;line-height:1.4">{{ Str::limit($member->profile->address,50) }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>


    {{-- ═══ DATA ORANG TUA (hanya guru & admin) ═══ --}}
    @php $viewer = auth()->user(); @endphp
    @if(in_array($viewer->role, ['teacher','admin']) && $member->role === 'student')
    <div class="card" style="margin-bottom:14px;border:1.5px solid #FCD34D">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
            <div style="width:36px;height:36px;border-radius:9px;background:#FEF3C7;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fa-solid fa-people-roof" style="color:#D97706;font-size:15px"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:800;color:#92400E">Data Orang Tua</div>
            </div>
        </div>
        @if($member->profile && ($member->profile->parent_name || $member->profile->parent_phone))
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px">
            @if($member->profile->parent_name)
            <div style="display:flex;align-items:center;gap:10px;padding:12px 14px;background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px">
                <i class="fa-solid fa-user-tie" style="color:#D97706;font-size:15px;width:18px;text-align:center;flex-shrink:0"></i>
                <div>
                    <div style="font-size:10px;font-weight:700;color:#92400E;text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px">Nama Orang Tua</div>
                    <div style="font-size:13px;font-weight:700;color:#78350F">{{ $member->profile->parent_name }}</div>
                </div>
            </div>
            @endif
            @if($member->profile->parent_phone)
            <div style="display:flex;align-items:center;gap:10px;padding:12px 14px;background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px">
                <i class="fa-solid fa-phone" style="color:#D97706;font-size:15px;width:18px;text-align:center;flex-shrink:0"></i>
                <div>
                    <div style="font-size:10px;font-weight:700;color:#92400E;text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px">No. HP Orang Tua</div>
                    <div style="font-size:13px;font-weight:700;color:#78350F">{{ $member->profile->parent_phone }}</div>
                </div>
            </div>
            @endif
        </div>
        @else
        <div style="text-align:center;padding:20px;color:#94A3B8;font-size:12px">
            <i class="fa-solid fa-circle-info" style="display:block;font-size:24px;margin-bottom:8px;opacity:.4"></i>
            Siswa belum mengisi data orang tua
        </div>
        @endif
    </div>
    @endif

    {{-- Pengalaman (hanya alumni) --}}
    @if($member->experiences->count())
    <div class="card" style="margin-bottom:14px">
        <div style="font-size:14px;font-weight:800;margin-bottom:16px">
            <i class="fa-solid fa-briefcase" style="color:#2563EB;margin-right:8px"></i> Pengalaman
        </div>
        @foreach($member->experiences->sortByDesc('is_current') as $exp)
        <div style="display:flex;gap:12px;margin-bottom:16px;{{ !$loop->last?'padding-bottom:16px;border-bottom:1px solid #F8FAFC':'' }}">
            <div style="width:40px;height:40px;border-radius:10px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fa-solid fa-briefcase" style="color:#2563EB;font-size:14px"></i>
            </div>
            <div style="flex:1">
                <div style="font-size:13px;font-weight:700;color:#0F172A;margin-bottom:2px">{{ $exp->title }}</div>
                <div style="font-size:12px;color:#334155;font-weight:600">{{ $exp->company }}</div>
                <div style="font-size:11px;color:#94A3B8;margin-top:3px">
                    {{ $exp->start_date?->format('M Y') }} –
                    {{ $exp->is_current ? 'Sekarang' : $exp->end_date?->format('M Y') }}
                    @if($exp->is_current)<span class="bdg bdg-g" style="margin-left:6px;font-size:9px">Aktif</span>@endif
                </div>
                @if($exp->description)<div style="font-size:12px;color:#64748B;margin-top:6px;line-height:1.6">{{ $exp->description }}</div>@endif
                @if($exp->portfolio_url)
                    <a href="{{ $exp->portfolio_url }}" target="_blank"
                       style="font-size:11px;color:#2563EB;font-weight:600;margin-top:6px;display:inline-flex;align-items:center;gap:4px">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Portofolio
                    </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Pendidikan --}}
    @if($member->educations->count())
    <div class="card">
        <div style="font-size:14px;font-weight:800;margin-bottom:16px">
            <i class="fa-solid fa-graduation-cap" style="color:#10B981;margin-right:8px"></i> Pendidikan Lanjut
        </div>
        @foreach($member->educations as $edu)
        <div style="display:flex;gap:12px;margin-bottom:14px;{{ !$loop->last?'padding-bottom:14px;border-bottom:1px solid #F8FAFC':'' }}">
            <div style="width:40px;height:40px;border-radius:10px;background:#ECFDF5;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fa-solid fa-graduation-cap" style="color:#10B981;font-size:14px"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:700;color:#0F172A">{{ $edu->major ?? $edu->degree }}</div>
                <div style="font-size:12px;color:#334155;font-weight:600">{{ $edu->institution }}</div>
                <div style="font-size:11px;color:#94A3B8;margin-top:3px">
                    {{ $edu->degree }} · {{ $edu->start_year }} – {{ $edu->is_current ? 'Sekarang' : $edu->end_year }}
                    @if($edu->is_current)<span class="bdg bdg-b" style="margin-left:6px;font-size:9px">Berjalan</span>@endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
