<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            font-family:'Plus Jakarta Sans',system-ui,sans-serif
        }
    </style>
</head>

<body style="background:#F8FAFF;margin:0;min-height:100vh;
display:flex;align-items:center;justify-content:center;padding:20px">

<div style="width:100%;max-width:420px;background:#fff;
border:1px solid #E2E8F0;border-radius:18px;padding:32px">

    <div style="text-align:center;margin-bottom:24px">

        <div style="width:72px;height:72px;border-radius:50%;
        background:#EFF6FF;margin:0 auto 16px;
        display:flex;align-items:center;justify-content:center">

            <span style="font-size:32px">✉️</span>
        </div>

        <div style="font-size:24px;font-weight:800;color:#0F172A">
            Verifikasi Email
        </div>

        <div style="font-size:13px;color:#94A3B8;
        margin-top:8px;line-height:1.7">

            Kami telah mengirim link verifikasi ke email kamu.<br>
            Silakan cek inbox atau folder spam.

        </div>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div style="background:#D1FAE5;border:1px solid #6EE7B7;
        border-radius:10px;padding:12px;font-size:12px;
        color:#065F46;font-weight:600;margin-bottom:16px">

            Link verifikasi baru berhasil dikirim.

        </div>
    @endif

    <form method="POST" action="/email/verification-notification">
        @csrf

        <button type="submit"
                style="width:100%;background:#2563EB;color:#fff;
                border:none;border-radius:11px;padding:12px;
                font-size:14px;font-weight:700;cursor:pointer">

            Kirim Ulang Email Verifikasi

        </button>
    </form>

    <form method="POST" action="/logout" style="margin-top:10px">
        @csrf

        <button type="submit"
                style="width:100%;background:#fff;color:#334155;
                border:1.5px solid #E2E8F0;border-radius:11px;
                padding:12px;font-size:14px;font-weight:700;cursor:pointer">

            Logout

        </button>
    </form>

</div>

</body>
</html>