<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Attendance;
use App\Models\ImportantDay;
use App\Services\FaceVerificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    /**
     * Simpan absensi baru via AJAX — validasi kamera live, face similarity & geofencing Haversine backend.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis'            => 'required|in:apel,hari_penting,harian,harian_keluar',
            'latitude'         => 'required|numeric|between:-90,90',
            'longitude'        => 'required|numeric|between:-180,180',
            'important_day_id' => 'nullable|exists:important_days,id',
        ]);

        $fotoRaw = $request->input('photo') ?? $request->input('foto');
        if (empty($fotoRaw)) {
            return response()->json([
                'success' => false,
                'message' => 'Foto selfie wajib disertakan. Pastikan izin kamera aktif saat melakukan absensi.',
            ], 422);
        }

        // ── 0. Validasi Liveness Keaktifan (Anti-Spoofing Foto Scan) ──────
        if ($request->has('liveness_verified') && !$request->boolean('liveness_verified')) {
            return response()->json([
                'success' => false,
                'message' => 'Absensi ditolak! Sistem mendeteksi foto statis atau verifikasi keaktifan wajah (kedipan mata) belum terpenuhi.',
            ], 422);
        }

        $user        = auth()->user();
        $now         = Carbon::now('Asia/Jakarta');
        $todayDate   = $now->toDateString();
        $currentTime = $now->format('H:i');
        $dayOfWeek   = $now->dayOfWeekIso; // 1=Senin … 7=Minggu

        // ── 1. Validasi Hak Akses Role ──────────────────────────────────────
        if ($request->jenis === 'harian') {
            if ($user->isPegawai()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pegawai ASN tidak memiliki akses absen harian. Absensi harian ASN dikelola secara terpisah.',
                ], 403);
            }
            if ($user->isAhliBidang()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tenaga Ahli Bidang hanya diwajibkan mengikuti presensi upacara / apel hari penting kedinasan.',
                ], 403);
            }
        }

        // ── 1b. Validasi Periode Magang / Masa Kontrak ─────────────────────
        if ($user->hasContractPeriod()) {
            $label = $user->isAhliBidang() ? 'Masa kontrak kerja' : 'Masa magang';
            if ($request->jenis !== 'hari_penting' && $user->isMagangBelumMulai()) {
                return response()->json([
                    'success' => false,
                    'message' => "{$label} Anda baru akan dimulai pada tanggal " . $user->tanggal_mulai_magang->locale('id')->translatedFormat('d F Y') . '. Anda belum dapat melakukan absensi ini.',
                ], 422);
            }
            if ($user->isMagangSelesai()) {
                return response()->json([
                    'success' => false,
                    'message' => "{$label} Anda telah berakhir pada tanggal " . $user->tanggal_selesai_magang->locale('id')->translatedFormat('d F Y') . '.',
                ], 422);
            }
        }

        // ── 2. Validasi Jadwal Real-time WIB (Backend) & Hari Libur Nasional ─────
        $todayHoliday = \App\Services\HolidayService::getHoliday($todayDate);
        $apelMulai    = AppSetting::get('apel_jam_mulai',   '07:30');
        $apelSelesai  = AppSetting::get('apel_jam_selesai', '08:00');

        if ($request->jenis === 'apel') {
            if ($todayHoliday) {
                return response()->json([
                    'success' => false,
                    'message' => "Apel Pagi hari ini ditiadakan karena bertepatan dengan Hari Libur Nasional ({$todayHoliday->nama}).",
                ], 422);
            }
            $tenggangMenit  = max(0, (int) AppSetting::get('apel_tenggang_menit', 15));
            $apelBatasAkhir = Carbon::createFromFormat('H:i', $apelSelesai, 'Asia/Jakarta')
                ->addMinutes($tenggangMenit)
                ->format('H:i');

            if ($dayOfWeek !== 1 || $currentTime < $apelMulai || $currentTime > $apelBatasAkhir) {
                $msgTenggang = $tenggangMenit > 0 ? " (toleransi terlambat hingga {$apelBatasAkhir} WIB)" : '';
                return response()->json([
                    'success' => false,
                    'message' => "Absen Apel Pagi hanya dibuka hari Senin pukul {$apelMulai}–{$apelSelesai} WIB{$msgTenggang}.",
                ], 422);
            }
        } elseif ($request->jenis === 'hari_penting') {
            if (!$request->important_day_id) {
                return response()->json(['success' => false, 'message' => 'ID Acara Hari Penting wajib disertakan.'], 422);
            }
            $hp = ImportantDay::where('id', $request->important_day_id)->whereDate('tanggal', $todayDate)->first();
            if (!$hp) {
                return response()->json(['success' => false, 'message' => 'Jadwal Hari Penting tidak ditemukan untuk hari ini.'], 422);
            }
            if ($hp->target_user === 'pegawai_saja' && !$user->isPegawai()) {
                return response()->json(['success' => false, 'message' => 'Acara ini khusus untuk Pegawai ASN.'], 403);
            }
            $hpMulai   = substr($hp->jam_mulai,   0, 5);
            $hpSelesai = substr($hp->jam_selesai, 0, 5);
            if ($currentTime < $hpMulai || $currentTime > $hpSelesai) {
                return response()->json([
                    'success' => false,
                    'message' => "Absen acara ini hanya dibuka pukul {$hpMulai}–{$hpSelesai} WIB.",
                ], 422);
            }
        } elseif ($request->jenis === 'harian') {
            if ($todayHoliday) {
                return response()->json([
                    'success' => false,
                    'message' => "Absensi harian tidak dibuka hari ini karena bertepatan dengan Hari Libur Nasional ({$todayHoliday->nama}).",
                ], 422);
            }
            if (!in_array($dayOfWeek, [1, 2, 3, 4, 5])) {
                return response()->json(['success' => false, 'message' => 'Absen harian hanya aktif hari kerja (Senin–Jumat).'], 422);
            }
            $jamMulai   = AppSetting::get('jam_absen_harian_mulai',   '08:00');
            $jamSelesai = AppSetting::get('jam_absen_harian_selesai', '09:00');
            if ($dayOfWeek === 1 && $currentTime <= $apelSelesai) {
                return response()->json([
                    'success' => false,
                    'message' => "Hari Senin, absen harian dibuka setelah Apel Pagi ({$apelSelesai} WIB).",
                ], 422);
            }
            if ($currentTime < $jamMulai || $currentTime > $jamSelesai) {
                return response()->json([
                    'success' => false,
                    'message' => "Jam absen harian: {$jamMulai}–{$jamSelesai} WIB. Saat ini di luar jam absen.",
                ], 422);
            }
        } elseif ($request->jenis === 'harian_keluar') {
            if (!$user->isPemagang()) {
                return response()->json(['success' => false, 'message' => 'Absen keluar harian khusus untuk peserta pemagang.'], 403);
            }
            if ($todayHoliday) {
                return response()->json([
                    'success' => false,
                    'message' => "Absensi keluar harian tidak dibuka hari ini karena bertepatan dengan Hari Libur Nasional ({$todayHoliday->nama}).",
                ], 422);
            }
            if (!in_array($dayOfWeek, [1, 2, 3, 4, 5])) {
                return response()->json(['success' => false, 'message' => 'Absen keluar harian hanya aktif hari kerja (Senin–Jumat).'], 422);
            }
            $sudahMasukHariIni = Attendance::where('user_id', $user->id)
                ->where('jenis', 'harian')
                ->whereDate('tanggal', $todayDate)
                ->exists();
            if (!$sudahMasukHariIni) {
                return response()->json([
                    'success' => false,
                    'message' => 'Absen keluar harian terkunci karena Anda belum melakukan Absen Masuk Harian hari ini.',
                ], 422);
            }
            $jamKeluarMulai   = AppSetting::get('jam_absen_keluar_mulai', '16:00');
            $jamKeluarSelesai = AppSetting::get('jam_absen_keluar_selesai', '17:30');
            if ($currentTime < $jamKeluarMulai || $currentTime > $jamKeluarSelesai) {
                return response()->json([
                    'success' => false,
                    'message' => "Jam absen keluar harian: {$jamKeluarMulai}–{$jamKeluarSelesai} WIB. Saat ini di luar jam absen.",
                ], 422);
            }
        }

        // ── 3. Anti-Duplikasi ──────────────────────────────────────────────
        if ($request->jenis === 'hari_penting') {
            $dup = Attendance::where('user_id', $user->id)
                ->where('jenis', 'hari_penting')
                ->where('important_day_id', $request->important_day_id)
                ->whereDate('tanggal', $todayDate);
        } else {
            $dup = Attendance::where('user_id', $user->id)
                ->where('jenis', $request->jenis)
                ->whereDate('tanggal', $todayDate);
        }

        if ($dup->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah tercatat hadir untuk jadwal absensi ini hari ini.',
            ], 422);
        }

        // ── 4. Validasi Geofencing Haversine (Backend Anti-Curang) ─────────
        $officeLat = (float) AppSetting::get('kantor_lat',     3.5952);
        $officeLng = (float) AppSetting::get('kantor_lng',    98.6722);
        $maxRadius = (float) AppSetting::get('radius_maksimal', 50);

        $jarak = $this->haversine(
            (float) $request->latitude,
            (float) $request->longitude,
            $officeLat, $officeLng
        );

        if ($jarak > $maxRadius) {
            $jarakFmt = number_format($jarak, 0, ',', '.');
            return response()->json([
                'success' => false,
                'message' => "Absensi ditolak! Anda terdeteksi {$jarakFmt}m dari kantor (batas: {$maxRadius}m). Pastikan GPS akurat dan Anda berada di area kantor Diskominfo Sumut.",
            ], 422);
        }

        // ── 5. Decode Base64 Foto Selfie ──────────────────────────────────
        $fotoData = $fotoRaw;
        $ext = 'webp';
        if (preg_match('/^data:image\/(\w+);base64,/', $fotoData, $m)) {
            $fotoData = substr($fotoData, strpos($fotoData, ',') + 1);
            $ext = in_array(strtolower($m[1]), ['webp', 'jpeg', 'jpg', 'png']) ? strtolower($m[1]) : 'webp';
        }
        $decoded = base64_decode($fotoData);
        if ($decoded === false) {
            return response()->json(['success' => false, 'message' => 'Format gambar selfie tidak valid.'], 422);
        }

        // ── 6. Verifikasi Kemiripan Wajah (Face Biometric Check) ───────────
        $minThreshold = (float) AppSetting::get('face_min_similarity', 45.0);
        $verification = FaceVerificationService::verify($user, $decoded, $minThreshold);
        if (!$verification['verified']) {
            return response()->json([
                'success'          => false,
                'message'          => $verification['message'],
                'face_mismatch'    => true,
                'similarity_score' => $verification['score'],
                'min_threshold'    => $minThreshold,
            ], 422);
        }

        // Jika user belum punya foto wajah terdaftar, daftarkan otomatis sekarang
        if ($verification['is_first'] ?? false) {
            $faceDir = 'faces/' . $user->id;
            Storage::disk('public')->makeDirectory($faceDir);
            $faceFile = $faceDir . '/face.' . $ext;
            Storage::disk('public')->put($faceFile, $decoded);
            $user->update([
                'face_photo_path'    => $faceFile,
                'face_registered_at' => $now,
            ]);
        }

        // ── 7. Simpan Foto Absensi ke Storage ──────────────────────────────
        $filename = "absensi/{$user->id}/" . $now->format('Ymd_His') . '_' . Str::random(6) . '.' . $ext;
        try {
            Storage::disk('public')->put($filename, $decoded);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan foto: ' . $e->getMessage()], 500);
        }

        // ── 8. Simpan Record ke Database ───────────────────────────────────
        try {
            $att = Attendance::create([
                'user_id'          => $user->id,
                'jenis'            => $request->jenis,
                'tanggal'          => $todayDate,
                'checked_in_at'    => $now,
                'foto_path'        => $filename,
                'latitude'         => $request->latitude,
                'longitude'        => $request->longitude,
                'jarak_meter'      => round($jarak, 2),
                'important_day_id' => $request->important_day_id,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah tercatat hadir untuk jadwal absensi ini hari ini.',
                ], 422);
            }
            throw $e;
        }

        $jenisLabel = match($request->jenis) {
            'apel'        => 'Apel Pagi',
            'harian'      => 'Absen Masuk Harian',
            'hari_penting'=> isset($hp) && $hp->nama_acara ? $hp->nama_acara : 'Hari Penting',
            default       => ucfirst($request->jenis),
        };

        $scoreInfo = isset($verification['score']) && !$verification['is_first']
            ? " · Wajah: {$verification['score']}% cocok"
            : '';

        return response()->json([
            'success'    => true,
            'message'    => "{$jenisLabel} berhasil dicatat pada " . $now->format('H:i:s') . " WIB{$scoreInfo}",
            'foto_url'   => asset('storage/' . $filename),
            'attendance' => [
                'id'            => $att->id,
                'jenis'         => $att->jenis,
                'jenis_label'   => $jenisLabel,
                'checked_in_at' => $now->format('H:i:s') . ' WIB',
                'jarak_meter'   => round($jarak, 0) . 'm',
            ],
        ]);
    }

    public function riwayat()
    {
        $user        = auth()->user();
        $attendances = Attendance::with('importantDay')
            ->where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('checked_in_at', 'desc')
            ->paginate(15);

        return view('user.riwayat', compact('user', 'attendances'));
    }

    private function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
