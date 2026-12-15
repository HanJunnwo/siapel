<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OtpService
{
    /**
     * Format nomor HP Indonesia ke format internasional (62xxx) untuk gateway WA/SMS.
     */
    public function formatInternational(string $digits): string
    {
        $clean = preg_replace('/\D+/', '', $digits) ?? '';

        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }

        if (str_starts_with($clean, '8')) {
            return '62' . $clean;
        }

        return $clean;
    }

    /**
     * Kirim kode OTP ke WhatsApp / SMS sesuai driver di config/services.php.
     *
     * @return array{sent: bool, configured: bool, error?: string}
     */
    public function send(string $noHp, string $otp): array
    {
        $driver = strtolower((string) config('services.otp.driver', 'fonnte'));
        $intlPhone = $this->formatInternational($noHp);
        $message = "Kode OTP registrasi SIAPEL Kominfo Sumut Anda: {$otp}. Berlaku 5 menit. Jangan bagikan kode ini kepada siapa pun.";

        try {
            return match ($driver) {
                'twilio' => $this->sendViaTwilio($intlPhone, $message),
                'wablas' => $this->sendViaWablas($intlPhone, $message),
                'generic' => $this->sendViaGeneric($intlPhone, $message, $otp),
                default => $this->sendViaFonnte($intlPhone, $message),
            };
        } catch (\Throwable $e) {
            Log::warning("Gagal mengirim OTP via {$driver} ke {$intlPhone}: " . $e->getMessage());

            return [
                'sent' => false,
                'configured' => true,
                'error' => 'Gagal menghubungi server gateway WhatsApp/SMS. Silakan coba lagi.',
            ];
        }
    }

    private function sendViaFonnte(string $intlPhone, string $message): array
    {
        $url = (string) config('services.otp.url', 'https://api.fonnte.com/send');
        $token = trim((string) config('services.otp.token', ''));

        if ($url === '' || $token === '') {
            return $this->notConfiguredResult('OTP_GATEWAY_TOKEN');
        }

        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->asForm()->timeout(12)->post($url, [
            'target' => $intlPhone,
            'message' => $message,
            'countryCode' => '62',
        ]);

        $body = $response->json();
        $ok = $response->successful() && (bool) ($body['status'] ?? false);

        if (!$ok) {
            $reason = is_array($body) ? ($body['reason'] ?? $body['detail'] ?? 'Gateway menolak pengiriman pesan.') : 'Gateway WhatsApp tidak merespons dengan benar.';
            Log::warning("Fonnte gagal mengirim OTP ke {$intlPhone}: {$reason}");

            return [
                'sent' => false,
                'configured' => true,
                'error' => 'Gagal mengirim OTP ke WhatsApp: ' . $reason,
            ];
        }

        return ['sent' => true, 'configured' => true];
    }

    private function sendViaWablas(string $intlPhone, string $message): array
    {
        $url = trim((string) config('services.otp.url', ''));
        $token = trim((string) config('services.otp.token', ''));

        if ($url === '' || $token === '') {
            return $this->notConfiguredResult('OTP_GATEWAY_URL dan OTP_GATEWAY_TOKEN');
        }

        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->asForm()->timeout(12)->post($url, [
            'phone' => $intlPhone,
            'message' => $message,
        ]);

        $body = $response->json();
        $ok = $response->successful() && (bool) ($body['status'] ?? false);

        if (!$ok) {
            $reason = is_array($body) ? ($body['message'] ?? 'Gateway Wablas menolak permintaan.') : 'Gateway Wablas gagal merespons.';
            Log::warning("Wablas gagal mengirim OTP ke {$intlPhone}: {$reason}");

            return [
                'sent' => false,
                'configured' => true,
                'error' => 'Gagal mengirim OTP ke WhatsApp: ' . $reason,
            ];
        }

        return ['sent' => true, 'configured' => true];
    }

    private function sendViaTwilio(string $intlPhone, string $message): array
    {
        $sid = trim((string) config('services.otp.twilio_sid', ''));
        $token = trim((string) config('services.otp.twilio_token', ''));
        $from = trim((string) config('services.otp.twilio_from', ''));

        if ($sid === '' || $token === '' || $from === '') {
            return $this->notConfiguredResult('TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN, dan TWILIO_FROM');
        }

        $to = str_starts_with($from, 'whatsapp:') ? "whatsapp:+{$intlPhone}" : "+{$intlPhone}";

        $response = Http::withBasicAuth($sid, $token)
            ->asForm()
            ->timeout(12)
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'From' => $from,
                'To' => $to,
                'Body' => $message,
            ]);

        if (!$response->successful()) {
            $body = $response->json();
            $reason = is_array($body) ? ($body['message'] ?? 'Twilio menolak permintaan.') : 'Twilio gagal merespons.';
            Log::warning("Twilio gagal mengirim OTP ke {$to}: {$reason}");

            return [
                'sent' => false,
                'configured' => true,
                'error' => 'Gagal mengirim OTP via SMS/WhatsApp: ' . $reason,
            ];
        }

        return ['sent' => true, 'configured' => true];
    }

    private function sendViaGeneric(string $intlPhone, string $message, string $otp): array
    {
        $url = trim((string) config('services.otp.url', ''));
        $token = trim((string) config('services.otp.token', ''));

        if ($url === '') {
            return $this->notConfiguredResult('OTP_GATEWAY_URL');
        }

        $headers = $token !== '' ? ['Authorization' => $token] : [];
        $response = Http::withHeaders($headers)->timeout(12)->post($url, [
            'target' => $intlPhone,
            'phone' => $intlPhone,
            'message' => $message,
            'otp' => $otp,
        ]);

        if (!$response->successful()) {
            Log::warning("Generic OTP gateway gagal ({$response->status()}) ke {$intlPhone}");

            return [
                'sent' => false,
                'configured' => true,
                'error' => 'Gateway OTP gagal mengirim pesan (HTTP ' . $response->status() . ').',
            ];
        }

        return ['sent' => true, 'configured' => true];
    }

    private function notConfiguredResult(string $keys): array
    {
        return [
            'sent' => false,
            'configured' => false,
            'error' => "Gateway SMS/WhatsApp belum dikonfigurasi. Atur {$keys} di file .env terlebih dahulu.",
        ];
    }
}
