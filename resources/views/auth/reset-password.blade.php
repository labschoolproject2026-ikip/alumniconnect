<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password – AlumniConnect</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            font-family:'Plus Jakarta Sans',system-ui,sans-serif
        }
    </style>
</head>

<body style="background:#F8FAFF;margin:0;min-height:100vh;display:flex;flex-direction:column">

<div style="flex:1;display:flex;align-items:center;justify-content:center;padding:40px 20px">

    <div style="width:100%;max-width:400px">

        <div style="background:#fff;border:1px solid #E2E8F0;border-radius:18px;padding:28px 26px">

            <div style="text-align:center;margin-bottom:24px">
                <div style="font-size:24px;font-weight:800;color:#0F172A">
                    Reset Password
                </div>

                <div style="font-size:13px;color:#94A3B8;margin-top:6px">
                    Masukkan password baru akunmu
                </div>
            </div>

            @if($errors->any())
                <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:9px;
                    padding:10px 14px;font-size:12px;color:#991B1B;font-weight:600;margin-bottom:16px">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/reset-password">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div style="margin-bottom:13px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;
                        margin-bottom:5px;text-transform:uppercase">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           required
                           value="{{ $email }}"
                           style="width:100%;padding:10px 13px;border:1.5px solid #E2E8F0;
                           border-radius:10px;font-size:13px;box-sizing:border-box">
                </div>

                <div style="margin-bottom:13px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;
                        margin-bottom:5px;text-transform:uppercase">
                        Password Baru
                    </label>

                    <div style="position:relative">
                        <input type="password" name="password" id="rstPass" required
                               style="width:100%;padding:10px 42px 10px 13px;border:1.5px solid #E2E8F0;
                               border-radius:10px;font-size:13px;box-sizing:border-box">
                        <button type="button" onclick="togglePass('rstPass','iconRstPass')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                   background:none;border:none;cursor:pointer;padding:2px;
                                   color:#94A3B8;display:flex;align-items:center" tabindex="-1">
                            <i class="fa-regular fa-eye" id="iconRstPass" style="font-size:14px"></i>
                        </button>
                    </div>
                </div>

                <div style="margin-bottom:18px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;
                        margin-bottom:5px;text-transform:uppercase">
                        Konfirmasi Password
                    </label>

                    <div style="position:relative">
                        <input type="password" name="password_confirmation" id="rstConf" required
                               style="width:100%;padding:10px 42px 10px 13px;border:1.5px solid #E2E8F0;
                               border-radius:10px;font-size:13px;box-sizing:border-box">
                        <button type="button" onclick="togglePass('rstConf','iconRstConf')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                   background:none;border:none;cursor:pointer;padding:2px;
                                   color:#94A3B8;display:flex;align-items:center" tabindex="-1">
                            <i class="fa-regular fa-eye" id="iconRstConf" style="font-size:14px"></i>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        style="width:100%;background:#2563EB;color:#fff;border:none;
                        border-radius:11px;padding:12px;font-size:14px;font-weight:700;cursor:pointer">
                    Simpan Password Baru
                </button>

            </form>

        </div>

    </div>
</div>


<script>
function togglePass(inputId, iconId) {
    var inp  = document.getElementById(inputId);
    var icon = document.getElementById(iconId);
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