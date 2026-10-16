<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AlumniConnect – SMK Labschool Unesa 1 Surabaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>* { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        @media (max-width: 480px) {
            .nav-daftar { display: none; }
        }
        @media (max-width: 767px) {
            /* Navbar */
            nav { padding: 0 14px !important; height: auto !important; min-height: 52px !important; flex-wrap: wrap; }

            /* Hero padding */
            #hero-section { padding: 40px 20px 32px !important; }

            /* Hero tombol stack */
            #hero-btns { flex-direction: column !important; align-items: stretch !important; gap: 10px !important; margin-bottom: 32px !important; }
            #hero-btns a { text-align: center !important; padding: 13px 20px !important; }

            /* Stats - 2x2 grid */
            #stats-row { display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 0 !important; }
            #stats-row > div { border-left: none !important; border-bottom: 1px solid #E2E8F0; padding: 16px 8px !important; }

            /* Features section */
            #features-section { padding: 40px 16px !important; }
            #features-grid { grid-template-columns: 1fr !important; max-width: 100% !important; }

            /* CTA section */
            #cta-section { padding: 40px 20px !important; }

            /* Footer */
            footer { padding: 20px 16px !important; flex-direction: column !important; gap: 8px; text-align: center; }
        }
    </style>
</head>
<body style="background:#F1F5F9;color:#0F172A;margin:0">

{{-- NAVBAR --}}
<nav style="background:#fff;border-bottom:1px solid #E2E8F0;padding:0 16px;height:56px;display:flex;align-items:center;gap:10px;position:sticky;top:0;z-index:50">
    <div style="display:flex;align-items:center;gap:10px">
        <img src="/images/logo-smk-lg.png" style="width:40px;height:40px;border-radius:50%;object-fit:contain;background:#fff;padding:3px;border:1px solid #E2E8F0" alt="Logo SMK">
        <div>
            <div style="font-weight:800;font-size:15px;color:#0F172A">AlumniConnect</div>
            <div style="font-size:10px;color:#94A3B8">SMK Labschool Unesa 1 Surabaya</div>
        </div>
    </div>
    <div style="flex:1"></div>
    <div style="margin-left:auto;display:flex;gap:8px;align-items:center">
        <a href="/login" style="background:#fff;color:#0F2744;border:1.5px solid #CBD5E1;border-radius:9px;padding:8px 14px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap">Masuk</a>
        <a href="/register" class="nav-daftar" style="background:#0F2744;color:#fff;border:none;border-radius:9px;padding:9px 14px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap">Daftar</a>
    </div>
</nav>

{{-- HERO --}}
<div style="background:#fff;padding:80px 40px 68px;text-align:center;border-bottom:1px solid #E2E8F0">
    <div style="display:inline-flex;align-items:center;gap:7px;background:#FEF3C7;border:1px solid #FCD34D;border-radius:20px;padding:5px 16px;margin-bottom:28px;font-size:11px;font-weight:800;color:#D97706">
        <span style="width:6px;height:6px;border-radius:50%;background:#D97706;display:inline-block"></span>
        SMK LABSCHOOL UNESA 1 SURABAYA
    </div>
    <div style="font-size:48px;font-weight:800;line-height:1.14;color:#0F172A;margin-bottom:18px;letter-spacing:-.8px">
        Tetap Terhubung dengan<br><span style="color:#2563EB">Komunitas Alumni</span>
    </div>
    <p style="font-size:16px;color:#334155;max-width:520px;margin:0 auto 38px;line-height:1.75">
        Platform resmi alumni SMK Labschool UNESA 1 Surabaya — direktori, forum diskusi, lowongan kerja, dan berita sekolah dalam satu tempat.
    </p>
    <div id="hero-btns" style="display:flex;justify-content:center;gap:12px;margin-bottom:64px">
        <a href="/register" style="background:#2563EB;color:#fff;border:none;border-radius:12px;padding:14px 32px;font-size:15px;font-weight:700;text-decoration:none">Daftar Sekarang</a>
        <a href="/login" style="background:#fff;color:#0F2744;border:1.5px solid #CBD5E1;border-radius:12px;padding:13px 28px;font-size:15px;font-weight:700;text-decoration:none">Masuk</a>
    </div>
    {{-- Stats --}}
    <div id="stats-row" style="display:flex;justify-content:center;border-top:1px solid #E2E8F0;padding-top:48px;max-width:640px;margin:0 auto;flex-wrap:wrap">
        <div style="flex:1;text-align:center"><div style="font-size:34px;font-weight:800;color:#0F2744">{{ number_format($stats['alumni'], 0, ',', '.') }}</div><div style="font-size:12px;color:#94A3B8;margin-top:5px">Alumni Terdaftar</div></div>
        <div style="flex:1;text-align:center;border-left:1px solid #E2E8F0"><div style="font-size:34px;font-weight:800;color:#0F2744">{{ number_format($stats['jobs'], 0, ',', '.') }}</div><div style="font-size:12px;color:#94A3B8;margin-top:5px">Lowongan Kerja</div></div>
        <div style="flex:1;text-align:center;border-left:1px solid #E2E8F0"><div style="font-size:34px;font-weight:800;color:#0F2744">{{ number_format($stats['forums'], 0, ',', '.') }}</div><div style="font-size:12px;color:#94A3B8;margin-top:5px">Thread Forum</div></div>
        <div style="flex:1;text-align:center;border-left:1px solid #E2E8F0"><div style="font-size:34px;font-weight:800;color:#0F2744">{{ number_format($stats['partners'], 0, ',', '.') }}</div><div style="font-size:12px;color:#94A3B8;margin-top:5px">Partner Perusahaan</div></div>
    </div>
</div>

{{-- FEATURES --}}
<div id="features-section" style="padding:64px 40px;background:#F1F5F9">
    <div style="text-align:center;margin-bottom:44px">
        <div style="font-size:30px;font-weight:800;margin-bottom:10px">Semua yang Kamu Butuhkan</div>
        <div style="font-size:14px;color:#94A3B8">Fitur lengkap untuk mendukung perjalanan karir dan konektivitas alumni</div>
    </div>
    <div id="features-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;max-width:920px;margin:0 auto">
        <div style="background:#EFF6FF;border-radius:16px;padding:26px">
            <div style="width:48px;height:48px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:16px">🔍</div>
            <div style="font-size:15px;font-weight:800;margin-bottom:8px">Direktori Alumni</div>
            <div style="font-size:12px;color:#334155;line-height:1.7">Cari alumni berdasarkan angkatan, jurusan, atau perusahaan tempat bekerja.</div>
        </div>
        <div style="background:#FFF5F7;border-radius:16px;padding:26px">
            <div style="width:48px;height:48px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:16px">💬</div>
            <div style="font-size:15px;font-weight:800;margin-bottom:8px">Forum Diskusi</div>
            <div style="font-size:12px;color:#334155;line-height:1.7">Berbagi pengalaman karir, tips kerja, dan diskusi aktif bersama alumni.</div>
        </div>
        <div style="background:#FFFBEB;border-radius:16px;padding:26px">
            <div style="width:48px;height:48px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:16px">💼</div>
            <div style="font-size:15px;font-weight:800;margin-bottom:8px">Lowongan Kerja</div>
            <div style="font-size:12px;color:#334155;line-height:1.7">Temukan peluang karir eksklusif dari alumni dan perusahaan partner sekolah.</div>
        </div>
        <div style="background:#F0FFF4;border-radius:16px;padding:26px">
            <div style="width:48px;height:48px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:16px">📢</div>
            <div style="font-size:15px;font-weight:800;margin-bottom:8px">Berita</div>
            <div style="font-size:12px;color:#334155;line-height:1.7">Update terbaru dari sekolah.</div>
        </div>
    </div>
</div>

{{-- CTA --}}
<div style="background:#0F2744;padding:52px 40px;text-align:center">
    <div style="font-size:28px;font-weight:800;color:#fff;margin-bottom:12px">
        {{-- Fallback teks jika belum ada alumni, agar tidak tampil "bersama 0 alumni" --}}
        @if ($stats['alumni'] > 0)
            Siap bergabung bersama {{ number_format($stats['alumni'], 0, ',', '.') }} alumni?
        @else
            Siap bergabung bersama komunitas alumni?
        @endif
    </div>
    <p style="font-size:14px;color:rgba(255,255,255,.65);margin-bottom:28px;max-width:440px;margin-left:auto;margin-right:auto;line-height:1.7">Daftarkan dirimu dan mulai terhubung dengan komunitas alumni SMK Labschool Unesa 1.</p>
    <a href="/register" style="background:#2563EB;color:#fff;border:none;border-radius:11px;padding:12px 28px;font-size:14px;font-weight:700;text-decoration:none">Daftar Sekarang</a>
</div>

<div style="background:#0A1F38;padding:22px 40px;display:flex;align-items:center;justify-content:space-between">
    <div style="display:flex;align-items:center;gap:10px">
        <img src="/images/logo-smk-lg.png" style="width:30px;height:30px;border-radius:50%;object-fit:contain;background:#fff;padding:2px" alt="Logo">
        <span style="color:rgba(255,255,255,.6);font-size:12px;font-weight:600">AlumniConnect · SMK Labschool Unesa 1 Surabaya</span>
    </div>
    <div style="color:rgba(255,255,255,.3);font-size:11px">© {{ date("Y") }} Platform Alumni Resmi</div>
</div>
</body>
</html>
