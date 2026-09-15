<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar – AlumniConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>*{font-family:'Plus Jakarta Sans',system-ui,sans-serif}</style>
</head>
<body style="background:#F8FAFF;margin:0;min-height:100vh;display:flex;flex-direction:column">
<nav style="background:#fff;border-bottom:1px solid #E2E8F0;padding:0 16px;height:52px;display:flex;align-items:center;gap:10px">
    <a href="/" style="display:flex;align-items:center;gap:8px;text-decoration:none;min-width:0;flex:1">
        <img src="/images/logo-smk-lg.png" style="width:30px;height:30px;border-radius:50%;object-fit:contain;flex-shrink:0" alt="Logo SMK">
        <span style="font-weight:800;font-size:13px;color:#0F172A;white-space:nowrap">AlumniConnect</span>
    </a>
    <a href="/login" style="font-size:11px;font-weight:700;color:#0F2744;text-decoration:none;white-space:nowrap;background:#F1F5F9;padding:6px 12px;border-radius:8px;border:1px solid #E2E8F0;flex-shrink:0">Masuk</a>
</nav>
<div style="flex:1;display:flex;align-items:center;justify-content:center;padding:32px 20px">
    <div style="width:100%;max-width:460px">
        <div style="text-align:center;margin-bottom:24px">
            <img src="/images/logo-smk-lg.png" style="width:90px;height:90px;border-radius:50%;object-fit:contain;margin:0 auto 13px;display:block;border:3px solid #E2E8F0;background:#fff;padding:4px" alt="Logo SMK">
            <div style="font-size:23px;font-weight:800;margin-bottom:6px">Buat Akun Siswa</div>
            <div style="font-size:13px;color:#94A3B8">Isi data diri dengan benar dan lengkap</div>
        </div>
        <div style="background:#fff;border:1px solid #E2E8F0;border-radius:18px;padding:26px">
            @if($errors->any())
                <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:9px;padding:10px 14px;font-size:12px;color:#991B1B;font-weight:600;margin-bottom:16px">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="/register" id="registerForm">
                @csrf
                <div style="margin-bottom:13px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama sesuai raport"
                        style="width:100%;padding:10px 13px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:13px;outline:none;box-sizing:border-box">
                </div>
                <div style="margin-bottom:13px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@aktif.com"
                        style="width:100%;padding:10px 13px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:13px;outline:none;box-sizing:border-box">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:13px">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">Password</label>
                        <div style="position:relative">
                            <input type="password" name="password" id="regPass" required placeholder="min. 8 karakter"
                                style="width:100%;padding:10px 42px 10px 13px;border:1.5px solid #E2E8F0;
                                       border-radius:10px;font-size:13px;outline:none;box-sizing:border-box">
                            <button type="button" onclick="togglePass('regPass','iconRegPass')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                       background:none;border:none;cursor:pointer;padding:2px;
                                       color:#94A3B8;display:flex;align-items:center" tabindex="-1">
                                <i class="fa-regular fa-eye" id="iconRegPass" style="font-size:14px"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">Konfirmasi</label>
                        <div style="position:relative">
                            <input type="password" name="password_confirmation" id="regPassConf" required placeholder="ulangi password"
                                style="width:100%;padding:10px 42px 10px 13px;border:1.5px solid #E2E8F0;
                                       border-radius:10px;font-size:13px;outline:none;box-sizing:border-box">
                            <button type="button" onclick="togglePass('regPassConf','iconRegConf')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                       background:none;border:none;cursor:pointer;padding:2px;
                                       color:#94A3B8;display:flex;align-items:center" tabindex="-1">
                                <i class="fa-regular fa-eye" id="iconRegConf" style="font-size:14px"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div style="margin-bottom:13px">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">Jurusan</label>
                    <select id="jurusan" name="jurusan_id" required
                        style="width:100%;padding:10px 13px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:13px;outline:none;box-sizing:border-box;background:#fff">
                        <option value="">— Pilih Jurusan —</option>
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id }}" {{ old('jurusan_id') == $j->id ? 'selected' : '' }}>{{ $j->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">Angkatan</label>
                        <select id="angkatan" name="angkatan_id" required
                            style="width:100%;padding:10px 13px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:13px;outline:none;box-sizing:border-box;background:#fff">
                            <option value="">— Angkatan —</option>
                            @foreach($angkatan as $a)
                                <option value="{{ $a->id }}" {{ old('angkatan_id') == $a->id ? 'selected' : '' }}>{{ $a->tahun }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:5px;text-transform:uppercase;letter-spacing:.03em">Kelas</label>
                        <select id="class_id" name="class_id" required disabled
                            style="width:100%;padding:10px 13px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:13px;outline:none;box-sizing:border-box;background:#fff">
                            <option value="">— Pilih Kelas —</option>
                        </select>
                    </div>
                </div>
                <button type="submit" id="btnRegister" style="width:100%;background:#2563EB;color:#fff;border:none;border-radius:11px;padding:12px;font-size:14px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:opacity .2s">Daftar Sekarang →</button>
            </form>
        </div>
        <div style="text-align:center;margin-top:14px;font-size:12px;color:#94A3B8">Sudah punya akun? <a href="/login" style="color:#2563EB;font-weight:700;text-decoration:none">Masuk</a></div>
        <div style="text-align:center;margin-top:7px;font-size:12px"><a href="/" style="color:#94A3B8;text-decoration:none">← Kembali ke beranda</a></div>
    </div>
</div>
<script>
document.getElementById('jurusan').addEventListener('change', loadClasses);
document.getElementById('angkatan').addEventListener('change', loadClasses);
function loadClasses() {
    const j = document.getElementById('jurusan').value;
    const a = document.getElementById('angkatan').value;
    const sel = document.getElementById('class_id');
    if (!j || !a) { sel.innerHTML = '<option value="">— Pilih Kelas —</option>'; sel.disabled = true; return; }
    sel.innerHTML = '<option>Memuat...</option>';
    fetch(`/classes/filter?jurusan_id=${j}&angkatan_id=${a}`)
        .then(r => r.json())
        .then(data => {
            sel.innerHTML = '<option value="">— Pilih Kelas —</option>';
            data.forEach(c => sel.innerHTML += `<option value="${c.id}">${c.name}</option>`);
            sel.disabled = false;
        });
}
</script>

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
<script>
(function() {
    const form = document.getElementById('registerForm');
    const btn = document.getElementById('btnRegister');
    if (!form || !btn) return;
    let isSubmitting = false;
    const originalHTML = btn.innerHTML;
    form.addEventListener('submit', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return;
        }
        // Validasi HTML5: jangan disable jika form tidak valid
        if (!form.checkValidity()) return;
        isSubmitting = true;
        btn.disabled = true;
        btn.style.opacity = '0.7';
        btn.style.cursor = 'not-allowed';
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="font-size:14px"></i> Memproses...';
        // Safety: re-enable setelah 10 detik jika tidak redirect (misal error jaringan)
        setTimeout(() => {
            if (isSubmitting) {
                isSubmitting = false;
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.style.cursor = 'pointer';
                btn.innerHTML = originalHTML;
            }
        }, 10000);
    });
    // Handle back-forward cache: reset button saat user kembali
    window.addEventListener('pageshow', function() {
        isSubmitting = false;
        btn.disabled = false;
        btn.style.opacity = '1';
        btn.style.cursor = 'pointer';
        btn.innerHTML = originalHTML;
    });
})();
</script>
</body>
</html>
