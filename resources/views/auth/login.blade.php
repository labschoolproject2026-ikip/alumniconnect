<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk – AlumniConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>*{font-family:'Plus Jakarta Sans',system-ui,sans-serif}</style>
    <style>
        @media (max-width: 600px) {
            .nav-hide-mobile { display: none !important; }
        }
    </style>
</head>

<body style="background:#F8FAFF;margin:0;min-height:100vh;display:flex;flex-direction:column">
    
<nav style="background:#fff;border-bottom:1px solid #E2E8F0;padding:0 16px;height:52px;display:flex;align-items:center;gap:10px">
    <a href="/" style="display:flex;align-items:center;gap:8px;text-decoration:none;min-width:0;flex:1">
        <img src="/images/logo-smk-lg.png" style="width:30px;height:30px;border-radius:50%;object-fit:contain;flex-shrink:0" alt="Logo SMK">
        <span style="font-weight:800;font-size:13px;color:#0F172A;white-space:nowrap">AlumniConnect</span>
    </a>
    <a href="/register" style="font-size:11px;font-weight:700;color:#2563EB;text-decoration:none;white-space:nowrap;background:#EFF6FF;padding:6px 12px;border-radius:8px;border:1px solid #BFDBFE;flex-shrink:0">Daftar</a>
</nav>

<div style="flex:1;display:flex;align-items:center;justify-content:center;padding:40px 20px">
    <div style="width:100%;max-width:400px">
        <div style="text-align:center;margin-bottom:30px">
            <img src="/images/logo-smk-lg.png" style="width:100px;height:100px;border-radius:50%;object-fit:contain;margin:0 auto 16px;display:block;border:3px solid #E2E8F0;background:#fff;padding:4px" alt="Logo SMK">
            <div style="font-size:26px;font-weight:800;margin-bottom:7px;color:#0F172A">Masuk ke AlumniConnect</div>
            <div style="font-size:13px;color:#94A3B8">Platform alumni SMK Labschool UNESA 1 Surabaya</div>
        </div>
        <div style="background:#fff;border:1px solid #E2E8F0;border-radius:18px;padding:28px 26px">
            @if($errors->any())
                <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:9px;padding:10px 14px;font-size:12px;color:#991B1B;font-weight:600;margin-bottom:16px">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="/login">
                @csrf
                <div style="margin-bottom:13px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        style="width:100%;padding:10px 13px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:13px;color:#0F172A;background:#fff;outline:none;box-sizing:border-box">
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">Password</label>
                    <div style="position:relative">
                        <input type="password" name="password" id="loginPassword" required placeholder="••••••••"
                            style="width:100%;padding:10px 42px 10px 13px;border:1.5px solid #E2E8F0;
                                   border-radius:10px;font-size:13px;color:#0F172A;background:#fff;
                                   outline:none;box-sizing:border-box">
                        <button type="button" onclick="toggleLoginPass()"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                   background:none;border:none;cursor:pointer;padding:2px;
                                   color:#94A3B8;display:flex;align-items:center;justify-content:center"
                            tabindex="-1">
                            <i class="fa-regular fa-eye" id="loginPassIcon" style="font-size:14px"></i>
                        </button>
                    </div>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
                    <label style="display:flex;align-items:center;gap:6px;font-size:12px;color:#334155;cursor:pointer">
                        <input type="checkbox" name="remember" style="width:14px;height:14px;accent-color:#0F2744">
                        Ingat saya yanto
                    </label>

                    <a href="/forgot-password"
                    style="font-size:12px;color:#2563EB;font-weight:700;text-decoration:none">
                        Lupa password?
                    </a>
                </div>
                <button type="submit" style="width:100%;background:#2563EB;color:#fff;border:none;border-radius:11px;padding:12px;font-size:14px;font-weight:700;cursor:pointer">Masuk</button>
            </form>
        </div>
        <div style="text-align:center;margin-top:16px;font-size:12px;color:#94A3B8">Belum punya akun? <a href="/register" style="color:#2563EB;font-weight:700;text-decoration:none">Daftar sekarang</a></div>
        <div style="text-align:center;margin-top:8px;font-size:12px;color:#94A3B8"><a href="/" style="color:#94A3B8;text-decoration:none">← Kembali ke beranda</a></div>
    </div>
</div>

<script>
function toggleLoginPass() {
    var inp  = document.getElementById('loginPassword');
    var icon = document.getElementById('loginPassIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('fa-eye','fa-eye-slash');
        icon.style.color = '#2563EB';
    } else {
        inp.type = 'password';
        icon.classList.replace('fa-eye-slash','fa-eye');
        icon.style.color = '#94A3B8';
    }
}
</script>
</body>
</html>
