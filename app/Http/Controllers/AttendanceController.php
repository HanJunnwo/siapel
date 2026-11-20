<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Attendance;
use App\Models\ImportantDay;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    /**
     * Simpan absensi baru via AJAX dengan validasi kamera live & geofencing Haversine backend.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis'            => 'required|in:apel,hari_penting,harian',
            'latitude'         => 'required|numeric|between:-90,90',
            'longitude'        => 'required|numeric|between:-180,180',
            'foto'             => 'required|string',
            'important_day_id' => 'nullable|exists:important_days,id',
        ]);

        $user = auth()->user();
        $now = Carbon::now('Asia/Jakarta');
        $todayDate = $now->toDateString();
        $currentTime = $now->format('H:i');
        $dayOfWeek = $now->dayOfWeekIso; // 1 = Senin

        // 1. Validasi Hak Akses Role
        if ($request->jenis === 'harian' && $user->isPegawai()) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai ASN tidak memiliki akses absen harian di sistem ini (absensi ASN dikelola terpisah).',
            ], 403);
        }

        // 2. Validasi Jadwal Real-time WIB di Sisi Backend
        $apelMulai = AppSetting::get('apel_jam_mulai', '07:30');
        $apelSelesai = AppSetting::get('apel_jam_selesai', '08:00');

        if ($request->jenis === 'apel') {
            if ($dayOfWeek !== 1 || $currentTime < $apelMulai || $currentTime > $apelSelesai) {
                return response()->json([
                    'success' => false,
                    'message' => "Absen Apel Pagi hanya dibuka pada hari Senin pukul {$apelMulai} - {$apelSelesai} WIB.",
                ], 422);
            }
        } elseif ($request->jenis === 'hari_penting') {
            if (!$request->important_day_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID Acara Hari Penting wajib disertakan.',
                ], 422);
            }

            $hariPenting = ImportantDay::where('id', $request->important_day_id)
                ->whereDate('tanggal', $todayDate)
                ->first();

            if (!$hariPenting) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jadwal Hari Penting tidak ditemukan untuk hari ini.',
                ], 422);
            }

            if ($hariPenting->target_user === 'pegawai_saja' && !$user->isPegawai()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Absensi acara ini khusus untuk Pegawai ASN.',
                ], 403);
            }

            $hpMulai = substr($hariPenting->jam_mulai, 0, 5);
            $hpSelesai = substr($hariPenting->jam_selesai, 0, 5);
            if ($currentTime < $hpMulai || $currentTime > $hpSelesai) {
                return response()->json([
                    'success' => false,
                    'message' => "Absen acara ini hanya dibuka pukul {$hpMulai} - {$hpSelesai} WIB.",
                ], 422);
            }
        } elseif ($request->jenis === 'harian') {
            $isWeekday = in_array($dayOfWeek, [1, 2, 3, 4, 5]);
            $jamHarianMulai = AppSetting::get('jam_absen_harian_mulai', '08:00');
            $jamHarianSelesai = AppSetting::get('jam_absen_harian_selesai', '09:00');

            if (!$isWeekday) {
                return response()->json([
                    'success' => false,
                    'message' => 'Absen harian hanya aktif pada hari kerja (Senin - Jumat).',
                ], 422);
            }

            if ($dayOfWeek === 1 && $currentTime <= $apelSelesai) {
                return response()->json([
                    'success' => false,
                    'message' => "Pada hari Senin, absen harian dibuka setelah Apel Pagi ({$apelSelesai} WIB).",
                ], 422);
            }

            if ($currentTime < $jamHarianMulai || $currentTime > $jamHarianSelesai) {
                return response()->json([
                    'success' => false,
                    'message' => "Jam absen harian dibuka pukul {$jamHarianMulai} - {$jamHarianSelesai} WIB.",
                ], 422);
            }
        }

        // 3. Validasi Anti-Duplikasi Hari yang Sama
        $cekQuery = Attendance::where('user_id', $user->id)
            ->where('jenis', $request->jenis)
            ->whereDate('tanggal', $todayDate);

        if ($request->jenis === 'hari_penting') {
            $cekQuery->where('important_day_id', $request->important_day_id);
        }

        if ($cekQuery->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi untuk jadwal ini hari ini.',
            ], 422);
        }

        // 4. Validasi Geofencing Backend (Rumus Haversine Anti-Curang)
        $officeLat = (float) AppSetting::get('kantor_lat', 3.5952);
        $officeLng = (float) AppSetting::get('kantor_lng', 98.6722);
        $maxRadius = (float) AppSetting::get('radius_maksimal', 50);

        $jarak = $this->haversineDistance(
            (float) $request->latitude,
            (float) $request->longitude,
            $officeLat,
            $officeLng
        );

        if ($jarak > $maxRadius) {
            $jarakDisplay = number_format($jarak, 1, ',', '.');
            return response()->json([
                'success' => false,
                'message' => "Gagal Absen! Anda terdeteksi berada di luar radius kantor ({$jarakDisplay}m dari kantor, batas maksimal {$maxRadius}m). Pastikan GPS akurat dan Anda berada di area Dinas Kominfo Sumut.",
            ], 422);
        }

        // 5. Proses Simpan Foto Selfie Live (Base64 WebP/JPEG)
        $fotoPath = null;
        try {
            $fotoData = $request->foto;
            // Bersihkan data URL prefix jika ada
            if (preg_match('/^data:image\/(\w+);base64,/', $fotoData, $type)) {
                $fotoData = substr($fotoData, strpos($fotoData, ',') + 1);
                $ext = strtolower($type[1]);
                if (!in_array($ext, ['webp', 'jpeg', 'jpg', 'png'])) {
                    $ext = 'webp';
                }
            } else {
                $ext = 'webp';
            }

            $decoded = base64_decode($fotoData);
            if ($decoded === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format gambar tidak valid atau gagal didekode.',
                ], 422);
            }

            $filename = "absensi/{$user->id}/" . $now->format('Ymd_His') . '_' . Str::random(8) . '.' . $ext;
            Storage::disk('public')->put($filename, $decoded);
            $fotoPath = $filename;
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan foto selfie: ' . $e->getMessage(),
            ], 500);
        }

        // 6. Simpan Record ke Database
        $attendance = Attendance::create([
            'user_id'          => $user->id,
            'jenis'            => $request->jenis,
            'tanggal'          => $todayDate,
            'checked_in_at'    => $now,
            'foto_path'        => $fotoPath,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'jarak_meter'      => round($jarak, 2),
            'important_day_id' => $request->important_day_id,
        ]);

        return response()->json([
            'success'    => true,
            'message'    => 'Presensi berhasil dicatat! Data Anda telah terverifikasi.',
            'attendance' => [
                'id'            => $attendance->id,
                'jenis'         => $attendance->jenis,
                'checked_in_at' => $attendance->checked_in_at->format('H:i') . ' WIB',
                'jarak_meter'   => round($jarak, 0) . 'm',
            ],
        ]);
    }

    /**
     * Tampilkan riwayat absensi user.
     */
    public function riwayat()
    {
        $user = auth()->user();
        $attendances = Attendance::with('importantDay')
            ->where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('checked_in_at', 'desc')
            ->paginate(15);

        return view('user.riwayat', compact('user', 'attendances'));
    }

    /**
     * Hitung jarak dua titik koordinat GPS menggunakan Rumus Haversine (hasil dalam meter).
     */
    private function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // Radius bumi dalam meter

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
