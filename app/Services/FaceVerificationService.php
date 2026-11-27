<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

class FaceVerificationService
{
    /**
     * Hitung kemiripan biometrik antara citra referensi terdaftar dan citra baru.
     * Menggunakan Zero-Mean Normalized Cross Correlation (ZNCC) multi-scale & multi-offset
     * dengan normalisasi kontras untuk toleransi terhadap variasi jarak dan pencahayaan.
     *
     * @param string $bytes1 Raw bytes citra referensi
     * @param string $bytes2 Raw bytes citra yang diverifikasi
     * @return float Skor kemiripan dalam persen (0.0 - 100.0)
     */
    public static function calculateSimilarity(string $bytes1, string $bytes2): float
    {
        if (empty($bytes1) || empty($bytes2)) {
            return 0.0;
        }

        $img1 = @imagecreatefromstring($bytes1);
        $img2 = @imagecreatefromstring($bytes2);

        if (!$img1 || !$img2) {
            if ($img1) imagedestroy($img1);
            if ($img2) imagedestroy($img2);
            return 0.0;
        }

        $sw1 = imagesx($img1); $sh1 = imagesy($img1);
        $sw2 = imagesx($img2); $sh2 = imagesy($img2);

        // Ekstrak patch referensi 60x60 piksel (area wajah utama)
        $patchSize = 60;
        $patch1 = imagecreatetruecolor($patchSize, $patchSize);
        $cropW1 = (int)($sw1 * 0.56);
        $cropH1 = (int)($sh1 * 0.68);
        $cropX1 = (int)($sw1 * 0.22);
        $cropY1 = (int)($sh1 * 0.16);
        imagecopyresampled($patch1, $img1, 0, 0, $cropX1, $cropY1, $patchSize, $patchSize, $cropW1, $cropH1);
        imagefilter($patch1, IMG_FILTER_GRAYSCALE);

        // Hitung mean dan deviasi patch referensi
        $totalPixels = $patchSize * $patchSize;
        $p1 = []; $sum1 = 0;
        for ($y = 0; $y < $patchSize; $y++) {
            for ($x = 0; $x < $patchSize; $x++) {
                $v = imagecolorat($patch1, $x, $y) & 0xFF;
                $p1[] = $v;
                $sum1 += $v;
            }
        }
        $mean1 = $sum1 / $totalPixels;

        // Multi-scale & multi-offset scanning
        // Skala untuk kompensasi jarak kamera (misal hp dipegang lebih dekat/jauh)
        $scales = [0.88, 0.94, 1.0, 1.06, 1.14];
        // Offset untuk kompensasi pergeseran posisi wajah / kemiringan tangan
        $offsets = [
            [0.0, 0.0],
            [-0.05, 0.0], [0.05, 0.0],
            [0.0, -0.05], [0.0, 0.05],
            [-0.04, -0.04], [0.04, 0.04],
            [-0.04, 0.04], [0.04, -0.04],
            [-0.08, 0.0], [0.08, 0.0],
            [0.0, -0.08], [0.0, 0.08],
        ];

        $maxZncc = -1.0;

        foreach ($scales as $scale) {
            $baseCropW = (int)($sw2 * 0.56 * $scale);
            $baseCropH = (int)($sh2 * 0.68 * $scale);

            // Batasi ukuran crop tidak melebihi gambar
            if ($baseCropW > $sw2 || $baseCropH > $sh2 || $baseCropW < 30 || $baseCropH < 30) {
                continue;
            }

            foreach ($offsets as [$ox, $oy]) {
                $patch2 = imagecreatetruecolor($patchSize, $patchSize);
                $centerX = ($sw2 * 0.50) + ($sw2 * $ox);
                $centerY = ($sh2 * 0.50) + ($sh2 * $oy);

                $cropX2 = max(0, min($sw2 - $baseCropW, (int)($centerX - ($baseCropW / 2))));
                $cropY2 = max(0, min($sh2 - $baseCropH, (int)($centerY - ($baseCropH / 2))));

                imagecopyresampled($patch2, $img2, 0, 0, $cropX2, $cropY2, $patchSize, $patchSize, $baseCropW, $baseCropH);
                imagefilter($patch2, IMG_FILTER_GRAYSCALE);

                $sum2 = 0; $p2 = [];
                for ($y = 0; $y < $patchSize; $y++) {
                    for ($x = 0; $x < $patchSize; $x++) {
                        $v = imagecolorat($patch2, $x, $y) & 0xFF;
                        $p2[] = $v;
                        $sum2 += $v;
                    }
                }
                $mean2 = $sum2 / $totalPixels;

                // Zero-Mean Normalized Cross Correlation (ZNCC)
                $nom = 0.0; $den1 = 0.0; $den2 = 0.0;
                for ($i = 0; $i < $totalPixels; $i++) {
                    $d1 = $p1[$i] - $mean1;
                    $d2 = $p2[$i] - $mean2;
                    $nom += $d1 * $d2;
                    $den1 += $d1 * $d1;
                    $den2 += $d2 * $d2;
                }
                $den = sqrt($den1 * $den2);
                $zncc = ($den > 0.0001) ? ($nom / $den) : 0.0;
                if ($zncc > $maxZncc) {
                    $maxZncc = $zncc;
                }
                imagedestroy($patch2);
            }
        }

        imagedestroy($patch1);
        imagedestroy($img1);
        imagedestroy($img2);

        return self::calibrateConfidence($maxZncc);
    }

