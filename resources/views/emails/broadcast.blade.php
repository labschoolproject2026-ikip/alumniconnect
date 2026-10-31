<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:24px 0;">
        <tr><td align="center">
            <table width="560" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:10px;overflow:hidden;border:1px solid #e2e8f0;">
                <tr><td style="background:#243245;padding:20px 28px;">
                    <div style="color:#ffffff;font-size:18px;font-weight:bold;">AlumniConnect</div>
                    <div style="color:#aeb9c7;font-size:12px;margin-top:2px;">SMK Labschool UNESA 1 Surabaya</div>
                </td></tr>
                <tr><td style="padding:28px;">
                    <div style="font-size:14px;margin-bottom:14px;">Halo <strong>{{ $nama }}</strong>,</div>
                    <div style="font-size:13px;line-height:1.65;color:#374151;">{!! nl2br(e($isi)) !!}</div>
                    <div style="margin:26px 0;">
                        <a href="{{ rtrim(config('app.url'), '/') }}/login"
                           style="display:inline-block;background:#243245;color:#ffffff;text-decoration:none;font-size:13px;font-weight:bold;padding:11px 22px;border-radius:8px;">
                           Buka AlumniConnect
                        </a>
                    </div>
                    <div style="font-size:12px;color:#94a3b8;line-height:1.6;">
                        Email ini dikirim melalui sistem AlumniConnect SMK Labschool UNESA 1 Surabaya.
                        @if(($penerima ?? 'alumni') === 'alumni')
                            Silakan masuk untuk memperbarui data alumni Anda.
                        @else
                            Silakan masuk untuk melihat informasi terbaru dari sekolah.
                        @endif
                    </div>
                </td></tr>
                <tr><td style="background:#f8fafc;padding:14px 28px;border-top:1px solid #e2e8f0;">
                    <div style="font-size:11px;color:#94a3b8;">© {{ date('Y') }} AlumniConnect · SMK Labschool UNESA 1 Surabaya</div>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
