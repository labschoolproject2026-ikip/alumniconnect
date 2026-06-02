<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password – AlumniConnect</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            font-family:'Plus Jakarta Sans',system-ui,sans-serif
        }
    </style>
</head>

<body style="background:#F8FAFF;margin:0;min-height:100vh;display:flex;flex-direction:column">

<nav style="background:#fff;border-bottom:1px solid #E2E8F0;padding:0 40px;height:58px;display:flex;align-items:center">
    <a href="/" style="display:flex;align-items:center;gap:10px;text-decoration:none">
        <img src="/images/logo-smk-lg.png"
             style="width:34px;height:34px;border-radius:50%;object-fit:contain;background:#fff;padding:2px;border:1px solid #E2E8F0">

        <span style="font-weight:800;font-size:14px;color:#0F172A">
            AlumniConnect
        </span>
    </a>
</nav>

<div style="flex:1;display:flex;align-items:center;justify-content:center;padding:40px 20px">

    <div style="width:100%;max-width:400px">

        <div style="text-align:center;margin-bottom:30px">

            <img src="/images/logo-smk-lg.png"
                 style="width:90px;height:90px;border-radius:50%;object-fit:contain;
                 margin:0 auto 16px;display:block;border:3px solid #E2E8F0;
                 background:#fff;padding:4px">

            <div style="font-size:26px;font-weight:800;margin-bottom:7px;color:#0F172A">
                Lupa Password
            </div>

            <div style="font-size:13px;color:#94A3B8">
                Masukkan email akunmu untuk menerima link reset password
            </div>

        </div>

        <div style="background:#fff;border:1px solid #E2E8F0;border-radius:18px;padding:28px 26px">

            @if(session('success'))
                <div style="background:#D1FAE5;border:1px solid #6EE7B7;border-radius:9px;
                    padding:10px 14px;font-size:12px;color:#065F46;font-weight:600;margin-bottom:16px">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:9px;
                    padding:10px 14px;font-size:12px;color:#991B1B;font-weight:600;margin-bottom:16px">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/forgot-password">
                @csrf

                <div style="margin-bottom:18px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;
                        margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           required
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           style="width:100%;padding:10px 13px;border:1.5px solid #E2E8F0;
                           border-radius:10px;font-size:13px;color:#0F172A;background:#fff;
                           outline:none;box-sizing:border-box">
                </div>

                <button type="submit"
                        style="width:100%;background:#2563EB;color:#fff;border:none;
                        border-radius:11px;padding:12px;font-size:14px;font-weight:700;cursor:pointer">
                    Kirim Link Reset Password
                </button>

            </form>
        </div>

        <div style="text-align:center;margin-top:16px;font-size:12px;color:#94A3B8">
            <a href="/login" style="color:#2563EB;font-weight:700;text-decoration:none">
                ← Kembali ke login
            </a>
        </div>

    </div>
</div>

</body>
</html>