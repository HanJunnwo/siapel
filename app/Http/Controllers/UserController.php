<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Attendance;
use App\Models\ImportantDay;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Helper: Mendapatkan state sesi absensi aktif & absensi hari ini
     */
    private function getAttendanceState($user)
    {
        $settings    = AppSetting::asArray();
        $now         = Carbon::now('Asia/Jakarta');
        $todayDate   = $now->toDateString();
        $currentTime = $now->format('H:i');
        $dayOfWeek   = $now->dayOfWeek; // 0=Sun, 1=Mon ... 6=Sat

        $activeSchedules = [];

        // ── 1. Absen Apel Pagi (jenis = 'apel') ──────────────────────────────
        $apelMulai   = $settings['apel_jam_mulai'] ?? '07:30';
        $apelSelesai = $settings['apel_jam_selesai'] ?? '08:00';
        $isMonday    = ($dayOfWeek === 1);
        $isApelTime  = ($currentTime >= $apelMulai && $currentTime <= $apelSelesai);
        $sudahApel   = Attendance::where('user_id', $user->id)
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

        // ── 2. Absen Hari Penting (jenis = 'hari_penting') ───────────────────
        $hariPentingList = ImportantDay::whereDate('tanggal', $todayDate)->get();
        foreach ($hariPentingList as $hp) {
            if ($hp->target_user === 'pegawai_saja' && !$user->isPegawai()) {
                continue;
            }

            $hpMulai   = substr($hp->jam_mulai, 0, 5);
            $hpSelesai = substr($hp->jam_selesai, 0, 5);
            $isHpTime  = ($currentTime >= $hpMulai && $currentTime <= $hpSelesai);
            $sudahHp   = Attendance::where('user_id', $user->id)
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

        // ── 3. Absen Harian (jenis = 'harian') – KHUSUS Pemagang ─────────────
        if ($user->isPemagang()) {
            $jamHarianMulai   = $settings['jam_absen_harian_mulai'] ?? '00:01';
            $jamHarianSelesai = $settings['jam_absen_harian_selesai'] ?? '23:59';
            $isWeekday        = in_array($dayOfWeek, [1, 2, 3, 4, 5]);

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

        $canAbsenNow = collect($activeSchedules)->contains(function ($s) {
            return ($s['is_active'] ?? false) && !($s['sudah_absen'] ?? false);
        });

        $todayAttendances = Attendance::with('importantDay')
            ->where('user_id', $user->id)
            ->whereDate('tanggal', $todayDate)
            ->orderBy('checked_in_at', 'desc')
            ->get();

        return compact('settings', 'activeSchedules', 'canAbsenNow', 'todayAttendances', 'now');
    }

    /**
     * Helper: Menghitung metrik kehadiran, hari kerja efektif, hadir, alpa, dan daily log
     */
    private function calculateAttendanceMetrics($user, $filterYear = null, $filterMonth = null)
    {
        $today = Carbon::today('Asia/Jakarta');

        // Periode keseluruhan
        if ($user->isPemagang() && $user->tanggal_mulai_magang) {
            $fullStart = Carbon::parse($user->tanggal_mulai_magang)->startOfDay();
            $fullEnd   = $user->tanggal_selesai_magang ? Carbon::parse($user->tanggal_selesai_magang)->endOfDay() : $today->copy()->endOfDay();
        } else {
            $fullStart = $user->created_at ? Carbon::parse($user->created_at)->startOfDay() : $today->copy()->subMonths(1)->startOfDay();
            $fullEnd   = $today->copy()->endOfDay();
        }

        // Available filter months from fullStart to fullEnd
        $filterMonths = [];
        $periodMonths = CarbonPeriod::create($fullStart->copy()->startOfMonth(), '1 month', $fullEnd->copy()->startOfMonth());
        foreach ($periodMonths as $m) {
            $filterMonths[] = [
                'month' => $m->month,
                'year'  => $m->year,
                'value' => $m->format('Y-m'),
                'label' => $m->locale('id')->translatedFormat('F Y'),
            ];
        }

        // Range yang sedang dianalisis (jika difilter per bulan)
        if ($filterYear && $filterMonth) {
            $rangeStart = Carbon::createFromDate($filterYear, $filterMonth, 1, 'Asia/Jakarta')->startOfDay();
            if ($rangeStart->lt($fullStart)) {
                $rangeStart = $fullStart->copy();
            }
            $rangeEnd = $rangeStart->copy()->endOfMonth();
            if ($rangeEnd->gt($fullEnd)) {
                $rangeEnd = $fullEnd->copy();
            }
        } else {
            $rangeStart = $fullStart->copy();
            $rangeEnd   = $fullEnd->copy();
        }

        // Hari kerja efektif hanya sampai hari ini (hari masa depan belum dianggap alpa)
        $effectiveEnd = $rangeEnd->lt($today) ? $rangeEnd : $today;

        $workingDays = [];
        if ($rangeStart->lte($effectiveEnd)) {
            $period = CarbonPeriod::create($rangeStart, $effectiveEnd);
            foreach ($period as $date) {
                if ($date->isWeekday()) {
                    $workingDays[] = $date->format('Y-m-d');
                }
            }
        }

        // Ambil data absensi dalam rentang
        $attendances = Attendance::with('importantDay')
            ->where('user_id', $user->id)
            ->whereBetween('tanggal', [$rangeStart->format('Y-m-d'), $effectiveEnd->format('Y-m-d')])
            ->orderBy('checked_in_at', 'desc')
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->tanggal)->format('Y-m-d');
            });

        $totalHariKerja   = count($workingDays);
        $attendedDates    = $attendances->keys()->toArray();
        $attendedWeekdays = array_intersect($workingDays, $attendedDates);
        $totalHadir       = count($attendances);
        $totalAlpa        = max(0, $totalHariKerja - count($attendedWeekdays));
        $rate             = $totalHariKerja > 0 ? min(100, round((count($attendedWeekdays) / $totalHariKerja) * 100, 1)) : 100;
        $sisaHariMagang   = $user->sisaHariMagang();

        // Bangun day-by-day logs untuk timeline (tanggal terbaru di atas)
        $allLogDates = array_unique(array_merge($workingDays, $attendedDates));
        rsort($allLogDates);

        $dailyLogs = [];
        foreach ($allLogDates as $dStr) {
            $d = Carbon::parse($dStr, 'Asia/Jakarta')->locale('id');
            $hasAttendance = isset($attendances[$dStr]);
            $dailyLogs[] = [
                'date_str'    => $dStr,
                'carbon'      => $d,
                'is_today'    => $d->isToday(),
                'is_weekday'  => $d->isWeekday(),
                'status'      => $hasAttendance ? 'hadir' : 'tidak_hadir',
                'attendances' => $hasAttendance ? $attendances[$dStr] : collect(),
            ];
        }

        return [
            'fullStart'       => $fullStart,
            'fullEnd'         => $fullEnd,
            'rangeStart'      => $rangeStart,
            'rangeEnd'        => $rangeEnd,
            'filterMonths'    => $filterMonths,
            'totalHariKerja'  => $totalHariKerja,
            'totalHadir'      => $totalHadir,
            'totalAlpa'       => $totalAlpa,
            'rate'            => $rate,
            'sisaHariMagang'  => $sisaHariMagang,
            'dailyLogs'       => $dailyLogs,
        ];
    }

    /**
     * Beranda User: Pusat Informasi, Pengumuman Kedinasan & Status Hari Ini
     */
    public function dashboard()
    {
        $user  = Auth::user();
        $state = $this->getAttendanceState($user);
        $stats = $this->calculateAttendanceMetrics($user);

        // Agenda hari penting terdekat (3 agenda mendatang)
        $upcomingAgendas = ImportantDay::whereDate('tanggal', '>=', Carbon::today('Asia/Jakarta'))
            ->orderBy('tanggal', 'asc')
            ->take(3)
            ->get();

        return view('user.dashboard', array_merge($state, [
            'user'            => $user,
            'stats'           => $stats,
            'upcomingAgendas' => $upcomingAgendas,
        ]));
    }

    /**
     * Presensi Terminal Khusus: Peta Geofence, Clock & Liveness Biometrik
     */
    public function presensi()
    {
        $user  = Auth::user();
        $state = $this->getAttendanceState($user);

        return view('user.presensi', array_merge($state, [
            'user' => $user,
        ]));
    }

    /**
     * Riwayat & Rincian Presensi Standar Industri
     */
    public function riwayat(Request $request)
    {
        $user = Auth::user();

        $filterMonth = null;
        $filterYear  = null;

        if ($request->filled('periode')) {
            $parts = explode('-', $request->periode);
            if (count($parts) === 2) {
                $filterYear  = (int) $parts[0];
                $filterMonth = (int) $parts[1];
            }
        } else {
            if ($request->filled('bulan')) {
                $filterMonth = (int) $request->bulan;
            }
            if ($request->filled('tahun')) {
                $filterYear = (int) $request->tahun;
            }
        }

        $analytics = $this->calculateAttendanceMetrics($user, $filterYear, $filterMonth);

        // Paginate daily logs (15 hari per page untuk performa optimal di mobile)
        $perPage     = 15;
        $currentPage = (int) $request->get('page', 1);
        $totalLogs   = count($analytics['dailyLogs']);
        $offset      = ($currentPage - 1) * $perPage;
        $pagedLogs   = array_slice($analytics['dailyLogs'], $offset, $perPage);
        $paginator   = new LengthAwarePaginator(
            $pagedLogs,
            $totalLogs,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('user.riwayat', [
            'user'            => $user,
            'analytics'       => $analytics,
            'dailyLogs'       => $paginator,
            'filterMonth'     => $filterMonth,
            'filterYear'      => $filterYear,
            'selectedPeriode' => ($filterYear && $filterMonth) ? sprintf('%04d-%02d', $filterYear, $filterMonth) : '',
        ]);
    }

    public function profil()
    {
        $user = Auth::user();
        return view('user.profil', compact('user'));
    }

    /**
     * Update profil dan informasi akun user (koreksi data registrasi).
     */
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'bidang'   => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ];

        if ($user->isPegawai()) {
            $rules['nip'] = 'required|string|max:30|unique:users,nip,' . $user->id;
        } elseif ($user->isPemagang()) {
            $rules['nim_nisn']               = 'required|string|max:50';
            $rules['asal_sekolah']           = 'required|string|max:255';
            $rules['tanggal_mulai_magang']   = 'required|date';
            $rules['tanggal_selesai_magang'] = 'required|date|after:tanggal_mulai_magang';
        }

        $messages = [
            'nip.unique'                   => 'NIP ini telah digunakan oleh akun lain.',
            'email.unique'                 => 'Email ini telah digunakan oleh akun lain.',
            'tanggal_selesai_magang.after' => 'Tanggal selesai magang harus setelah tanggal mulai magang.',
            'password.confirmed'           => 'Konfirmasi password baru tidak cocok.',
            'password.min'                 => 'Password baru minimal harus 6 karakter.',
        ];

        $validated = $request->validate($rules, $messages);

        $data = [
            'name'   => $validated['name'],
            'email'  => $validated['email'] ?? null,
            'bidang' => $validated['bidang'],
        ];

        if ($user->isPegawai()) {
            $data['nip'] = $validated['nip'];
        } elseif ($user->isPemagang()) {
            $data['nim_nisn']               = $validated['nim_nisn'];
            $data['asal_sekolah']           = $validated['asal_sekolah'];
            $data['tanggal_mulai_magang']   = $validated['tanggal_mulai_magang'];
            $data['tanggal_selesai_magang'] = $validated['tanggal_selesai_magang'];
        }

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', 'Profil dan informasi akun Anda berhasil diperbarui.');
    }

    public function agenda()
    {
        $user         = Auth::user();
        $today        = Carbon::today('Asia/Jakarta');
        $upcomingDays = ImportantDay::whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal', 'asc')
            ->get();
        $pastDays     = ImportantDay::whereDate('tanggal', '<', $today)
            ->orderBy('tanggal', 'desc')
            ->limit(10)
            ->get();
        $settings     = AppSetting::asArray();

        return view('user.agenda', compact('user', 'upcomingDays', 'pastDays', 'settings'));
    }

    /**
     * Simpan foto wajah referensi user (face registration).
     */
    public function registerFace(Request $request)
    {
        $request->validate([
            'photo' => 'required|string',
        ]);

        $user = Auth::user();

        $base64 = $request->input('photo');
        $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $base64);
        $imageData = base64_decode($base64);

        if (!$imageData) {
            return response()->json(['success' => false, 'message' => 'Data foto tidak valid.'], 422);
        }

        // Hapus foto lama jika ada
        if ($user->face_photo_path && Storage::disk('public')->exists($user->face_photo_path)) {
            Storage::disk('public')->delete($user->face_photo_path);
        }

        $dir      = 'faces/' . $user->id;
        $filename = 'face.webp';
        Storage::disk('public')->makeDirectory($dir);
        Storage::disk('public')->put($dir . '/' . $filename, $imageData);

        $user->update([
            'face_photo_path'    => $dir . '/' . $filename,
            'face_registered_at' => Carbon::now('Asia/Jakarta'),
        ]);

        return response()->json([
            'success'   => true,
            'message'   => 'Wajah berhasil didaftarkan sebagai data biometrik Anda.',
            'face_url'  => Storage::url($dir . '/' . $filename),
        ]);
    }
}
