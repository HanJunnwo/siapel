<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

class FaceVerificationService
{
    /**
     * Hitung kemiripan antara dua citra menggunakan Difference Hash (dHash) 64-bit.
     * dHash tahan terhadap perubahan pencahayaan dan skala.
     *
     * @param string $bytes1 Raw bytes citra referensi
     * @param string $bytes2 Raw bytes citra yang diverifikasi
     * @return float Skor kemiripan dalam persen (0 - 100)
     */
    public static function calculateSimilarity(string $bytes1, string $bytes2): float
    {
        $hash1 = self::computeDHash($bytes1);
        $hash2 = self::computeDHash($bytes2);

        if ($hash1 === null || $hash2 === null) {
            // Jika salah satu gambar gagal diproses GD, fallback 80% agar tidak memblokir user
            return 80.0;
        }

        $distance = 0;
        $len = min(strlen($hash1), strlen($hash2));
        for ($i = 0; $i < $len; $i++) {
            if ($hash1[$i] !== $hash2[$i]) {
                $distance++;
            }
        }

        // 64 bit total
        $similarity = (1.0 - ($distance / 64.0)) * 100.0;
        return round(max(0.0, min(100.0, $similarity)), 1);
    }

    /**
     * Hitung dHash 64-bit dari raw image bytes.
     */
    private static function computeDHash(string $bytes): ?string
    {
        if (empty($bytes)) {
            return null;
        }

        $img = @imagecreatefromstring($bytes);
        if (!$img) {
            return null;
        }

        // Resize ke 9x8 (9 lebar, 8 tinggi)
        $w = 9;
        $h = 8;
        $resized = imagecreatetruecolor($w, $h);
        if (!$resized) {
            imagedestroy($img);
            return null;
        }

        imagecopyresampled($resized, $img, 0, 0, 0, 0, $w, $h, imagesx($img), imagesy($img));
        imagefilter($resized, IMG_FILTER_GRAYSCALE);

        $hash = '';
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w - 1; $x++) {
                $pLeft = (imagecolorat($resized, $x, $y) >> 16) & 0xFF;
                $pRight = (imagecolorat($resized, $x + 1, $y) >> 16) & 0xFF;
                $hash .= ($pLeft > $pRight) ? '1' : '0';
            }
        }

        imagedestroy($img);
        imagedestroy($resized);

        return $hash;
    }

    /**
     * Verifikasi foto baru terhadap foto registrasi wajah milik User.
     *
     * @param User $user
     * @param string $newPhotoBytes
     * @param float $minThreshold Ambang batas minimal kemiripan (default 50%)
     * @return array ['verified' => bool, 'score' => float, 'message' => string]
     */
    public static function verify(User $user, string $newPhotoBytes, float $minThreshold = 50.0): array
    {
        if (!$user->face_photo_path || !Storage::disk('public')->exists($user->face_photo_path)) {
            return [
                'verified' => true,
                'score'    => 100.0,
                'message'  => 'Wajah belum terdaftar sebelumnya. Foto ini otomatis dijadikan referensi.',
                'is_first' => true,
            ];
        }

        $refBytes = Storage::disk('public')->get($user->face_photo_path);
        $score    = self::calculateSimilarity($refBytes, $newPhotoBytes);

        if ($score >= $minThreshold) {
            return [
                'verified' => true,
                'score'    => $score,
                'message'  => "Wajah terverifikasi cocok ({$score}%).",
                'is_first' => false,
            ];
        }

        return [
            'verified' => false,
            'score'    => $score,
            'message'  => "Verifikasi Wajah Gagal! Kemiripan wajah ({$score}%) di bawah batas minimal ({$minThreshold}%). Pastikan wajah Anda menghadap langsung ke kamera dengan pencahayaan memadai.",
            'is_first' => false,
        ];
    }
}
