<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode OTP Registrasi SIAPEL</title>
</head>
<body style="margin:0;padding:24px;background-color:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:480px;margin:0 auto;background:#ffffff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;">
        <tr>
            <td style="padding:24px 28px;background:linear-gradient(135deg,#0284c7,#06b6d4);color:#ffffff;">
                <h1 style="margin:0;font-size:20px;letter-spacing:1px;">SIAPEL KOMINFO SUMUT</h1>
                <p style="margin:6px 0 0;font-size:13px;opacity:0.9;">Verifikasi Registrasi Akun</p>
            </td>
        </tr>
        <tr>
            <td style="padding:28px;">
                <p style="margin:0 0 12px;font-size:14px;line-height:1.6;">
                    Gunakan kode OTP berikut untuk menyelesaikan pendaftaran akun Anda:
                </p>
                <div style="margin:20px 0;padding:16px;background:#f8fafc;border:1px dashed #0284c7;border-radius:12px;text-align:center;">
                    <span style="font-size:30px;font-weight:700;letter-spacing:8px;font-family:'Courier New',monospace;color:#0369a1;">
                        {{ $otp }}
                    </span>
                </div>
                <p style="margin:0 0 8px;font-size:13px;color:#475569;line-height:1.5;">
                    Kode ini berlaku selama <strong>5 menit</strong>. Jangan bagikan kode OTP ini kepada siapa pun.
                </p>
                <p style="margin:16px 0 0;font-size:12px;color:#94a3b8;">
                    Jika Anda tidak merasa melakukan registrasi di SIAPEL, abaikan email ini.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
