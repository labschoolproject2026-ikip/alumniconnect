<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Baru Mendaftar</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { background:#F8FAFC; font-family:'Segoe UI',Arial,sans-serif; color:#334155; }
.wrap { max-width:520px; margin:32px auto; background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,.07); }
.header { background:#0F2744; padding:28px 36px; text-align:center; }
.header h1 { color:#fff; font-size:18px; font-weight:800; }
.header p  { color:#90B8D8; font-size:12px; margin-top:4px; }
.body { padding:28px 36px; }
.alert-box { background:#EFF6FF; border:1.5px solid #BFDBFE; border-radius:10px; padding:16px 20px; margin-bottom:20px; }
.alert-box .label { font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#2563EB; margin-bottom:10px; }
.row { display:flex; gap:10px; margin-bottom:8px; font-size:13px; }
.row .key { font-weight:700; color:#0F172A; min-width:80px; }
.row .val { color:#475569; }
.btn-wrap { text-align:center; margin:20px 0; }
.btn { display:inline-block; background:#0F2744; color:#fff; text-decoration:none; padding:11px 28px; border-radius:10px; font-size:13px; font-weight:700; }
.footer { background:#F8FAFC; padding:16px 36px; text-align:center; border-top:1px solid #F1F5F9; font-size:11px; color:#94A3B8; }
</style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <h1>AlumniConnect</h1>
    <p>SMK Labschool UNESA 1 Surabaya</p>
  </div>
  <div class="body">
    <p style="font-size:14px;font-weight:700;color:#0F172A;margin-bottom:8px">Ada pengguna baru yang mendaftar!</p>
    <p style="font-size:13px;color:#64748B;margin-bottom:16px">Berikut informasi pengguna yang baru saja bergabung di sistem AlumniConnect:</p>
    <div class="alert-box">
      <div class="label">Data Pendaftar</div>
      <div class="row"><span class="key">Nama</span><span class="val">{{ $namaBaru }}</span></div>
      <div class="row"><span class="key">Email</span><span class="val">{{ $emailBaru }}</span></div>
      <div class="row"><span class="key">Role</span><span class="val">{{ ucfirst($role) }}</span></div>
    </div>
    <div class="btn-wrap">
      <a href="{{ config('app.url') }}/admin/users" class="btn">Lihat di Manajemen User →</a>
    </div>
    <p style="font-size:12px;color:#94A3B8;text-align:center">Email ini dikirim otomatis oleh sistem AlumniConnect.</p>
  </div>
  <div class="footer">
    <strong>AlumniConnect — SMK Labschool UNESA 1 Surabaya</strong><br>
    © {{ date('Y') }} Hak cipta dilindungi.
  </div>
</div>
</body>
</html>
