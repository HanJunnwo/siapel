<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Attendance;
use App\Models\ImportantDay;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Tampilkan dashboard utama absensi untuk user (Pegawai / Pemagang).
     */
    public function dashboard()
    {
        $user = auth()->user();
        $now = Carbon::now('Asia/Jakarta');
        $todayDate = $now->toDateString();
        $dayOfWeek = $now->dayOfWeekIso; // 1 = Senin, 7 = Minggu
        $currentTime = $now->format('H:i');

        // Ambil konfigurasi sistem
        $settings = [
            'kantor_lat'               => (float) AppSetting::get('kantor_lat', 3.5952),
            'kantor_lng'               => (float) AppSetting::get('kantor_lng', 98.6722),
            'radius_maksimal'          => (int) AppSetting::get('radius_maksimal', 50),
            'jam_absen_harian_mulai'   => AppSetting::get('jam_absen_harian_mulai', '08:00'),
            'jam_absen_harian_selesai' => AppSetting::get('jam_absen_harian_selesai', '09:00'),
            'apel_jam_mulai'           => AppSetting::get('apel_jam_mulai', '07:30'),
            'apel_jam_selesai'         => AppSetting::get('apel_jam_selesai', '08:00'),
        ];

        $activeSchedules = [];

        // ── 1. Absen Apel Pagi (jenis = 'apel') ──────────────────────────────
        // Berlaku untuk Pegawai dan Pemagang setiap hari Senin jam 07:30 - 08:00 WIB
        $apelMulai = $settings['apel_jam_mulai'];
        $apelSelesai = $settings['apel_jam_selesai'];
        $isMonday = ($dayOfWeek === 1);
        $isApelTime = ($currentTime >= $apelMulai && $currentTime <= $apelSelesai);
        $sudahApel = Attendance::where('user_id', $user->id)
            ->where('jenis', 'apel')
            ->whereDate('tanggal', $todayDate)
            ->exists();

        if ($isMonday) {
            $activeSchedules[] = [
                'jenis'       => 'apel',
                'label'       => 'Absen Apel Pagi',
                'jam_mulai'   => $apelMulai,
                'jam_selesai' => $apelSelesai,
                'is_active'   => $isApelTime,
                'sudah_absen' => $sudahApel,
                'deskripsi'   => 'Apel Pagi Gabungan Diskominfo Provsu (07:30 - 08:00 WIB)',
            ];
        }

        // ── 2. Absen Hari Penting (jenis = 'hari_penting') ────────────────────
        // Mengacu pada kalender acara yang dikelola Admin
        $hariPentingList = ImportantDay::whereDate('tanggal', $todayDate)->get();
        foreach ($hariPentingList as $hp) {
            // Jika target_user adalah 'pegawai_saja' dan user bukan pegawai, sembunyikan
            if ($hp->target_user === 'pegawai_saja' && !$user->isPegawai()) {
                continue;
            }

            $hpMulai = substr($hp->jam_mulai, 0, 5);
            $hpSelesai = substr($hp->jam_selesai, 0, 5);
            $isHpTime = ($currentTime >= $hpMulai && $currentTime <= $hpSelesai);
            $sudahHp = Attendance::where('user_id', $user->id)
                ->where('jenis', 'hari_penting')
                ->where('important_day_id', $hp->id)
                ->whereDate('tanggal', $todayDate)
                ->exists();

            $activeSchedules[] = [
                'jenis'            => 'hari_penting',
                'label'            => 'Hari Penting: ' . $hp->nama_acara,
                'important_day_id' => $hp->id,
                'jam_mulai'        => $hpMulai,
                'jam_selesai'      => $hpSelesai,
                'is_active'        => $isHpTime,
                'sudah_absen'      => $sudahHp,
                'deskripsi'        => $hp->keterangan ?? 'Upacara / Peringatan Hari Besar',
            ];
        }

        // ── 3. Absen Harian (jenis = 'harian') ───────────────────────────────
        // KHUSUS Pemagang saja! Pegawai TIDAK memiliki fitur absen harian
        if ($user->isPemagang()) {
            $jamHarianMulai = $settings['jam_absen_harian_mulai'];
            $jamHarianSelesai = $settings['jam_absen_harian_selesai'];
            $isWeekday = in_array($dayOfWeek, [1, 2, 3, 4, 5]);

            // Jika hari Senin, harian aktif setelah jam apel berakhir
            $isValidHarianTime = false;
            if ($isWeekday) {
                if ($dayOfWeek === 1) {
                    $isValidHarianTime = ($currentTime >= $jamHarianMulai && $currentTime <= $jamHarianSelesai && $currentTime > $apelSelesai);
                } else {
                    $isValidHarianTime = ($currentTime >= $jamHarianMulai && $currentTime <= $jamHarianSelesai);
                }
            }

            $sudahHarian = Attendance::where('user_id', $user->id)
                ->where('jenis', 'harian')
                ->whereDate('tanggal', $todayDate)
                ->exists();

            if ($isWeekday) {
                $activeSchedules[] = [
                    'jenis'       => 'harian',
                    'label'       => 'Absen Masuk Harian',
                    'jam_mulai'   => $jamHarianMulai,
                    'jam_selesai' => $jamHarianSelesai,
                    'is_active'   => $isValidHarianTime,
                    'sudah_absen' => $sudahHarian,
                    'deskripsi'   => 'Presensi harian pemagang Diskominfo Sumut',
                ];
            }
        }

        // Cek apakah ada jadwal yang sedang aktif dan belum diabsen
        $canAbsenNow = collect($activeSchedules)->contains(function ($s) {
            return ($s['is_active'] ?? false) && !($s['sudah_absen'] ?? false);
        });

        // Riwayat absensi user hari ini
        $todayAttendances = Attendance::with('importantDay')
            ->where('user_id', $user->id)
            ->whereDate('tanggal', $todayDate)
            ->orderBy('checked_in_at', 'desc')
            ->get();

        return view('user.dashboard', compact('user', 'activeSchedules', 'canAbsenNow', 'todayAttendances', 'settings'));
    }
}
