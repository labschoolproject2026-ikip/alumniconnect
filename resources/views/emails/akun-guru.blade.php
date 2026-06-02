<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Informasi Akun AlumniConnect</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #F8FAFC; font-family: 'Segoe UI', Arial, sans-serif; color: #334155; }
.wrap { max-width: 560px; margin: 32px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.07); }
.header { background: #0F2744; padding: 36px 40px; text-align: center; }
.header img { width: 48px; height: 48px; background: #ffffff; border-radius: 12px; padding: 6px; margin-bottom: 14px; }
.header h1 { color: #ffffff; font-size: 20px; font-weight: 800; letter-spacing: -.3px; }
.header p { color: #90B8D8; font-size: 13px; margin-top: 4px; }
.body { padding: 36px 40px; }
.greeting { font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 8px; }
.text { font-size: 13px; color: #64748B; line-height: 1.7; margin-bottom: 24px; }
.cred-box { background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 20px 24px; margin-bottom: 24px; }
.cred-box .cred-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #94A3B8; margin-bottom: 14px; }
.cred-row { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
.cred-row:last-child { margin-bottom: 0; }
.cred-icon { width: 32px; height: 32px; border-radius: 8px; background: #EFF6FF; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.cred-label { font-size: 10px; color: #94A3B8; margin-bottom: 2px; }
.cred-value { font-size: 14px; font-weight: 700; color: #0F172A; }
.cred-value.password { font-family: monospace; font-size: 16px; letter-spacing: .06em; color: #2563EB; }
.warning { background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 10px; padding: 14px 18px; margin-bottom: 24px; display: flex; gap: 10px; }
.warning-icon { font-size: 18px; flex-shrink: 0; }
.warning-text { font-size: 12px; color: #92400E; line-height: 1.6; }
.warning-text strong { font-weight: 700; }
.btn-wrap { text-align: center; margin-bottom: 28px; }
.btn { display: inline-block; background: #0F2744; color: #ffffff; text-decoration: none; padding: 13px 32px; border-radius: 10px; font-size: 13px; font-weight: 700; letter-spacing: .02em; }
.divider { height: 1px; background: #F1F5F9; margin: 0 0 24px; }
.steps { margin-bottom: 24px; }
.steps .step-title { font-size: 12px; font-weight: 700; color: #0F172A; margin-bottom: 12px; }
.step { display: flex; gap: 10px; margin-bottom: 8px; align-items: flex-start; }
.step-num { width: 20px; height: 20px; border-radius: 50%; background: #0F2744; color: #fff; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px; }
.step-text { font-size: 12px; color: #64748B; line-height: 1.6; }
.footer { background: #F8FAFC; padding: 20px 40px; text-align: center; border-top: 1px solid #F1F5F9; }
.footer p { font-size: 11px; color: #94A3B8; line-height: 1.7; }
.footer strong { color: #64748B; }
</style>
</head>
<body>
<div class="wrap">

  <!-- Header -->
  <div class="header">
    <h1>AlumniConnect</h1>
    <p>SMK Labschool UNESA 1 Surabaya</p>
  </div>

  <!-- Body -->
  <div class="body">
    <div class="greeting">Halo, {{ $nama }}! 👋</div>
    <p class="text">
      Akun <strong>{{ ucfirst($role) }}</strong> AlumniConnect untuk Anda telah dibuat oleh Administrator.
      Gunakan informasi di bawah ini untuk masuk ke sistem.
    </p>

    <!-- Credentials Box -->
    <div class="cred-box">
      <div class="cred-title">Informasi Akun</div>
      <div class="cred-row">
        <div class="cred-icon">
          <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#2563EB" stroke-width="2">
            <path d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
          </svg>
        </div>
        <div>
          <div class="cred-label">Email Login</div>
          <div class="cred-value">{{ $email }}</div>
        </div>
      </div>
      <div class="cred-row">
        <div class="cred-icon">
          <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#2563EB" stroke-width="2">
            <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
          </svg>
        </div>
        <div>
          <div class="cred-label">Password</div>
          <div class="cred-value password">{{ $password }}</div>
        </div>
      </div>
      <div class="cred-row">
        <div class="cred-icon">
          <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#2563EB" stroke-width="2">
            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
          </svg>
        </div>
        <div>
          <div class="cred-label">Role / Jabatan</div>
          <div class="cred-value">{{ ucfirst($role) }}</div>
        </div>
      </div>
    </div>

    <!-- Warning -->
    <div class="warning">
      <div class="warning-icon">⚠️</div>
      <div class="warning-text">
        <strong>Segera ganti password Anda</strong> setelah login pertama kali melalui menu
        <strong>Profile → Ubah Sandi</strong> untuk menjaga keamanan akun.
      </div>
    </div>

    <!-- Steps -->
    <div class="steps">
      <div class="step-title">Cara Login:</div>
      <div class="step">
        <div class="step-num">1</div>
        <div class="step-text">Buka aplikasi AlumniConnect di browser Anda</div>
      </div>
      <div class="step">
        <div class="step-num">2</div>
        <div class="step-text">Masukkan email dan password di atas pada halaman login</div>
      </div>
      <div class="step">
        <div class="step-num">3</div>
        <div class="step-text">Setelah masuk, segera ganti password melalui menu <strong>Profile</strong></div>
      </div>
    </div>

    <!-- CTA Button -->
    <div class="btn-wrap">
      <a href="{{ config('app.url') }}/login" class="btn">Masuk ke AlumniConnect →</a>
    </div>

    <div class="divider"></div>
    <p class="text" style="margin-bottom:0;font-size:12px">
      Jika Anda merasa tidak seharusnya menerima email ini, abaikan saja atau hubungi
      Administrator sekolah untuk informasi lebih lanjut.
    </p>
  </div>

  <!-- Footer -->
  <div class="footer">
    <p>
      Email ini dikirim otomatis oleh sistem.<br>
      <strong>AlumniConnect — SMK Labschool UNESA 1 Surabaya</strong><br>
      © {{ date('Y') }} Hak cipta dilindungi.
    </p>
  </div>

</div>
</body>
</html>
