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

        $todayHoliday = \App\Services\HolidayService::getHoliday($todayDate);

        if ($isMonday) {
            if ($todayHoliday) {
                $activeSchedules[] = [
                    'jenis'        => 'apel',
                    'label'        => 'Apel Pagi: Libur (' . $todayHoliday->nama . ')',
                    'jam_mulai'    => '-',
                    'jam_selesai'  => '-',
                    'is_active'    => false,
                    'is_holiday'   => true,
                    'holiday_name' => $todayHoliday->nama,
                    'sudah_absen'  => false,
                    'deskripsi'    => 'Apel pagi ditiadakan bertepatan dengan Hari Libur Resmi (' . $todayHoliday->nama . ').',
                ];
            } else {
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
                if ($todayHoliday) {
                    $activeSchedules[] = [
                        'jenis'        => 'harian',
                        'label'        => 'Libur: ' . $todayHoliday->nama,
                        'jam_mulai'    => '-',
                        'jam_selesai'  => '-',
                        'is_active'    => false,
                        'is_holiday'   => true,
                        'holiday_name' => $todayHoliday->nama,
                        'sudah_absen'  => false,
                        'deskripsi'    => 'Presensi harian libur bertepatan dengan Hari Libur Nasional (' . $todayHoliday->nama . ').',
                    ];
                } else {
                    $activeSchedules[] = [
                        'jenis'       => 'harian',
                        'label'       => 'Absen Masuk Harian',
                        'jam_mulai'   => $jamHarianMulai,
                        'jam_selesai' => $jamHarianSelesai,
                        'is_active'   => $isValidHarianTime,
                        'sudah_absen' => $sudahHarian,
                        'deskripsi'   => 'Presensi harian pemagang Diskominfo Sumut',
                    ];

                    // Absen Keluar Harian (terkunci jika belum absen masuk harian)
                    $jamKeluarMulai   = $settings['jam_absen_keluar_mulai'] ?? '16:00';
                    $jamKeluarSelesai = $settings['jam_absen_keluar_selesai'] ?? '17:30';
                    $isValidKeluarTime = ($currentTime >= $jamKeluarMulai && $currentTime <= $jamKeluarSelesai);
                    $sudahKeluar = Attendance::where('user_id', $user->id)
                        ->where('jenis', 'harian_keluar')
                        ->whereDate('tanggal', $todayDate)
                        ->exists();

                    $activeSchedules[] = [
                        'jenis'       => 'harian_keluar',
                        'label'       => 'Absen Keluar Harian',
                        'jam_mulai'   => $jamKeluarMulai,
                        'jam_selesai' => $jamKeluarSelesai,
                        'is_active'   => $sudahHarian && $isValidKeluarTime,
                        'sudah_absen' => $sudahKeluar,
                        'is_locked_no_masuk' => !$sudahHarian,
                        'deskripsi'   => $sudahHarian
                            ? 'Presensi keluar harian pemagang Diskominfo Sumut'
                            : 'Terkunci — Anda belum melakukan Absen Masuk Harian hari ini',
                    ];
                }
            }
        }

        $isMagangBelumMulai = $user->isMagangBelumMulai();
        $isMagangSelesai    = $user->isMagangSelesai();

        if ($user->isPemagang()) {
            if ($isMagangBelumMulai) {
                // Kunci sesi absen harian jika masa magang belum dimulai
                $activeSchedules = array_map(function ($s) {
                    if ($s['jenis'] === 'harian') {
                        $s['is_active'] = false;
                    }
                    return $s;
                }, $activeSchedules);
            } elseif ($isMagangSelesai) {
                // Kunci semua sesi presensi jika masa magang telah berakhir
                $activeSchedules = array_map(function ($s) {
                    $s['is_active'] = false;
                    return $s;
                }, $activeSchedules);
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

        return compact('settings', 'activeSchedules', 'canAbsenNow', 'todayAttendances', 'now', 'isMagangBelumMulai', 'isMagangSelesai', 'todayHoliday');
    }

    /**
     * Helper: Menghitung metrik kehadiran, hari kerja efektif, hadir, alpa, dan daily log
     */
    public function calculateAttendanceMetrics($user, $filterYear = null, $filterMonth = null)
    {
        $today       = Carbon::today('Asia/Jakarta');
        $now         = Carbon::now('Asia/Jakarta');
        $currentTime = $now->format('H:i');

        // Periode keseluruhan
        if ($user->hasContractPeriod() && $user->tanggal_mulai_magang) {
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

        // Hari kerja efektif hanya sampai hari ini (hari masa depan belum dianalisis)
        $effectiveEnd = $rangeEnd->lt($today) ? $rangeEnd : $today;

        // Ambil pengaturan jadwal absensi
        $settings         = AppSetting::asArray();
        $apelSelesai      = $settings['apel_jam_selesai'] ?? '08:00';
        $jamHarianSelesai = $settings['jam_absen_harian_selesai'] ?? '23:59';

        // Ambil data Hari Penting dalam rentang
        $importantDaysInRange = ImportantDay::whereBetween('tanggal', [$rangeStart->format('Y-m-d'), $effectiveEnd->format('Y-m-d')])
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->tanggal)->format('Y-m-d');
            });

        // Ambil data absensi user dalam rentang
        $attendances = Attendance::with('importantDay')
            ->where('user_id', $user->id)
            ->whereBetween('tanggal', [$rangeStart->format('Y-m-d'), $effectiveEnd->format('Y-m-d')])
            ->orderBy('checked_in_at', 'desc')
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->tanggal)->format('Y-m-d');
            });

        $workingDays = [];
        $dailyLogs   = [];
        $totalAlpa   = 0;
        $totalHadir  = 0;

        if ($rangeStart->lte($effectiveEnd)) {
            $period = CarbonPeriod::create($rangeStart, $effectiveEnd);
            foreach ($period as $date) {
                $dStr      = $date->format('Y-m-d');
                $d         = $date->copy()->locale('id');
                $isToday   = $date->isToday();
                $isWeekday = $date->isWeekday();
                $isMonday  = ($date->dayOfWeek === 1);

                $holiday   = \App\Services\HolidayService::getHoliday($dStr);
                $isHoliday = !empty($holiday);

                // Ambil semua absensi user pada tanggal ini
                $dayAttendances = $attendances->get($dStr, collect());
                $sessionsToday  = [];

                // 1. Cek Hari Libur Resmi
                if ($isHoliday && ($isWeekday || $isMonday)) {
                    if ($dayAttendances->isNotEmpty()) {
                        foreach ($dayAttendances as $att) {
                            $sessionsToday[] = [
                                'type'         => $att->jenis,
                                'title'        => match($att->jenis) {
                                    'apel'         => 'Apel Pagi Gabungan',
                                    'harian'       => 'Presensi Masuk Harian',
                                    'hari_penting' => 'Hari Penting: ' . ($att->importantDay?->nama_acara ?? 'Upacara / Acara'),
                                    default        => ucfirst($att->jenis),
                                },
                                'desc'         => 'Presensi tercatat pada hari libur',
                                'deadline'     => null,
                                'att'          => $att,
                                'is_holiday'   => true,
                                'holiday_name' => $holiday->nama,
                            ];
                        }
                    } else {
                        $sessionsToday[] = [
                            'type'         => 'libur',
                            'title'        => 'Libur Resmi',
                            'desc'         => 'Libur Nasional: ' . $holiday->nama,
                            'deadline'     => null,
                            'att'          => null,
                            'is_holiday'   => true,
                            'holiday_name' => $holiday->nama,
                        ];
                    }
                } else {
                    // BUKAN HARI LIBUR RESMI
                    // Sesi A: Apel Pagi Gabungan (Setiap Hari Senin)
                    // Wajib untuk SEMUA peran (Pemagang, Pegawai ASN, dan Ahli Bidang)
                    if ($isMonday) {
                        $isEligibleApel = true;
                        if ($user->hasContractPeriod()) {
                            if ($user->tanggal_mulai_magang && $date->lt(Carbon::parse($user->tanggal_mulai_magang)->startOfDay())) {
                                $isEligibleApel = false;
                            }
                            if ($user->tanggal_selesai_magang && $date->gt(Carbon::parse($user->tanggal_selesai_magang)->endOfDay())) {
                                $isEligibleApel = false;
                            }
                        }

                        if ($isEligibleApel) {
                            $attApel = $dayAttendances->firstWhere('jenis', 'apel');
                            $sessionsToday[] = [
                                'type'         => 'apel',
                                'title'        => 'Apel Pagi Gabungan',
                                'desc'         => 'Apel Pagi Gabungan Diskominfo Provsu',
                                'deadline'     => $apelSelesai,
                                'att'          => $attApel,
                                'is_holiday'   => false,
                                'holiday_name' => null,
                            ];
                        }
                    }

                    // Sesi B: Hari Penting (Acara / Upacara)
                    if (isset($importantDaysInRange[$dStr])) {
                        foreach ($importantDaysInRange[$dStr] as $hp) {
                            if ($hp->target_user === 'pegawai_saja' && !$user->isPegawai()) {
                                continue;
                            }
                            $isEligibleHp = true;
                            if ($user->hasContractPeriod()) {
                                if ($user->tanggal_mulai_magang && $date->lt(Carbon::parse($user->tanggal_mulai_magang)->startOfDay())) {
                                    $isEligibleHp = false;
                                }
                                if ($user->tanggal_selesai_magang && $date->gt(Carbon::parse($user->tanggal_selesai_magang)->endOfDay())) {
                                    $isEligibleHp = false;
                                }
                            }

                            if ($isEligibleHp) {
                                $hpDeadline = substr($hp->jam_selesai, 0, 5);
                                $attHp = $dayAttendances->first(function ($a) use ($hp) {
                                    return $a->jenis === 'hari_penting' && (int)$a->important_day_id === (int)$hp->id;
                                }) ?? $dayAttendances->firstWhere('jenis', 'hari_penting');

                                $sessionsToday[] = [
                                    'type'         => 'hari_penting',
                                    'title'        => 'Hari Penting: ' . $hp->nama_acara,
                                    'desc'         => $hp->nama_acara,
                                    'deadline'     => $hpDeadline,
                                    'att'          => $attHp,
                                    'is_holiday'   => false,
                                    'holiday_name' => null,
                                ];
                            }
                        }
                    }

                    // Sesi C: Presensi Masuk Harian (Senin - Jumat)
                    // KHUSUS Pemagang
                    if ($user->isPemagang() && $isWeekday) {
                        $isEligibleHarian = true;
                        if ($user->tanggal_mulai_magang && $date->lt(Carbon::parse($user->tanggal_mulai_magang)->startOfDay())) {
                            $isEligibleHarian = false;
                        }
                        if ($user->tanggal_selesai_magang && $date->gt(Carbon::parse($user->tanggal_selesai_magang)->endOfDay())) {
                            $isEligibleHarian = false;
                        }

                        if ($isEligibleHarian) {
                            $attHarian = $dayAttendances->firstWhere('jenis', 'harian');
                            $sessionsToday[] = [
                                'type'         => 'harian',
                                'title'        => 'Presensi Masuk Harian',
                                'desc'         => 'Absen Masuk Harian Pemagang',
                                'deadline'     => $jamHarianSelesai,
                                'att'          => $attHarian,
                                'is_holiday'   => false,
                                'holiday_name' => null,
                            ];
                        }
                    }

                    // Sesi D: Attendance ad-hoc yang belum masuk di sessionsToday
                    foreach ($dayAttendances as $att) {
                        $alreadyIncluded = false;
                        foreach ($sessionsToday as $st) {
                            if (isset($st['att']) && $st['att'] && $st['att']->id === $att->id) {
                                $alreadyIncluded = true;
                                break;
                            }
                        }
                        if (!$alreadyIncluded) {
                            $sessionsToday[] = [
                                'type'         => $att->jenis,
                                'title'        => match($att->jenis) {
                                    'apel'         => 'Apel Pagi Gabungan',
                                    'harian'       => 'Presensi Masuk Harian',
                                    'hari_penting' => 'Hari Penting: ' . ($att->importantDay?->nama_acara ?? 'Upacara / Acara'),
                                    default        => ucfirst($att->jenis),
                                },
                                'desc'         => 'Presensi Tambahan',
                                'deadline'     => null,
                                'att'          => $att,
                                'is_holiday'   => false,
                                'holiday_name' => null,
                            ];
                        }
                    }
                }

                // Jika hari ini tidak ada agenda sama sekali
                if ($isToday && empty($sessionsToday)) {
                    $sessionsToday[] = [
                        'type'         => 'tidak_ada_jadwal',
                        'title'        => 'Tidak Ada Agenda',
                        'desc'         => 'Tidak ada agenda apel atau upacara pada hari ini',
                        'deadline'     => null,
                        'att'          => null,
                        'is_holiday'   => false,
                        'holiday_name' => null,
                    ];
                }

                // Evaluasi status setiap sesi
                foreach ($sessionsToday as $s) {
                    $att      = $s['att'] ?? null;
                    $deadline = $s['deadline'] ?? null;
                    $sType    = $s['type'];
                    $sTitle   = $s['title'];

                    if ($att) {
                        $status = 'hadir';
                        $totalHadir++;
                        $workingDays[] = $dStr;
                        $sessionDesc = $s['desc'] ?? $sTitle;
                    } elseif ($sType === 'libur') {
                        $status = 'libur';
                        $sessionDesc = 'Libur Nasional: ' . ($s['holiday_name'] ?? 'Hari Libur Resmi');
                    } elseif ($sType === 'tidak_ada_jadwal') {
                        $status = 'tidak_ada_jadwal';
                        $sessionDesc = 'Tidak ada agenda apel atau upacara pada hari ini';
                    } else {
                        // Sesi wajib tapi tidak ada presensi
                        $workingDays[] = $dStr;
                        if ($isToday) {
                            if ($deadline && $currentTime > $deadline) {
                                $status = 'tidak_hadir';
                                $totalAlpa++;
                                $sessionDesc = 'Tidak ada presensi (Alpa) · Lewat batas waktu';
                            } else {
                                $status = 'belum_absen';
                                $sessionDesc = 'Belum presensi' . ($deadline ? ' · Batas s/d ' . $deadline . ' WIB' : ' · Sesi aktif');
                            }
                        } else {
                            $status = 'tidak_hadir';
                            $totalAlpa++;
                            $sessionDesc = 'Tidak ada presensi (Alpa) · Melewati batas waktu';
                        }
                    }

                    $dailyLogs[] = [
                        'date_str'         => $dStr,
                        'carbon'           => $d,
                        'is_today'         => $isToday,
                        'is_weekday'       => $isWeekday,
                        'is_holiday'       => ($sType === 'libur' || $isHoliday),
                        'holiday_name'     => $s['holiday_name'] ?? ($holiday ? $holiday->nama : null),
                        'session_type'     => $sType,
                        'session_title'    => $sTitle,
                        'session_desc'     => $sessionDesc,
                        'session_deadline' => $deadline,
                        'status'           => $status,
                        'attendances'      => $att ? collect([$att]) : collect(),
                    ];
                }
            }
        }

        // Urutkan tanggal terbaru di atas
        usort($dailyLogs, function ($a, $b) {
            $c = strcmp($b['date_str'], $a['date_str']);
            if ($c !== 0) return $c;
            $order = ['apel' => 1, 'hari_penting' => 2, 'harian' => 3, 'libur' => 4, 'tidak_ada_jadwal' => 5];
            $oa = $order[$a['session_type']] ?? 99;
            $ob = $order[$b['session_type']] ?? 99;
            return $oa <=> $ob;
        });

        $workdaysElapsed = 0;
        if ($fullStart->lte($effectiveEnd)) {
            foreach (CarbonPeriod::create($fullStart, $effectiveEnd) as $d) {
                if ($d->isWeekday()) {
                    $workdaysElapsed++;
                }
            }
        }
        $totalHariKerja = $user->isPemagang() ? $workdaysElapsed : count(array_unique($workingDays));

        $evaluatedDays  = $totalHadir + $totalAlpa;
        $rate           = $evaluatedDays > 0 ? min(100, round(($totalHadir / $evaluatedDays) * 100, 1)) : 0;
        $sisaHariMagang = $user->sisaHariMagang();

        $totalWorkdaysContract = 0;
        if ($fullStart->lte($fullEnd)) {
            foreach (\Carbon\CarbonPeriod::create($fullStart, $fullEnd) as $d) {
                if ($d->isWeekday()) {
                    $totalWorkdaysContract++;
                }
            }
        }

        return [
            'fullStart'             => $fullStart,
            'fullEnd'               => $fullEnd,
            'rangeStart'            => $rangeStart,
            'rangeEnd'              => $rangeEnd,
            'filterMonths'          => $filterMonths,
            'totalHariKerja'        => $totalHariKerja,
            'totalWorkdaysContract' => $totalWorkdaysContract,
            'totalHadir'            => $totalHadir,
            'totalAlpa'             => $totalAlpa,
            'rate'                  => $rate,
            'sisaHariMagang'        => $sisaHariMagang,
            'dailyLogs'             => $dailyLogs,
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

        $today = Carbon::today('Asia/Jakarta');
        $now = Carbon::now('Asia/Jakarta');
        $todayDate = $now->toDateString();
        $currentTime = $now->format('H:i');
        $twoDaysAhead = $today->copy()->addDays(2);

        // Agenda hari penting terdekat (3 agenda mendatang)
        $upcomingAgendas = ImportantDay::whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal', 'asc')
            ->take(3)
            ->get();

        // ── Notifikasi Mengambang / Gate Pengumuman Hari Penting ──
        // Syarat: Jika pemagang / tenaga ahli belum mulai kontrak atau sudah selesai, jangan tampilkan pengumuman
        $floatingNotices = collect();
        $isMagangEligible = true;
        if ($user->hasContractPeriod() && ($user->isMagangBelumMulai() || $user->isMagangSelesai())) {
            $isMagangEligible = false;
        }

        // 1. Hari Penting dari database (Hanya jika eligible)
        if ($isMagangEligible) {
            $hpNotices = ImportantDay::whereBetween('tanggal', [$today->toDateString(), $twoDaysAhead->toDateString()])
                ->orderBy('tanggal', 'asc')
                ->get()
                ->filter(function ($hp) use ($user, $today, $currentTime, $todayDate) {
                    // Target user check
                    if ($hp->target_user === 'pegawai_saja' && !$user->isPegawai()) {
                        return false;
                    }

                    $hpDate = Carbon::parse($hp->tanggal, 'Asia/Jakarta')->startOfDay();
                    $diffDays = $today->diffInDays($hpDate, false);

                    // Cek tanggal acara terhadap rentang kontrak / magang
                    if ($user->hasContractPeriod()) {
                        if ($user->tanggal_mulai_magang && $hpDate->lt($user->tanggal_mulai_magang->startOfDay())) {
                            return false;
                        }
                        if ($user->tanggal_selesai_magang && $hpDate->gt($user->tanggal_selesai_magang->endOfDay())) {
                            return false;
                        }
                    }

                    // Jika acara berlangsung HARI INI:
                    if ($diffDays == 0) {
                        $hpSelesai = substr($hp->jam_selesai, 0, 5);
                        // 1. Jika waktu sesi absensi acara sudah lewat, jangan tampilkan
                        if ($currentTime > $hpSelesai) {
                            return false;
                        }

                        // 2. Jika user sudah pernah absen untuk acara ini hari ini, jangan tampilkan lagi
                        $sudahAbsen = Attendance::where('user_id', $user->id)
                            ->where('jenis', 'hari_penting')
                            ->where('important_day_id', $hp->id)
                            ->whereDate('tanggal', $todayDate)
                            ->exists();

                        if ($sudahAbsen) {
                            return false;
                        }
                    }

                    return true;
                })
                ->map(function ($hp) use ($today) {
                    $hpDate = Carbon::parse($hp->tanggal, 'Asia/Jakarta')->startOfDay();
                    $diffDays = $today->diffInDays($hpDate, false);
                    if ($diffDays == 0) {
                        $badgeLabel = 'HARI INI';
                        $badgeColor = 'rose';
                        $waktu = 'Hari ini pukul ' . substr($hp->jam_mulai, 0, 5) . ' – ' . substr($hp->jam_selesai, 0, 5) . ' WIB';
                    } elseif ($diffDays == 1) {
                        $badgeLabel = 'BESOK (H-1)';
                        $badgeColor = 'amber';
                        $waktu = 'Besok (' . $hpDate->locale('id')->translatedFormat('l') . ') pukul ' . substr($hp->jam_mulai, 0, 5) . ' – ' . substr($hp->jam_selesai, 0, 5) . ' WIB';
                    } else {
                        $badgeLabel = '2 HARI LAGI (H-2)';
                        $badgeColor = 'cyan';
                        $waktu = $hpDate->locale('id')->translatedFormat('l, d M Y') . ' (' . substr($hp->jam_mulai, 0, 5) . ' WIB)';
                    }
                    $targetLabel = ($hp->target_user === 'pegawai_saja') ? 'Khusus Pegawai ASN' : 'Seluruh ASN & Pemagang';
                    return [
                        'id'           => 'hp_' . $hp->id,
                        'nama_acara'   => $hp->nama_acara,
                        'badge_label'  => $badgeLabel,
                        'badge_color'  => $badgeColor,
                        'diff_days'    => $diffDays,
                        'waktu'        => $waktu,
                        'target_label' => $targetLabel,
                        'keterangan'   => $hp->keterangan ?? 'Upacara / Peringatan Resmi Kedinasan Pemerintah Provinsi Sumatera Utara.',
                        'is_today'     => ($diffDays == 0),
                    ];
                });

            foreach ($hpNotices as $hn) {
                $floatingNotices->push($hn);
            }
        }

        // 2. Apel Pagi Gabungan (Rutin Senin)
        $dayOfWeek = $today->dayOfWeek; // 0=Sun, 1=Mon, 2=Tue... 6=Sat
        $apelMulai = $state['settings']['apel_jam_mulai'] ?? '07:30';
        $apelSelesai = $state['settings']['apel_jam_selesai'] ?? '08:00';

        // Tentukan tanggal pelaksanaan apel berikutnya
        $apelDate = null;
        if ($dayOfWeek === 1) {
            $apelDate = $today->copy();
        } elseif ($dayOfWeek === 0) {
            $apelDate = $today->copy()->addDay();
        } elseif ($dayOfWeek === 6) {
            $apelDate = $today->copy()->addDays(2);
        }

        // Cek apakah tanggal apel masuk dalam rentang magang user (jika pemagang)
        $isApelEligible = $isMagangEligible;
        if ($isApelEligible && $apelDate && $user->isPemagang() && $user->tanggal_mulai_magang) {
            if ($apelDate->lt($user->tanggal_mulai_magang->startOfDay())) {
                $isApelEligible = false;
            }
            if ($user->tanggal_selesai_magang && $apelDate->gt($user->tanggal_selesai_magang->endOfDay())) {
                $isApelEligible = false;
            }
        }

        // Jika hari Senin bertepatan dengan Hari Libur Nasional, batalkan notifikasi apel pagi
        if ($isApelEligible && $apelDate && \App\Services\HolidayService::isHoliday($apelDate)) {
            $isApelEligible = false;
        }

        if ($isApelEligible) {
            if ($dayOfWeek === 1) { // Senin = Hari Ini
                // Waktu lewat atau sudah absen -> jangan tampilkan pop up
                $isApelExpired = ($currentTime > $apelSelesai);
                $sudahApel = Attendance::where('user_id', $user->id)
                    ->where('jenis', 'apel')
                    ->whereDate('tanggal', $todayDate)
                    ->exists();

                if (!$isApelExpired && !$sudahApel) {
                    $floatingNotices->push([
                        'id'          => 'apel_today',
                        'nama_acara'  => 'Apel Pagi Gabungan Diskominfo Provsu',
                        'badge_label' => 'HARI INI',
                        'badge_color' => 'rose',
                        'diff_days'   => 0,
                        'waktu'        => "Hari ini pukul {$apelMulai} – {$apelSelesai} WIB",
                        'target_label' => 'Seluruh ASN & Pemagang',
                        'keterangan'   => 'Halaman Depan Kantor Diskominfo Sumut. Berseragam kemeja putih & bawahan hitam.',
                        'is_today'     => true,
                    ]);
                }
            } elseif ($dayOfWeek === 0) { // Minggu = Besok
                $floatingNotices->push([
                    'id'           => 'apel_tomorrow',
                    'nama_acara'   => 'Apel Pagi Gabungan Diskominfo Provsu',
                    'badge_label'  => 'BESOK (H-1)',
                    'badge_color'  => 'amber',
                    'diff_days'    => 1,
                    'waktu'        => "Besok (Senin) pukul {$apelMulai} – {$apelSelesai} WIB",
                    'target_label' => 'Seluruh ASN & Pemagang',
                    'keterangan'   => 'Halaman Kantor Diskominfo Sumut. Persiapkan seragam kemeja putih & bawahan hitam.',
                    'is_today'     => false,
                ]);
            } elseif ($dayOfWeek === 6) { // Sabtu = 2 Hari Lagi
                $floatingNotices->push([
                    'id'           => 'apel_2days',
                    'nama_acara'   => 'Apel Pagi Gabungan Diskominfo Provsu',
                    'badge_label'  => '2 HARI LAGI (H-2)',
                    'badge_color'  => 'cyan',
                    'diff_days'    => 2,
                    'waktu'        => "Senin mendatang pukul {$apelMulai} – {$apelSelesai} WIB",
                    'target_label' => 'Seluruh ASN & Pemagang',
                    'keterangan'   => 'Halaman Kantor Diskominfo Sumut. Jangan lupa seragam hitam putih.',
                    'is_today'     => false,
                ]);
            }
        }

        return view('user.dashboard', array_merge($state, [
            'user'                 => $user,
            'stats'                => $stats,
            'upcomingAgendas'      => $upcomingAgendas,
            'floatingNotices'      => $floatingNotices,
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
        } elseif ($user->isAhliBidang()) {
            $rules['nomor_kontrak']          = 'required|string|max:100';
            $rules['posisi_ahli']            = 'nullable|string|max:255';
            $rules['tanggal_mulai_magang']   = 'required|date';
            $rules['tanggal_selesai_magang'] = 'required|date|after:tanggal_mulai_magang';
        } elseif ($user->isPemagang()) {
            $rules['nim_nisn']               = 'required|string|max:50';
            $rules['asal_sekolah']           = 'required|string|max:255';
            $rules['tanggal_mulai_magang']   = 'required|date';
            $rules['tanggal_selesai_magang'] = 'required|date|after:tanggal_mulai_magang';
        }

        $messages = [
            'nip.unique'                   => 'NIP ini telah digunakan oleh akun lain.',
            'email.unique'                 => 'Email ini telah digunakan oleh akun lain.',
            'tanggal_selesai_magang.after' => 'Tanggal selesai kontrak / magang harus setelah tanggal mulai.',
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
        } elseif ($user->isAhliBidang()) {
            $data['nomor_kontrak']          = $validated['nomor_kontrak'];
            $data['posisi_ahli']            = $validated['posisi_ahli'] ?? null;
            $data['tanggal_mulai_magang']   = $validated['tanggal_mulai_magang'];
            $data['tanggal_selesai_magang'] = $validated['tanggal_selesai_magang'];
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

        if ($request->has('face_not_occluded') && !$request->boolean('face_not_occluded')) {
            return response()->json([
                'success' => false,
                'message' => 'Registrasi ditolak! Wajah tidak boleh ditutupi (lepaskan masker atau penutup wajah).',
            ], 422);
        }

        if ($request->has('eyes_open') && !$request->boolean('eyes_open')) {
            return response()->json([
                'success' => false,
                'message' => 'Registrasi ditolak! Kedua mata wajib terbuka secara wajar (mata tidak boleh terpejam).',
            ], 422);
        }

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

        $isBelumMulai = ($user->isPemagang() && $user->isMagangBelumMulai());
        $message = $isBelumMulai
            ? 'Wajah berhasil didaftarkan! Data biometrik Anda telah siap. Presensi akan dapat digunakan saat masa magang dimulai pada tanggal ' . $user->tanggal_mulai_magang->locale('id')->translatedFormat('d F Y') . '.'
            : 'Wajah berhasil didaftarkan sebagai data biometrik Anda.';

        // Gunakan relative path /storage/... agar aman dari host/protocol mismatch (Cloudflare Tunnel / LAN / IP)
        $relativeUrl = '/storage/' . $dir . '/' . $filename;

        return response()->json([
            'success'           => true,
            'message'           => $message,
            'is_magang_belum'   => $isBelumMulai,
            'tanggal_mulai_str' => $user->tanggal_mulai_magang?->locale('id')->translatedFormat('d F Y'),
            'face_url'          => $relativeUrl,
        ]);
    }
}