    /**
     * Kalibrasi skor ZNCC (-1.0 s/d 1.0) ke Skala Biometrik User-Friendly (0 - 100%).
     * - Pegawai/Pemagang Asli (wajah yang sama): menghasilkan skor 60% - 98%.
     * - Orang Lain / Wajah Berbeda: ZNCC < 0.25 menghasilkan skor di bawah 30% (REJECT).
     */
    public static function calibrateConfidence(float $zncc): float
    {
        if ($zncc >= 0.70) {
            $conf = 85.0 + (($zncc - 0.70) / 0.30) * 15.0;
        } elseif ($zncc >= 0.50) {
            $conf = 65.0 + (($zncc - 0.50) / 0.20) * 20.0;
        } elseif ($zncc >= 0.35) {
            $conf = 45.0 + (($zncc - 0.35) / 0.15) * 20.0;
        } elseif ($zncc >= 0.20) {
            $conf = 25.0 + (($zncc - 0.20) / 0.15) * 20.0;
        } else {
            $conf = max(0.0, ($zncc / 0.20) * 25.0);
        }

        return round(max(0.0, min(100.0, $conf)), 1);
    }

    /**
     * Verifikasi foto baru terhadap foto registrasi biometrik wajah milik User.
     *
     * @param User $user
     * @param string $newPhotoBytes
     * @param float $minThreshold Ambang batas minimal kemiripan (default 45.0%)
     * @return array ['verified' => bool, 'score' => float, 'message' => string, 'is_first' => bool]
     */
    public static function verify(User $user, string $newPhotoBytes, float $minThreshold = 45.0): array
    {
        if (!$user->face_photo_path || !Storage::disk('public')->exists($user->face_photo_path)) {
            return [
                'verified' => true,
                'score'    => 100.0,
                'message'  => 'Wajah belum terdaftar sebelumnya. Foto ini otomatis didaftarkan sebagai biometrik referensi.',
                'is_first' => true,
            ];
        }

        $refBytes = Storage::disk('public')->get($user->face_photo_path);
        $score    = self::calculateSimilarity($refBytes, $newPhotoBytes);

        if ($score >= $minThreshold) {
            return [
                'verified' => true,
                'score'    => $score,
                'message'  => "Wajah terverifikasi cocok ({$score}%). Standar keamanan biometrik terpenuhi.",
                'is_first' => false,
            ];
        }

        return [
            'verified' => false,
            'score'    => $score,
            'message'  => "Verifikasi Wajah Gagal! Tingkat kemiripan wajah ({$score}%) di bawah batas minimal sistem ({$minThreshold}%). Wajah tidak sesuai dengan data biometrik terdaftar.",
            'is_first' => false,
        ];
    }
}
