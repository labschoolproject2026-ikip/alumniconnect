<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>AlumniConnect – SMK Labschool Unesa 1</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #F1F5F9; color: #0F172A; font-size: 13px; line-height: 1.5; }
        a { text-decoration: none; }
        .app-wrap { display: flex; min-height: 100vh; }

        /* ── SIDEBAR (desktop default: selalu terlihat) ── */
        .sidebar { width: 224px; min-width: 224px; background: #0F2744; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; transition: transform .3s cubic-bezier(.4,0,.2,1); overflow: hidden; }
        .sidebar.hidden { transform: translateX(-224px); }

        .sb-logo { padding: 16px 14px; border-bottom: 1px solid rgba(255,255,255,.07); flex-shrink: 0; }
        .sb-logo-inner { display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,.07); border-radius: 10px; padding: 10px 12px; }
        .sb-logo-img { width: 38px; height: 38px; flex-shrink: 0; }
        .sb-logo-img img { width: 38px; height: 38px; object-fit: contain; border-radius: 50%; display: block; }
        .sb-logo-name { font-size: 12px; font-weight: 800; color: #fff; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 120px; }
        .sb-logo-sub  { font-size: 9px; color: rgba(255,255,255,.35); margin-top: 1px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 120px; }
        .sb-nav { flex: 1; min-height: 0; padding: 10px 8px; overflow-y: auto; scrollbar-width: none; }
        .sb-nav::-webkit-scrollbar { display: none; }
        .sb-section { font-size: 9px; font-weight: 700; color: rgba(255,255,255,.2); letter-spacing: .14em; text-transform: uppercase; padding: 14px 10px 5px; }
        .sb-item { display: flex; align-items: center; gap: 10px; padding: 9px 10px; border-radius: 9px; font-size: 12px; font-weight: 600; color: rgba(255,255,255,.5); cursor: pointer; transition: all .2s; position: relative; margin-bottom: 1px; text-decoration: none; }
        .sb-item:hover { background: rgba(255,255,255,.07); color: rgba(255,255,255,.85); }
        .sb-item.active { background: rgba(255,255,255,.12); color: #fff; }
        .sb-item.active::before { content: ''; position: absolute; left: 0; top: 7px; bottom: 7px; width: 3px; background: #F59E0B; border-radius: 0 3px 3px 0; }
        .sb-icon { width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 13px; }
        .sb-label { flex: 1; }
        .sb-badge { background: #F59E0B; color: #fff; font-size: 9px; font-weight: 800; border-radius: 7px; padding: 1px 6px; min-width: 18px; text-align: center; }
        .sb-user { padding: 8px; border-top: 1px solid rgba(255,255,255,.07); flex-shrink: 0; }
        .sb-user-inner { display: flex; align-items: center; gap: 9px; background: rgba(255,255,255,.06); border-radius: 10px; padding: 9px 10px; }
        .sb-ava { width: 32px; height: 32px; border-radius: 50%; background: #2563EB; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 11px; color: #fff; flex-shrink: 0; overflow: hidden; border: 2px solid rgba(255,255,255,.15); }
        .sb-ava img { width: 100%; height: 100%; object-fit: cover; }
        .sb-uname { font-size: 11px; font-weight: 700; color: #fff; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 80px; }
        .sb-urole { font-size: 9px; color: rgba(255,255,255,.35); margin-top: 1px; }
        .sb-logout-btn { background: rgba(239,68,68,.15); border: 1px solid rgba(239,68,68,.25); border-radius: 8px; padding: 7px 12px; cursor: pointer; color: #FCA5A5; font-size: 11px; font-weight: 700; font-family: inherit; transition: all .2s; white-space: nowrap; width: 100%; }
        .sb-logout-btn:hover { background: rgba(239,68,68,.35); color: #fff; }

        /* ── MAIN AREA (desktop: margin-left = sidebar width) ── */
        .main-wrap { flex: 1; display: flex; flex-direction: column; margin-left: 224px; min-height: 100vh; transition: margin-left .3s cubic-bezier(.4,0,.2,1); }
        .main-wrap.expanded { margin-left: 0; }

        /* ── TOPBAR ── */
        .topbar { background: #fff; border-bottom: 1px solid #E2E8F0; height: 54px; display: flex; align-items: center; padding: 0 22px; gap: 12px; flex-shrink: 0; position: sticky; top: 0; z-index: 50; }
        .topbar-toggle { background: none; border: none; cursor: pointer; padding: 7px; border-radius: 8px; color: #64748B; font-size: 16px; transition: all .2s; }
        .topbar-toggle:hover { background: #F1F5F9; color: #0F172A; }
        .topbar-title { font-size: 15px; font-weight: 800; color: #0F172A; flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .topbar-notif { width: 36px; height: 36px; border-radius: 9px; border: 1.5px solid #E2E8F0; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 14px; position: relative; text-decoration: none; transition: border-color .2s; flex-shrink: 0; }
        .notif-dot { position: absolute; top: 6px; right: 7px; width: 7px; height: 7px; background: #DC2626; border-radius: 50%; border: 2px solid #fff; }
        .topbar-ava { width: 34px; height: 34px; border-radius: 50%; background: #0F2744; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #fff; cursor: pointer; overflow: hidden; text-decoration: none; border: 2px solid #E2E8F0; flex-shrink: 0; }
        .topbar-ava img { width: 100%; height: 100%; object-fit: cover; }
        /* Logout di topbar - hanya mobile */
        .topbar-logout { display: none; }
        @media (max-width: 767px) {
            .topbar-logout {
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                border-radius: 9px;
                border: 1.5px solid rgba(239,68,68,.4);
                background: rgba(239,68,68,.08);
                color: #EF4444;
                font-size: 15px;
                cursor: pointer;
                flex-shrink: 0;
                text-decoration: none;
            }
            .topbar-logout:active { background: rgba(239,68,68,.2); }
        }

        /* ── CONTENT ── */
        .content-area { flex: 1; padding: 22px; overflow-x: hidden; }

        /* ── ALERTS ── */
        .alert-success { background: #D1FAE5; border: 1px solid #6EE7B7; border-radius: 10px; padding: 10px 14px; font-size: 12px; font-weight: 600; color: #065F46; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .alert-error   { background: #FEE2E2; border: 1px solid #FCA5A5; border-radius: 10px; padding: 10px 14px; font-size: 12px; font-weight: 600; color: #991B1B; margin-bottom: 16px; }

        /* ── COMPONENTS ── */
        .card { background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; padding: 18px; }
        .bdg { display: inline-flex; align-items: center; font-size: 10px; font-weight: 700; border-radius: 5px; padding: 2px 8px; white-space: nowrap; }
        .bdg-g   { background: #D1FAE5; color: #065F46; }
        .bdg-a   { background: #FEF3C7; color: #92400E; }
        .bdg-r   { background: #FEE2E2; color: #991B1B; }
        .bdg-b   { background: #EFF6FF; color: #1D4ED8; }
        .bdg-gr  { background: #F1F5F9; color: #475569; }
        .bdg-dkv { background: #F5F3FF; color: #7C3AED; }
        .btn-primary { background: #0F2744; color: #fff; border: none; border-radius: 10px; padding: 10px 20px; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .2s; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-family: inherit; }
        .btn-primary:hover { background: #1A3A60; }
        .btn-blue { background: #2563EB; color: #fff; border: none; border-radius: 10px; padding: 10px 20px; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .2s; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-family: inherit; }
        .btn-outline { background: #fff; color: #0F2744; border: 1.5px solid #CBD5E1; border-radius: 10px; padding: 9px 18px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all .2s; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-family: inherit; }
        .btn-sm { background: #F1F5F9; border: 1px solid #E2E8F0; border-radius: 7px; padding: 5px 12px; font-size: 11px; font-weight: 700; color: #334155; cursor: pointer; font-family: inherit; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
        .btn-danger { background: #FEE2E2; border: none; border-radius: 7px; padding: 5px 12px; font-size: 11px; font-weight: 700; color: #991B1B; cursor: pointer; font-family: inherit; }
        .inp { width: 100%; padding: 10px 13px; border: 1.5px solid #E2E8F0; border-radius: 10px; font-size: 13px; color: #0F172A; background: #fff; outline: none; transition: border .2s, box-shadow .2s; font-family: inherit; }
        .inp:focus { border-color: #2563EB; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
        select.inp { appearance: auto; }
        .lbl { display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 5px; letter-spacing: .03em; text-transform: uppercase; }
        .fr { margin-bottom: 13px; }
        .info-bar { background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 10px; padding: 10px 14px; font-size: 12px; color: #1E40AF; margin-bottom: 16px; display: flex; gap: 8px; align-items: flex-start; font-weight: 600; flex-wrap: wrap; }
        .sec-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .sec-title { font-size: 13px; font-weight: 800; color: #0F172A; }
        .sec-link { font-size: 11px; color: #2563EB; font-weight: 700; text-decoration: none; }
        .tbl-wrap { background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table.tbl { width: 100%; border-collapse: collapse; font-size: 12px; }
        table.tbl th { text-align: left; font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: .05em; padding: 9px 14px; border-bottom: 1px solid #E2E8F0; background: #FAFBFC; }
        table.tbl td { padding: 9px 14px; border-bottom: 1px solid #F8FAFC; color: #334155; vertical-align: middle; }
        table.tbl tr:last-child td { border: none; }
        table.tbl tr:hover td { background: #FAFBFF; }
        .job-logo { width: 40px; height: 40px; border-radius: 9px; background: #F1F5F9; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; color: #0F2744; flex-shrink: 0; }

        /* ── OVERLAY MOBILE ── */
        #sb-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 99; }

        /* ── MOBILE RESPONSIVE (≤ 767px) ── */
        @media (max-width: 767px) {
            /* Sidebar */
            .sidebar { transform: translateX(-224px) !important; box-shadow: none; }
            .sidebar.mob-open { transform: translateX(0) !important; box-shadow: 6px 0 24px rgba(0,0,0,.3); }

            /* Main - full width */
            .main-wrap { margin-left: 0 !important; width: 100% !important; }
            .main-wrap.expanded { margin-left: 0 !important; }

            /* Topbar */
            .topbar { padding: 0 14px !important; gap: 8px; height: 50px; }
            .topbar-title { font-size: 13px !important; }

            /* Content */
            .content-area { padding: 12px !important; overflow-x: hidden; }

            /* Card */
            .card { padding: 12px !important; border-radius: 12px !important; }

            /* Input: prevent iOS zoom */
            .inp { font-size: 16px !important; }

            /* Tombol */
            .btn-primary, .btn-outline { font-size: 12px !important; padding: 9px 12px !important; }

            /* Tabel - scroll horizontal */
            .tbl-wrap { overflow-x: auto !important; -webkit-overflow-scrolling: touch; }
            table.tbl { min-width: 540px !important; font-size: 11px !important; }
            table.tbl th, table.tbl td { padding: 7px 8px !important; }

            /* Filter form - semua full width di mobile */
            form select.inp, form input.inp { width: 100% !important; min-width: 0 !important; }

            /* Info bar wrap di mobile */
            .info-bar { flex-direction: column !important; }

            /* ── SIDEBAR MOBILE ── */
            .sb-nav { overflow-y: auto !important; -webkit-overflow-scrolling: touch !important; }
            .sb-uname { max-width: 70px !important; }
            .logout-text { display: none !important; }

            /* Verification card - tombol turun ke baris baru */
            .card[style*="flex-wrap:wrap"] { align-items: flex-start !important; }
            .card[style*="flex-wrap:wrap"] > [style*="flex-shrink:0;margin-left:auto"] {
                margin-left: 0 !important;
                width: 100%;
                justify-content: flex-end;
            }

            /* Sec-head wrap */
            .sec-head { flex-wrap: wrap !important; gap: 8px !important; }

            /* Buttons full width di mobile untuk form */
            .content-area > form > .card .btn-primary { width: 100% !important; justify-content: center; }

            /* Overlay */
            #sb-overlay.active { display: block; }



            /* ===== STAT CARDS - 4 kolom jadi 2 kolom ===== */
            [style*="grid-template-columns:repeat(4,1fr)"] {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 10px !important;
            }
            [style*="grid-template-columns:repeat(5,1fr)"] {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 10px !important;
            }

            /* ===== GRID OVERRIDE - paksa semua grid jadi 1 atau 2 kolom ===== */

            /* Grid 4-5 kolom -> 2 kolom */
            [style*="grid-template-columns:repeat(4,1fr)"],
            [style*="grid-template-columns:repeat(5,1fr)"],
            [style*="grid-template-columns: repeat(4, 1fr)"],
            [style*="grid-template-columns: repeat(5, 1fr)"] {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            /* Grid 3 kolom -> 1 kolom */
            [style*="grid-template-columns:1fr 1fr 1fr"],
            [style*="grid-template-columns: 1fr 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }

            /* Grid 2 kolom -> 1 kolom */
            [style*="grid-template-columns:1fr 1fr"],
            [style*="grid-template-columns: 1fr 1fr"],
            [style*="grid-template-columns:300px 1fr"],
            [style*="grid-template-columns: 300px 1fr"],
            [style*="grid-template-columns:320px 1fr"],
            [style*="grid-template-columns:280px 1fr"] {
                grid-template-columns: 1fr !important;
            }
            /* Grid minmax kecil -> 1 kolom */
            [style*="minmax(200px,1fr)"],
            [style*="minmax(240px,1fr)"] {
                grid-template-columns: 1fr !important;
            }

            /* Grid repeat(2) dan repeat(3) -> 1 kolom */
            [style*="grid-template-columns:repeat(2,1fr)"],
            [style*="grid-template-columns:repeat(3,1fr)"],
            [style*="grid-template-columns: repeat(2, 1fr)"],
            [style*="grid-template-columns: repeat(3, 1fr)"] {
                grid-template-columns: 1fr !important;
            }

            /* Grid auto-fit/auto-fill -> 1 kolom */
            [style*="grid-template-columns:repeat(auto-fit"],
            [style*="grid-template-columns:repeat(auto-fill"] {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            /* Fixed width elements -> full width */
            [style*="max-width:700px"],
            [style*="max-width:720px"],
            [style*="max-width:620px"],
            [style*="max-width:640px"],
            [style*="max-width:760px"] {
                max-width: 100% !important;
            }

            /* Select/input width fixed -> full width di mobile */
            select.inp[style*="width:"] {
                width: 100% !important;
            }

            /* Width fixed -> full width */
            [style*="width:240px"],
            [style*="width:300px"],
            [style*="width:170px"],
            [style*="width:180px"],
            [style*="width:130px"],
            [style*="width:150px"],
            [style*="width:160px"] {
                width: 100% !important;
            }

            /* Form filter - semua flex container wrap */
            form[method="GET"] {
                flex-wrap: wrap !important;
            }
            form[method="GET"] .inp,
            form[method="GET"] select {
                width: 100% !important;
                flex: 1 1 100% !important;
            }

            /* Flex wrap semua flex container */
            .card > [style*="display:flex"],
            [style*="display:flex;gap:8px"],
            [style*="display:flex;gap:10px"],
            [style*="display:flex;gap:12px"],
            [style*="display:flex;gap:14px"] {
                flex-wrap: wrap !important;
            }
        }
    </style>
</head>
<body>

@php
    $user        = auth()->user();
    $isStudent   = $user->role === 'student';
    $isTeacher   = $user->role === 'teacher';
    $isAdmin     = $user->role === 'admin';
    $isGraduated = $isStudent && $user->student_status === 'graduated';
    $unreadNotif = $user->notifications()->where('is_read', false)->count();
    $cur         = request()->route()?->getName() ?? '';
    $photoUrl    = ($user->profile && $user->profile->photo) ? Storage::url($user->profile->photo) : null;
@endphp

{{-- Overlay mobile --}}
<div id="sb-overlay" onclick="closeMobileSidebar()"></div>

<div class="app-wrap">
    {{-- ═══ SIDEBAR ═══ --}}
    <nav class="sidebar" id="sidebar">
        <div class="sb-logo">
            <div class="sb-logo-inner">
                <div class="sb-logo-img">
                    <img src="/images/logo-smk-lg.png" alt="Logo">
                </div>
                <div>
                    <div class="sb-logo-name">AlumniConnect</div>
                    <div class="sb-logo-sub">SMK Labschool Unesa 1</div>
                </div>
            </div>
        </div>

        <div class="sb-nav">
            @if($isStudent)
                <a href="/dashboard" class="sb-item {{ $cur==='dashboard'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-house"></i></span><span class="sb-label">Dashboard</span>
                </a>
                <a href="/announcements" class="sb-item {{ str_starts_with($cur,'announcements')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-bullhorn"></i></span><span class="sb-label">Berita</span>
                </a>
                @if($isGraduated)
                <a href="/questionnaire" class="sb-item {{ $cur==='questionnaire'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-clipboard-list"></i></span><span class="sb-label">Kuisioner</span>
                </a>
                @endif
                <a href="/jobs" class="sb-item {{ str_starts_with($cur,'jobs')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-briefcase"></i></span><span class="sb-label">Info Lowongan</span>
                </a>
                <a href="/forum" class="sb-item {{ str_starts_with($cur,'forum')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-comments"></i></span><span class="sb-label">Forum</span>
                </a>
                <a href="/directory" class="sb-item {{ $cur==='directory'||$cur==='directory.show'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-address-book"></i></span><span class="sb-label">Direktori</span>
                </a>
                @if($isGraduated)
                    <div class="sb-section">Alumni</div>
                    <a href="/alumni/status" class="sb-item {{ $cur==='alumni.status'?'active':'' }}" onclick="closeMobileSidebar()">
                        <span class="sb-icon"><i class="fa-solid fa-medal"></i></span><span class="sb-label">Status Alumni</span>
                    </a>
                    <a href="/alumni/career" class="sb-item {{ $cur==='alumni.career'?'active':'' }}" onclick="closeMobileSidebar()">
                        <span class="sb-icon"><i class="fa-solid fa-chart-line"></i></span><span class="sb-label">Career Profile</span>
                    </a>
                @endif
                <a href="/profile" class="sb-item {{ $cur==='profile'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-circle-user"></i></span><span class="sb-label">Profile</span>
                </a>
            @endif

            @if($isTeacher)
                <a href="/dashboard" class="sb-item {{ $cur==='dashboard'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-house"></i></span><span class="sb-label">Dashboard</span>
                </a>
                <a href="/teacher/announcements" class="sb-item {{ str_starts_with($cur,'teacher.announcements')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-bullhorn"></i></span><span class="sb-label">Berita</span>
                </a>
                <a href="/teacher/questionnaires" class="sb-item {{ str_starts_with($cur,'teacher.questionnaires')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-clipboard-list"></i></span><span class="sb-label">Kuisioner</span>
                </a>
                <a href="/teacher/graduation" class="sb-item {{ $cur==='teacher.graduation'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-graduation-cap"></i></span><span class="sb-label">Kelulusan</span>
                </a>                <a href="/jobs" class="sb-item {{ str_starts_with($cur,'jobs')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-briefcase"></i></span><span class="sb-label">Info Lowongan</span>
                </a>
                <a href="/forum" class="sb-item {{ str_starts_with($cur,'forum')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-comments"></i></span><span class="sb-label">Forum</span>
                </a>
                <a href="/directory" class="sb-item {{ $cur==='directory'||$cur==='directory.show'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-address-book"></i></span><span class="sb-label">Direktori</span>
                </a>
                <a href="/profile" class="sb-item {{ $cur==='profile'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-circle-user"></i></span><span class="sb-label">Profile</span>
                </a>
            @endif

            @if($isAdmin)
                <a href="/admin/dashboard" class="sb-item {{ $cur==='admin.dashboard'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-gauge-high"></i></span><span class="sb-label">Dashboard</span>
                </a>
                <div class="sb-section">Data Master</div>
                <a href="/admin/users" class="sb-item {{ str_starts_with($cur,'admin.users')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-users"></i></span><span class="sb-label">Manajemen User</span>
                </a>
                <a href="/admin/jurusan" class="sb-item {{ str_starts_with($cur,'admin.jurusan')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-school"></i></span><span class="sb-label">Jurusan</span>
                </a>
                <a href="/admin/angkatan" class="sb-item {{ str_starts_with($cur,'admin.angkatan')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-calendar-days"></i></span><span class="sb-label">Angkatan</span>
                </a>
                <a href="/admin/classes" class="sb-item {{ str_starts_with($cur,'admin.classes')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-chalkboard"></i></span><span class="sb-label">Kelas</span>
                </a>
                <div class="sb-section">Akademik</div>
                <a href="/admin/graduation" class="sb-item {{ $cur==='admin.graduation'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-graduation-cap"></i></span><span class="sb-label">Kelulusan</span>
                </a>
                <a href="/admin/announcements" class="sb-item {{ str_starts_with($cur,'admin.announcements')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-bullhorn"></i></span><span class="sb-label">Berita</span>
                </a>
                   <a href="/admin/broadcast" class="sb-item {{ str_starts_with($cur,'admin.broadcast')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-tower-broadcast"></i></span><span class="sb-label">Broadcast Email</span>
                </a> 
                <a href="/admin/jobs" class="sb-item {{ str_starts_with($cur,'admin.jobs')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-briefcase"></i></span><span class="sb-label">Info Lowongan</span>
                </a>
                <a href="/forum" class="sb-item {{ str_starts_with($cur,'forum')?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-comments"></i></span><span class="sb-label">Forum</span>
                </a>
                <a href="/directory" class="sb-item {{ $cur==='directory'||$cur==='directory.show'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-address-book"></i></span><span class="sb-label">Direktori</span>
                </a>
                <div class="sb-section">Ekspor</div>
                <a href="/admin/export" class="sb-item {{ $cur==='admin.export'?'active':'' }}" onclick="closeMobileSidebar()">
                    <span class="sb-icon"><i class="fa-solid fa-file-excel"></i></span><span class="sb-label">Ekspor Data</span>
                </a>
            @endif
        </div>

        <div class="sb-user">
            <div class="sb-user-inner">
                <div class="sb-ava">
                    @if($photoUrl)<img src="{{ $photoUrl }}?t={{ time() }}" alt="">
                    @else {{ strtoupper(substr($user->name,0,2)) }} @endif
                </div>
                <div style="flex:1;min-width:0">
                    <div class="sb-uname">{{ $user->name }}</div>
                    <div class="sb-urole">
                        @if($isAdmin) Administrator
                        @elseif($isTeacher) Guru
                        @elseif($isGraduated) Alumni
                        @else Siswa @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" id="logoutForm" style="flex-shrink:0">
                    @csrf
                    <button type="submit" class="sb-logout-btn"
                        onclick="event.preventDefault();confirmLogout('logoutForm')"
                        title="Keluar"
                        style="background:rgba(239,68,68,.18);border:1px solid rgba(239,68,68,.25);border-radius:7px;padding:6px 8px;cursor:pointer;color:#FCA5A5;font-size:11px;font-weight:700;font-family:inherit;display:flex;align-items:center;gap:5px;white-space:nowrap">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="logout-text">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- ═══ MAIN ═══ --}}
    <div class="main-wrap" id="mainWrap">
        <header class="topbar">
            <button class="topbar-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="topbar-title">@yield('page-title','Dashboard')</div>
            <a href="/notifications" class="topbar-notif">
                <i class="fa-regular fa-bell" style="color:#64748B"></i>
                <span class="notif-dot" id="notifDot" style="{{ $unreadNotif>0 ? '' : 'display:none' }}"></span>
            </a>
            <form method="POST" action="{{ route('logout') }}" id="logoutFormTopbar" class="topbar-logout" style="border:none;padding:0;margin:0;">
                @csrf
                <button type="submit"
                    onclick="event.preventDefault();confirmLogout('logoutFormTopbar')"
                    style="background:none;border:none;cursor:pointer;width:36px;height:36px;display:flex;align-items:center;justify-content:center;color:#EF4444;font-size:15px;border-radius:9px;border:1.5px solid rgba(239,68,68,.4);background:rgba(239,68,68,.08);"
                    title="Keluar">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
            <a href="/profile" class="topbar-ava">
                @if($photoUrl)<img src="{{ $photoUrl }}?t={{ time() }}" alt="">
                @else {{ strtoupper(substr($user->name,0,2)) }} @endif
            </a>
        </header>
        <main class="content-area">
            @if(session('success'))<div data-flash="success" data-msg="{{ session('success') }}" style="display:none"></div>@endif
            @if(session('error'))<div data-flash="error" data-msg="{{ session('error') }}" style="display:none"></div>@endif
            @if(!session('error') && $errors->any())<div data-flash="error" data-msg="{{ $errors->first() }}" style="display:none"></div>@endif
            @yield('content')
        </main>
    </div>
</div>

<script>
function isMobile() { return window.innerWidth <= 767; }

function toggleSidebar() {
    if (isMobile()) {
        // Mobile: slide in dengan overlay
        var sb = document.getElementById('sidebar');
        var ov = document.getElementById('sb-overlay');
        var isOpen = sb.classList.contains('mob-open');
        if (isOpen) {
            sb.classList.remove('mob-open');
            ov.classList.remove('active');
            document.body.style.overflow = '';
        } else {
            sb.classList.add('mob-open');
            ov.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    } else {
        // Desktop: toggle hide sidebar
        var sb = document.getElementById('sidebar');
        var mw = document.getElementById('mainWrap');
        sb.classList.toggle('hidden');
        mw.classList.toggle('expanded');
    }
}

function closeMobileSidebar() {
    if (isMobile()) {
        document.getElementById('sidebar').classList.remove('mob-open');
        document.getElementById('sb-overlay').classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Resize handler
window.addEventListener('resize', function() {
    if (!isMobile()) {
        // Kembalikan ke desktop state
        document.getElementById('sidebar').classList.remove('mob-open');
        document.getElementById('sb-overlay').classList.remove('active');
        document.body.style.overflow = '';
    }
});
</script>

{{-- ═══ GLOBAL CONFIRMATION MODAL ═══ --}}
<div id="confirmModal"
     style="display:none;position:fixed;inset:0;z-index:99999;
            background:rgba(15,23,42,.6);backdrop-filter:blur(4px);
            align-items:center;justify-content:center;padding:20px">
    <div style="background:#fff;border-radius:16px;width:min(380px,100%);
                box-shadow:0 20px 60px rgba(0,0,0,.15);
                animation:confirmPop .2s cubic-bezier(.34,1.56,.64,1)">

        {{-- Icon + Content --}}
        <div style="padding:28px 28px 20px;text-align:center">
            <div id="confirmIconBox"
                 style="width:52px;height:52px;border-radius:14px;margin:0 auto 16px;
                        display:flex;align-items:center;justify-content:center">
                <i id="confirmIcon" style="font-size:22px"></i>
            </div>
            <div id="confirmTitle"
                 style="font-size:15px;font-weight:700;color:#0F172A;margin-bottom:8px"></div>
            <div id="confirmMessage"
                 style="font-size:13px;color:#64748B;line-height:1.7"></div>
        </div>

        {{-- Divider --}}
        <div style="height:1px;background:#F1F5F9"></div>

        {{-- Actions --}}
        <div style="display:flex;gap:8px;padding:16px 20px">
            <button onclick="closeConfirm()"
                style="flex:1;background:#F8FAFC;border:1px solid #E2E8F0;
                       border-radius:10px;padding:11px;font-size:13px;
                       font-weight:600;color:#475569;cursor:pointer;
                       font-family:inherit;transition:all .15s"
                onmouseover="this.style.background='#F1F5F9'"
                onmouseout="this.style.background='#F8FAFC'">
                Batal
            </button>
            <button id="confirmOkBtn"
                style="flex:1;border:none;border-radius:10px;padding:11px;
                       font-size:13px;font-weight:600;color:#fff;cursor:pointer;
                       font-family:inherit;transition:opacity .15s"
                onmouseover="this.style.opacity='.85'"
                onmouseout="this.style.opacity='1'">
            </button>
        </div>
    </div>
</div>

<style>
@keyframes confirmPop {
    from { opacity:0; transform:scale(.92) translateY(10px); }
    to   { opacity:1; transform:scale(1) translateY(0); }
}
</style>

<script>
var _confirmCallback = null;

function showConfirm(opts) {
    // opts: { title, message, confirmText, type, callback }
    var type = opts.type || 'danger'; // danger | warning | info
    var colors = {
        danger:  { bg:'#FEE2E2', icon:'#DC2626', btn:'#DC2626', fa:'fa-trash' },
        warning: { bg:'#FEF3C7', icon:'#D97706', btn:'#D97706', fa:'fa-triangle-exclamation' },
        info:    { bg:'#EFF6FF', icon:'#2563EB', btn:'#2563EB', fa:'fa-circle-info' },
        logout:  { bg:'#F1F5F9', icon:'#475569', btn:'#0F2744', fa:'fa-right-from-bracket' },
    };
    var c = colors[type] || colors.danger;

    document.getElementById('confirmIconBox').style.background = c.bg;
    document.getElementById('confirmIcon').className = 'fa-solid ' + (opts.icon || c.fa);
    document.getElementById('confirmIcon').style.color = c.icon;
    document.getElementById('confirmTitle').textContent   = opts.title   || 'Konfirmasi';
    document.getElementById('confirmMessage').textContent = opts.message || 'Apakah Anda yakin?';

    var btn = document.getElementById('confirmOkBtn');
    btn.textContent = opts.confirmText || 'Ya, Lanjutkan';
    btn.style.background = c.btn;

    _confirmCallback = opts.callback;
    var modal = document.getElementById('confirmModal');
    modal.style.display = 'flex';
}

function closeConfirm() {
    document.getElementById('confirmModal').style.display = 'none';
    _confirmCallback = null;
}

function doConfirm() {
    var cb = _confirmCallback;
    closeConfirm();
    if (cb) cb();
}

document.getElementById('confirmOkBtn').onclick = doConfirm;

// Tutup klik backdrop
document.getElementById('confirmModal').addEventListener('click', function(e){
    if (e.target === this) closeConfirm();
});

// Tutup dengan Escape
document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') closeConfirm();
});

// ── Helper: konfirmasi form submit ──
function confirmForm(formId, opts) {
    showConfirm(Object.assign({}, opts, {
        callback: function() {
            document.getElementById(formId).submit();
        }
    }));
}

// ── Helper: konfirmasi logout ──
function confirmLogout(formId) {
    showConfirm({
        type:        'logout',
        title:       'Keluar dari AlumniConnect',
        message:     'Sesi Anda akan diakhiri. Pastikan semua pekerjaan sudah tersimpan.',
        confirmText: 'Ya, Keluar',
        icon:        'fa-right-from-bracket',
        callback:    function() { document.getElementById(formId).submit(); }
    });
}
</script>

{{-- ════════ TOAST / POP-UP NOTIFIKASI (polling) ════════ --}}
<style>
.toast-wrap { position: fixed; top: 16px; left: 50%; transform: translateX(-50%); z-index: 99999;
    display: flex; flex-direction: column; gap: 10px; width: min(380px, calc(100% - 32px)); pointer-events: none; }
.toast { pointer-events: auto; background: #fff; border: 1px solid #E2E8F0; border-left: 4px solid #0F2744;
    border-radius: 12px; box-shadow: 0 12px 32px rgba(15,39,68,.16); padding: 12px 14px;
    display: flex; gap: 10px; align-items: flex-start; animation: toastIn .35s cubic-bezier(.16,1,.3,1); }
.toast.hide { animation: toastOut .3s forwards; }
.toast-icn { width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center;
    justify-content: center; flex-shrink: 0; font-size: 14px; }
.toast-title { font-size: 12.5px; font-weight: 800; color: #0F172A; }
.toast-msg { font-size: 11.5px; color: #475569; margin-top: 1px; line-height: 1.4; }
.toast-close { background: none; border: none; color: #CBD5E1; cursor: pointer; font-size: 16px; line-height: 1; padding: 0 2px; }
.toast-link { font-size: 11px; font-weight: 700; color: #2563EB; text-decoration: none; margin-top: 5px; display: inline-block; }
.toast-success { border-left-color: #059669; }
.toast-error   { border-left-color: #DC2626; }
@keyframes toastIn  { from { opacity: 0; transform: translateY(-14px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
@keyframes toastOut { to { opacity: 0; transform: translateY(-10px); } }
</style>

<script>
(function () {
    var USER_ID = {{ $user->id }};
    var KEY     = 'notif_last_seen_' + USER_ID;
    var POLL_MS = 25000;
    var wrap    = null;

    function ensureWrap() {
        if (!wrap) { wrap = document.createElement('div'); wrap.className = 'toast-wrap'; document.body.appendChild(wrap); }
        return wrap;
    }
    function esc(s) { var d = document.createElement('div'); d.textContent = (s == null ? '' : s); return d.innerHTML; }
    function iconFor(v) {
        if (v === 'success') return ['#D1FAE5', '#059669', 'fa-solid fa-circle-check'];
        if (v === 'error')   return ['#FEE2E2', '#DC2626', 'fa-solid fa-triangle-exclamation'];
        return ['#EAF0F7', '#0F2744', 'fa-regular fa-bell'];
    }
    function showToast(o) {
        var w  = ensureWrap();
        var ic = iconFor(o.variant);
        var t  = document.createElement('div');
        t.className = 'toast' + (o.variant === 'success' ? ' toast-success' : (o.variant === 'error' ? ' toast-error' : ''));
        var link = o.link ? '<a class="toast-link" href="' + o.link + '">Lihat →</a>' : '';
        t.innerHTML =
            '<div class="toast-icn" style="background:' + ic[0] + ';color:' + ic[1] + '"><i class="' + ic[2] + '"></i></div>' +
            '<div style="flex:1;min-width:0">' +
                '<div class="toast-title">' + esc(o.title) + '</div>' +
                (o.message ? '<div class="toast-msg">' + esc(o.message) + '</div>' : '') + link +
            '</div>' +
            '<button class="toast-close" aria-label="Tutup">&times;</button>';
        w.appendChild(t);
        var close = function () { t.classList.add('hide'); setTimeout(function () { t.remove(); }, 300); };
        t.querySelector('.toast-close').onclick = close;
        setTimeout(close, o.duration || 6000);
    }

    // 1) Pesan flash (success/error) → toast meluncur dari atas
    document.querySelectorAll('[data-flash]').forEach(function (el) {
        var v = el.getAttribute('data-flash');
        showToast({ variant: v, title: v === 'success' ? 'Berhasil' : 'Perhatian', message: el.getAttribute('data-msg') });
    });

    // 2) Polling notifikasi (pop-up otomatis tanpa refresh)
    function lastSeen()  { return parseInt(localStorage.getItem(KEY) || '0', 10); }
    function setSeen(v)  { localStorage.setItem(KEY, String(v)); }
    function updateDot(c){ var d = document.getElementById('notifDot'); if (d) d.style.display = c > 0 ? '' : 'none'; }

    var isFirstPoll = true;
    var MAX_ON_LOAD = 3; // maksimal toast notifikasi belum dibaca saat halaman pertama dibuka

    function poll() {
        fetch('/notifications/poll', { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (data) {
                if (!data) { isFirstPoll = false; return; }
                updateDot(data.count || 0);
                var items = data.items || []; // belum dibaca, urut terbaru dulu
                if (!items.length) { isFirstPoll = false; return; }

                var maxId = items.reduce(function (m, i) { return i.id > m ? i.id : m; }, 0);
                var seen  = lastSeen();

                // Kandidat toast: saat pertama kali (belum ada baseline) → semua yang belum dibaca;
                // selain itu → hanya yang lebih baru dari yang terakhir ditampilkan.
                var fresh = (seen === 0) ? items.slice() : items.filter(function (i) { return i.id > seen; });
                fresh.sort(function (a, b) { return a.id - b.id; }); // urut lama→baru untuk ditampilkan

                // Saat halaman baru dimuat, batasi maksimal 3 toast terbaru agar tidak membanjiri layar.
                if (isFirstPoll && fresh.length > MAX_ON_LOAD) {
                    fresh = fresh.slice(fresh.length - MAX_ON_LOAD);
                }

                fresh.forEach(function (it) {
                    showToast({ variant: 'notif', title: it.title, message: it.message, link: '/notifications' });
                });

                if (maxId > seen) setSeen(maxId);
                isFirstPoll = false;
            })
            .catch(function () { isFirstPoll = false; });
    }

    poll();
    setInterval(poll, POLL_MS);
})();
</script>

</body>
</html>
