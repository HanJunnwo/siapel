<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengingat Acara / Hari Penting SIAPEL</title>
</head>
<body style="margin:0;padding:24px;background-color:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
@php
    $tanggalLengkap = $event->tanggal->locale('id')->translatedFormat('l, d F Y');
    $jamMulai = substr((string) $event->jam_mulai, 0, 5);
    $jamSelesai = substr((string) $event->jam_selesai, 0, 5);
    $targetLabel = $event->target_user === 'pegawai_saja' ? 'Khusus Pegawai ASN' : 'Seluruh SDM (ASN, Pemagang & Tenaga Ahli)';
    $badgeText = match (true) {
        $daysBefore === 0 => 'HARI INI',
        $daysBefore === 1 => 'BESOK (H-1)',
        default => "H-{$daysBefore} ({$daysBefore} HARI LAGI)",
    };
@endphp
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;">
        <tr>
            <td style="padding:24px 28px;background:linear-gradient(135deg,#0284c7,#06b6d4);color:#ffffff;">
                <p style="margin:0 0 6px;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;opacity:0.9;">
                    SIAPEL KOMINFO SUMUT • PENGINGAT AGENDA
                </p>
                <h1 style="margin:0;font-size:20px;line-height:1.3;">{{ $event->nama_acara }}</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:26px 28px;">
                <span style="display:inline-block;padding:5px 12px;border-radius:999px;background:#e0f2fe;color:#0369a1;font-size:11px;font-weight:700;letter-spacing:0.6px;margin-bottom:14px;">
                    {{ $badgeText }}
                </span>

                <p style="margin:0 0 14px;font-size:14px;line-height:1.6;">
                    Halo <strong>{{ $recipient->name }}</strong>,
                </p>
                <p style="margin:0 0 18px;font-size:14px;line-height:1.6;color:#334155;">
                    @if($daysBefore === 0)
                        Diingatkan bahwa <strong>hari ini ({{ $tanggalLengkap }})</strong> terdapat agenda acara/upacara <strong>{{ $event->nama_acara }}</strong>.
                    @elseif($daysBefore === 1)
                        Diingatkan bahwa <strong>besok ({{ $tanggalLengkap }})</strong> akan diadakan acara/upacara <strong>{{ $event->nama_acara }}</strong>.
                    @else
                        Diingatkan bahwa <strong>{{ $daysBefore }} hari lagi ({{ $tanggalLengkap }})</strong> akan diadakan acara/upacara <strong>{{ $event->nama_acara }}</strong>.
                    @endif
                </p>

                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:18px;">
                    <tr>
                        <td style="padding:14px 16px;font-size:13px;line-height:1.7;">
                            <div><strong>Acara:</strong> {{ $event->nama_acara }}</div>
                            <div><strong>Tanggal:</strong> {{ $tanggalLengkap }}</div>
                            <div><strong>Jam Presensi:</strong> {{ $jamMulai }} – {{ $jamSelesai }} WIB</div>
                            <div><strong>Peserta:</strong> {{ $targetLabel }}</div>
                            @if(!empty($event->keterangan))
                                <div><strong>Keterangan / Dresscode:</strong> {{ $event->keterangan }}</div>
                            @endif
                        </td>
                    </tr>
                </table>

                <p style="margin:0 0 8px;font-size:13px;color:#475569;line-height:1.5;">
                    Pastikan Anda hadir tepat waktu dan melakukan presensi melalui aplikasi SIAPEL pada rentang jam tersebut.
                </p>
                <p style="margin:18px 0 0;font-size:11px;color:#94a3b8;">
                    Email pengingat otomatis dari Sistem Informasi Absensi &amp; Presensi Elektronik (SIAPEL).
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
