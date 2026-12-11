<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Models\AppSetting;
use App\Models\Attendance;
use App\Models\ImportantDay;
use App\Models\User;
use App\Services\HolidayService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Dashboard ringkasan Admin.
     */
    public function dashboard()
    {
        $today = Carbon::today('Asia/Jakarta')->toDateString();

        $stats = [
            'total_today'     => Attendance::whereDate('tanggal', $today)->count(),
            'apel_today'      => Attendance::whereDate('tanggal', $today)->where('jenis', 'apel')->count(),
            'hari_penting_today' => Attendance::whereDate('tanggal', $today)->where('jenis', 'hari_penting')->count(),
            'harian_today'    => Attendance::whereDate('tanggal', $today)->where('jenis', 'harian')->count(),
            'total_pegawai'   => User::where('tipe_user', 'pegawai')->count(),
            'total_pemagang'  => User::where('tipe_user', 'pemagang')->count(),
            'total_ahli_bidang' => User::where('tipe_user', 'ahli_bidang')->count(),
        ];

        // 10 Absensi terbaru hari ini
        $recentAttendances = Attendance::with(['user', 'importantDay'])
            ->whereDate('tanggal', $today)
            ->orderBy('checked_in_at', 'desc')
            ->take(10)
            ->get();

        // Hari penting mendatang (termasuk hari ini)
        $upcomingEvents = ImportantDay::whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAttendances', 'upcomingEvents'));
    }

    /**
     * Hitung jumlah hari kerja (Senin s/d Jumat) di antara dua tanggal.
     */
    private function countWeekdays(Carbon $start, Carbon $end): int
    {
        if ($start->gt($end)) {
            return 0;
        }
        $days = 0;
        $current = $start->copy();
        while ($current->lte($end)) {
            if ($current->isWeekday()) {
                $days++;
            }
            $current->addDay();
        }
        return $days;
    }

    /**
     * Rekapitulasi Presensi Berbasis Kartu Sesi (Card-based Session Rekap):
     * - Halaman Utama: Daftar Card Sesi (Card 1: Apel Pagi Gabungan [Permanen],
     *   Card 2: Presensi Harian [Permanen], Card 3+: Hari Penting / Acara [Hari Ini -> Mendatang -> Riwayat]).
     * - Saat Card Diklik: Halaman Detail Presensi Sesi tersebut (mirip dengan format hari-penting/show).
     */
    public function rekap(Request $request)
    {
        $sesi = $request->get('sesi'); // null (overview cards) | 'apel' | 'harian' | 'acara'
        $now = Carbon::now('Asia/Jakarta');
        $todayStr = $now->toDateString();
        $currentTime = $now->format('H:i:s');

        // ══════════════════════════════════════════════════════════════
        // 1. OVERVIEW DAFTAR KARTU SESI REKAP (KETIKA TANPA ?sesi=...)
        // ══════════════════════════════════════════════════════════════
        if (!$sesi) {
            $eventsQuery = ImportantDay::withCount('attendances');
            if ($request->filled('search')) {
                $s = $request->search;
                $eventsQuery->where(function ($q) use ($s) {
                    $q->where('nama_acara', 'like', "%{$s}%")
                      ->orWhere('keterangan', 'like', "%{$s}%");
                });
            }
            $allEvents = $eventsQuery->get();

            $todayEvents    = $allEvents->filter(fn($ev) => $ev->tanggal->toDateString() === $todayStr)->values();
            $upcomingEvents = $allEvents->filter(fn($ev) => $ev->tanggal->toDateString() > $todayStr)->sortBy('tanggal')->values();
            $pastEvents     = $allEvents->filter(fn($ev) => $ev->tanggal->toDateString() < $todayStr)->sortByDesc('tanggal')->values();

            // Card 3: 1 acara mendatang paling dekat (hari ini atau terdekat)
            $activeUpcoming = $todayEvents->concat($upcomingEvents);
            $nextEvent      = $activeUpcoming->first();
            $otherUpcoming  = $activeUpcoming->slice(1)->values();

            $jamHarianMulai   = AppSetting::get('jam_absen_harian_mulai', '08:00');
            $jamHarianSelesai = AppSetting::get('jam_absen_harian_selesai', '09:00');
            $jamKeluarMulai   = AppSetting::get('jam_absen_keluar_mulai', '16:00');
            $jamKeluarSelesai = AppSetting::get('jam_absen_keluar_selesai', '17:30');

            return view('admin.rekap', compact(
                'sesi', 'todayStr', 'currentTime',
                'nextEvent', 'pastEvents', 'otherUpcoming',
                'jamHarianMulai', 'jamHarianSelesai', 'jamKeluarMulai', 'jamKeluarSelesai'
            ));
        }

        // ══════════════════════════════════════════════════════════════
        // 2. DETAIL SESI 1: PRESENSI APEL PAGI GABUNGAN (?sesi=apel)
        // ══════════════════════════════════════════════════════════════
        if ($sesi === 'apel') {
            $latestApelDate = Attendance::where('jenis', 'apel')->orderBy('tanggal', 'desc')->value('tanggal');
            $recentMonday = $now->isMonday() ? $now->toDateString() : $now->previous(Carbon::MONDAY)->toDateString();
            $selectedApelDate = $request->get('tanggal_apel', $latestApelDate ? Carbon::parse($latestApelDate)->toDateString() : $recentMonday);

            // Daftar tanggal apel dari masa ke masa untuk dropdown & selector
            $recordedApelDates = Attendance::where('jenis', 'apel')
                ->select('tanggal')
                ->distinct()
                ->orderBy('tanggal', 'desc')
                ->limit(10)
                ->pluck('tanggal')
                ->map(fn($d) => Carbon::parse($d)->toDateString())
                ->toArray();

            // Tambahkan daftar hari Senin terkini agar admin dapat memilih pekan yang diinginkan
            $mondays = [];
            $curMonday = $now->copy();
            if (!$curMonday->isMonday()) {
                $curMonday = $curMonday->previous(Carbon::MONDAY);
            }
            for ($i = 0; $i < 6; $i++) {
                $mondays[] = $curMonday->copy()->subWeeks($i)->toDateString();
            }

            $recentApelDates = array_values(array_unique(array_merge($recordedApelDates, $mondays, [$selectedApelDate])));
            rsort($recentApelDates);

            // Query seluruh personel yang wajib apel (ASN, Pemagang, Tenaga Ahli)
            $baseUserQuery = User::where('role', '!=', 'admin');
            $baseUserQuery->where(function ($q) use ($selectedApelDate) {
                // Pegawai ASN selalu wajib
                $q->where('tipe_user', 'pegawai')
                  ->orWhereNull('tipe_user')
                  // Pemagang & Tenaga Ahli (yang belum berakhir masa kontraknya)
                  ->orWhere(function ($sub) use ($selectedApelDate) {
                      $sub->whereIn('tipe_user', ['pemagang', 'ahli_bidang'])
                          ->where(function ($d) use ($selectedApelDate) {
                              $d->whereNull('tanggal_selesai_magang')->orWhere('tanggal_selesai_magang', '>=', $selectedApelDate);
                          });
                  });
            });

            // Subquery presensi apel pada tanggal tersebut
            $attSubquery = function ($q) use ($selectedApelDate) {
                $q->where('jenis', 'apel')->whereDate('tanggal', $selectedApelDate);
            };

            // Statistik Apel
            $totalTarget = (clone $baseUserQuery)->count();
            $totalHadir  = (clone $baseUserQuery)->whereHas('attendances', $attSubquery)->count();
            $totalBelum  = max(0, $totalTarget - $totalHadir);
            $rate        = $totalTarget > 0 ? round(($totalHadir / $totalTarget) * 100, 1) : 0;

            // Query Peserta
            $userListQuery = (clone $baseUserQuery)->with(['attendances' => $attSubquery]);

            if ($request->filled('tipe_user')) {
                $userListQuery->where('tipe_user', $request->tipe_user);
            }

            if ($request->status === 'hadir') {
                $userListQuery->whereHas('attendances', $attSubquery);
            } elseif ($request->status === 'belum') {
                $userListQuery->whereDoesntHave('attendances', $attSubquery);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $userListQuery->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%")
                      ->orWhere('nim_nisn', 'like', "%{$search}%")
                      ->orWhere('nomor_kontrak', 'like', "%{$search}%")
                      ->orWhere('posisi_ahli', 'like', "%{$search}%")
                      ->orWhere('bidang', 'like', "%{$search}%")
                      ->orWhere('asal_sekolah', 'like', "%{$search}%")
                      ->orWhere('instansi_asal', 'like', "%{$search}%");
                });
            }

            $userListQuery->orderBy('name', 'asc');
            $apelUsers = $userListQuery->paginate(20)->withQueryString();

            // Modal detail riwayat apel per user jika diminta
            $selectedDetailUser = null;
            $userApelHistory = collect();
            if ($request->filled('detail_user_id')) {
                $selectedDetailUser = User::find($request->detail_user_id);
                if ($selectedDetailUser) {
                    $userApelHistory = Attendance::where('user_id', $selectedDetailUser->id)
                        ->where('jenis', 'apel')
                        ->orderBy('tanggal', 'desc')
                        ->get();
                }
            }

            $apelStats = [
                'totalTarget' => $totalTarget,
                'totalHadir'  => $totalHadir,
                'totalBelum'  => $totalBelum,
                'rate'        => $rate,
            ];

            return view('admin.rekap', compact(
                'sesi', 'selectedApelDate', 'recentApelDates', 'apelUsers', 'apelStats',
                'selectedDetailUser', 'userApelHistory'
            ));
        }

        // ══════════════════════════════════════════════════════════════
        // 3. DETAIL SESI 2: PRESENSI MASUK / KELUAR HARIAN (?sesi=harian | ?sesi=harian_keluar)
        // ══════════════════════════════════════════════════════════════
        if ($sesi === 'harian' || $sesi === 'harian_keluar') {
            $selectedDate = $request->get('tanggal', $todayStr);
            $jenisHarian  = $sesi === 'harian_keluar' ? 'harian_keluar' : 'harian';

            // Subquery kehadiran presensi harian untuk tanggal hari ini
            $attSubquery = function ($q) use ($selectedDate, $jenisHarian) {
                $q->where('jenis', $jenisHarian)
                  ->whereDate('tanggal', $selectedDate);
            };

            // Query dasar target: KHUSUS PEMAGANG (ASN dan Ahli Bidang dikecualikan)
            $basePemagangQuery = User::where('role', '!=', 'admin')
                ->where('tipe_user', 'pemagang')
                ->where(function ($d) use ($selectedDate) {
                    $d->whereNull('tanggal_selesai_magang')->orWhere('tanggal_selesai_magang', '>=', $selectedDate);
                });

            // Metrik statistik kehadiran hari itu (Symmetrical 4 Metrics)
            $totalTarget = (clone $basePemagangQuery)->count();
            $totalHadir  = (clone $basePemagangQuery)->whereHas('attendances', $attSubquery)->count();
            $totalBelum  = max(0, $totalTarget - $totalHadir);
            $rate        = $totalTarget > 0 ? round(($totalHadir / $totalTarget) * 100, 1) : 0;

            $harianStats = [
                'totalTarget' => $totalTarget,
                'totalHadir'  => $totalHadir,
                'totalBelum'  => $totalBelum,
                'rate'        => $rate,
            ];

            // Query peserta dengan eager loading presensi
            $pemagangQuery = (clone $basePemagangQuery)->with(['attendances' => $attSubquery]);

            // Filter status: Semua vs Hadir vs Belum Absen
            if ($request->status === 'hadir') {
                $pemagangQuery->whereHas('attendances', $attSubquery);
            } elseif ($request->status === 'belum') {
                $pemagangQuery->whereDoesntHave('attendances', $attSubquery);
            }

            // Filter pencarian
            if ($request->filled('search')) {
                $search = trim($request->search);
                $pemagangQuery->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nim_nisn', 'like', "%{$search}%")
                      ->orWhere('bidang', 'like', "%{$search}%")
                      ->orWhere('asal_sekolah', 'like', "%{$search}%");
                });
            }

            $pemagangQuery->orderBy('name', 'asc');
            $harianUsers = $pemagangQuery->paginate(20)->withQueryString();

            $jamHarianMulai   = AppSetting::get('jam_absen_harian_mulai', '08:00');
            $jamHarianSelesai = AppSetting::get('jam_absen_harian_selesai', '09:00');
            $jamKeluarMulai   = AppSetting::get('jam_absen_keluar_mulai', '16:00');
            $jamKeluarSelesai = AppSetting::get('jam_absen_keluar_selesai', '17:30');

            return view('admin.rekap', compact(
                'sesi', 'selectedDate', 'harianStats', 'harianUsers', 'todayStr', 'now',
                'jamHarianMulai', 'jamHarianSelesai', 'jamKeluarMulai', 'jamKeluarSelesai'
            ));
        }

        // ══════════════════════════════════════════════════════════════
        // 4. DETAIL SESI 3: PRESENSI HARI PENTING / ACARA (?sesi=acara)
        // ══════════════════════════════════════════════════════════════
        if ($sesi === 'acara') {
            $eventId = $request->get('id', $request->get('event_id'));
            $hariPenting = ImportantDay::findOrFail($eventId);
            $evDateStr = $hariPenting->tanggal->toDateString();

            // Subquery presensi spesifik acara hari penting ini
            $attSubquery = function ($q) use ($hariPenting, $evDateStr) {
                $q->where('important_day_id', $hariPenting->id)
                  ->orWhere(function ($sub) use ($evDateStr) {
                      $sub->where('jenis', 'hari_penting')
                          ->whereDate('tanggal', $evDateStr);
                  });
            };

            // Query dasar target wajib hadir (seluruh personel non-admin: ASN, Pemagang, Ahli Bidang)
            $baseTargetQuery = User::where('role', '!=', 'admin');
            if ($hariPenting->target_user === 'pegawai_saja') {
                $baseTargetQuery->where('tipe_user', 'pegawai');
            } else {
                $baseTargetQuery->where(function ($q) {
                    $q->whereIn('tipe_user', ['pegawai', 'pemagang', 'ahli_bidang'])
                      ->orWhereNull('tipe_user');
                });
            }

            $totalTarget = (clone $baseTargetQuery)->count();
            $totalHadir  = (clone $baseTargetQuery)->whereHas('attendances', $attSubquery)->count();
            $totalBelum  = max(0, $totalTarget - $totalHadir);
            $rate        = $totalTarget > 0 ? round(($totalHadir / $totalTarget) * 100, 1) : 0;

            $usersQuery = (clone $baseTargetQuery)->with(['attendances' => $attSubquery]);

            if ($request->filled('tipe_user')) {
                $usersQuery->where('tipe_user', $request->tipe_user);
            }

            if ($request->status === 'hadir') {
                $usersQuery->whereHas('attendances', $attSubquery);
            } elseif ($request->status === 'belum') {
                $usersQuery->whereDoesntHave('attendances', $attSubquery);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $usersQuery->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%")
                      ->orWhere('nim_nisn', 'like', "%{$search}%")
                      ->orWhere('nomor_kontrak', 'like', "%{$search}%")
                      ->orWhere('posisi_ahli', 'like', "%{$search}%")
                      ->orWhere('bidang', 'like', "%{$search}%")
                      ->orWhere('asal_sekolah', 'like', "%{$search}%")
                      ->orWhere('instansi_asal', 'like', "%{$search}%");
                });
            }

            $usersQuery->orderBy('name', 'asc');
            $users = $usersQuery->paginate(20)->withQueryString();

            $stats = [
                'totalTarget' => $totalTarget,
                'totalHadir'  => $totalHadir,
                'totalBelum'  => $totalBelum,
                'rate'        => $rate,
            ];

            return view('admin.rekap', compact(
                'sesi', 'hariPenting', 'users', 'stats'
            ));
        }

        abort(404);
    }

    /**
     * Export rekap absensi ke CSV yang kompatibel dengan Excel.
     */
    public function exportRekap(Request $request)
    {
        $filters = $request->only(['tanggal_dari', 'tanggal_sampai', 'jenis', 'tipe_user', 'search']);
        $filename = 'rekap-absensi-' . now('Asia/Jakarta')->format('Ymd_His') . '.csv';

        $export = new AttendanceExport($filters);

        return $export->toCsvResponse($filename);
    }

    /**
     * Export Laporan Rekap Apel Pagi Gabungan (khusus 1 hari terpilih)
     * Mendukung format: csv, excel (.xlsx), dan pdf (print-ready view).
     * Opsi peran: semua peran, pegawai (ASN), pemagang, ahli_bidang.
     */
    public function exportApelRekap(Request $request)
    {
        $now = Carbon::now('Asia/Jakarta');
        $latestApelDate = Attendance::where('jenis', 'apel')->orderBy('tanggal', 'desc')->value('tanggal');
        $recentMonday = $now->isMonday() ? $now->toDateString() : $now->previous(Carbon::MONDAY)->toDateString();
        $selectedApelDate = $request->get('tanggal_apel', $latestApelDate ? Carbon::parse($latestApelDate)->toDateString() : $recentMonday);

        $tipeUser = $request->get('tipe_user', '');
        $status   = $request->get('status', '');
        $search   = $request->get('search', '');
        $format   = strtolower($request->get('format', 'csv'));

        $baseUserQuery = User::where('role', '!=', 'admin');
        $baseUserQuery->where(function ($q) use ($selectedApelDate) {
            $q->where('tipe_user', 'pegawai')
              ->orWhereNull('tipe_user')
              ->orWhere(function ($sub) use ($selectedApelDate) {
                  $sub->whereIn('tipe_user', ['pemagang', 'ahli_bidang'])
                      ->where(function ($d) use ($selectedApelDate) {
                          $d->whereNull('tanggal_selesai_magang')->orWhere('tanggal_selesai_magang', '>=', $selectedApelDate);
                      });
              });
        });

        $attSubquery = function ($q) use ($selectedApelDate) {
            $q->where('jenis', 'apel')->whereDate('tanggal', $selectedApelDate);
        };

        $userListQuery = (clone $baseUserQuery)->with(['attendances' => $attSubquery]);

        if ($tipeUser === 'pegawai') {
            $userListQuery->where(function ($q) {
                $q->where('tipe_user', 'pegawai')->orWhereNull('tipe_user');
            });
        } elseif (in_array($tipeUser, ['pemagang', 'ahli_bidang'], true)) {
            $userListQuery->where('tipe_user', $tipeUser);
        }

        if ($status === 'hadir') {
            $userListQuery->whereHas('attendances', $attSubquery);
        } elseif ($status === 'belum') {
            $userListQuery->whereDoesntHave('attendances', $attSubquery);
        }

        if (!empty($search)) {
            $userListQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('nim_nisn', 'like', "%{$search}%")
                  ->orWhere('nomor_kontrak', 'like', "%{$search}%")
                  ->orWhere('posisi_ahli', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%")
                  ->orWhere('asal_sekolah', 'like', "%{$search}%")
                  ->orWhere('instansi_asal', 'like', "%{$search}%");
            });
        }

        $users = $userListQuery->orderBy('name', 'asc')->get();

        // Tentukan kolom & isi berdasarkan opsi peran
        if ($tipeUser === 'pegawai') {
            $roleLabel = 'Pegawai ASN';
            $headings  = ['No', 'Nama', 'Nomor Induk Pegawai (NIP)', 'Bidang / UPT Penempatan', 'Kehadiran', 'Jam Presensi'];
        } elseif ($tipeUser === 'pemagang') {
            $roleLabel = 'Pemagang';
            $headings  = ['No', 'Nama', 'NIM / NISN', 'Asal Sekolah / Perguruan', 'Kehadiran', 'Jam Presensi'];
        } elseif ($tipeUser === 'ahli_bidang') {
            $roleLabel = 'Ahli Bidang';
            $headings  = ['No', 'Nama', 'Ahli Bidang', 'Kehadiran', 'Jam Presensi'];
        } else {
            $roleLabel = 'Semua Peran';
            $headings  = ['No', 'Nama', 'Peran', 'Identitas (NIP/NIM/Kontrak)', 'Bidang / Asal / Keahlian', 'Kehadiran', 'Jam Presensi'];
        }

        $rows = [];
        $hadirCount = 0;
        $tidakHadirCount = 0;

        foreach ($users as $index => $user) {
            $att = $user->attendances->first();
            $isHadir = (bool) $att;
            $kehadiran = $isHadir ? 'Hadir' : 'Tidak Hadir';
            $jamPresensi = ($isHadir && $att->checked_in_at)
                ? Carbon::parse($att->checked_in_at)->format('H:i') . ' WIB'
                : '-';

            if ($isHadir) {
                $hadirCount++;
            } else {
                $tidakHadirCount++;
            }

            if ($tipeUser === 'pegawai') {
                $rows[] = [
                    $index + 1,
                    $user->name,
                    $user->nip ?: '-',
                    $user->bidang ?: 'Dinas Kominfo Provsu',
                    $kehadiran,
                    $jamPresensi,
                ];
            } elseif ($tipeUser === 'pemagang') {
                $rows[] = [
                    $index + 1,
                    $user->name,
                    $user->nim_nisn ?: '-',
                    $user->asal_sekolah ?: ($user->instansi_asal ?: '-'),
                    $kehadiran,
                    $jamPresensi,
                ];
            } elseif ($tipeUser === 'ahli_bidang') {
                $rows[] = [
                    $index + 1,
                    $user->name,
                    $user->posisi_ahli ?: ($user->bidang ?: '-'),
                    $kehadiran,
                    $jamPresensi,
                ];
            } else {
                $roleText = $user->tipe_user_label ?? match ($user->tipe_user) {
                    'pemagang'    => 'Pemagang',
                    'ahli_bidang' => 'Ahli Bidang',
                    default       => 'Pegawai ASN',
                };
                $identitas = match ($user->tipe_user) {
                    'pemagang'    => $user->nim_nisn ?: '-',
                    'ahli_bidang' => $user->nomor_kontrak ?: ($user->nim_nisn ?: '-'),
                    default       => $user->nip ?: '-',
                };
                $asalBidang = match ($user->tipe_user) {
                    'pemagang'    => $user->asal_sekolah ?: ($user->instansi_asal ?: '-'),
                    'ahli_bidang' => $user->posisi_ahli ?: ($user->bidang ?: '-'),
                    default       => $user->bidang ?: 'Dinas Kominfo Provsu',
                };

                $rows[] = [
                    $index + 1,
                    $user->name,
                    $roleText,
                    $identitas,
                    $asalBidang,
                    $kehadiran,
                    $jamPresensi,
                ];
            }
        }

        $dateFormatted = Carbon::parse($selectedApelDate)->locale('id')->translatedFormat('l, d F Y');
        $slugRole = $tipeUser ?: 'semua-peran';
        $baseFilename = 'rekap-apel-pagi-' . $selectedApelDate . '-' . $slugRole;

        if ($format === 'pdf') {
            return view('admin.rekap-apel-pdf', [
                'dateFormatted'   => $dateFormatted,
                'roleLabel'       => $roleLabel,
                'headings'        => $headings,
                'rows'            => $rows,
                'totalCount'      => count($rows),
                'hadirCount'      => $hadirCount,
                'tidakHadirCount' => $tidakHadirCount,
            ]);
        }

        $export = new \App\Exports\ApelRekapExport($headings, $rows, 'Apel Pagi ' . $selectedApelDate);

        if ($format === 'excel' || $format === 'xlsx') {
            return \Maatwebsite\Excel\Facades\Excel::download($export, $baseFilename . '.xlsx');
        }

        return \Maatwebsite\Excel\Facades\Excel::download($export, $baseFilename . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Halaman Rincian Presensi Pemagang (Dedicated Page)
     */
    public function pemagangDetail(Request $request, $id)
    {
        $pemagang = User::where('role', '!=', 'admin')
            ->where('tipe_user', 'pemagang')
            ->findOrFail($id);

        $filterMonth = null;
        $filterYear  = null;

        if ($request->filled('periode')) {
            $parts = explode('-', $request->periode);
            if (count($parts) === 2) {
                $filterYear  = (int) $parts[0];
                $filterMonth = (int) $parts[1];
            }
        } elseif ($request->filled('bulan') && $request->filled('tahun')) {
            $filterMonth = (int) $request->bulan;
            $filterYear  = (int) $request->tahun;
        }

        $analytics = app(\App\Http\Controllers\UserController::class)->calculateAttendanceMetrics($pemagang, $filterYear, $filterMonth);

        // Paginate daily logs (15 hari per page untuk performa optimal di mobile)
        $perPage     = 15;
        $currentPage = (int) $request->get('page', 1);
        $totalLogs   = count($analytics['dailyLogs']);
        $offset      = ($currentPage - 1) * $perPage;
        $pagedLogs   = array_slice($analytics['dailyLogs'], $offset, $perPage);
        $dailyLogs   = new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedLogs,
            $totalLogs,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $selectedPeriode = ($filterYear && $filterMonth) ? sprintf('%04d-%02d', $filterYear, $filterMonth) : '';

        return view('admin.rekap.pemagang-detail', compact(
            'pemagang', 'analytics', 'dailyLogs', 'filterMonth', 'filterYear', 'selectedPeriode'
        ));
    }

    /**
     * Detail Presensi Harian Personel (AJAX / JSON Modal)
     */
    public function rekapUserDetail($id)
    {
        $user = User::findOrFail($id);
        $analytics = app(\App\Http\Controllers\UserController::class)->calculateAttendanceMetrics($user);

        $history = [];
        foreach ($analytics['dailyLogs'] as $item) {
            $att = $item['attendances']->first();
            $history[] = [
                'date'           => $item['date_str'],
                'date_formatted' => $item['carbon']->locale('id')->translatedFormat('d M Y'),
                'day_name'       => $item['carbon']->locale('id')->translatedFormat('l'),
                'session_title'  => $item['session_title'],
                'session_type'   => $item['session_type'],
                'session_desc'   => $item['session_desc'],
                'status'         => $item['status'],
                'is_hadir'       => ($item['status'] === 'hadir'),
                'is_alpa'        => ($item['status'] === 'tidak_hadir'),
                'is_ongoing'     => ($item['status'] === 'belum_absen'),
                'is_libur'       => ($item['status'] === 'libur'),
                'jam'            => $att && $att->checked_in_at ? Carbon::parse($att->checked_in_at)->format('H:i') . ' WIB' : null,
                'radius'         => $att && $att->jarak_meter ? number_format($att->jarak_meter, 0) . 'm' : null,
                'foto'           => $att && $att->foto_path ? asset('storage/' . $att->foto_path) : null,
            ];
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id'                        => $user->id,
                'name'                      => $user->name,
                'tipe_user'                 => $user->tipe_user,
                'tipe_user_label'           => $user->tipe_user_label,
                'identifier'                => $user->identifier,
                'bidang'                    => $user->bidang ?? 'Dinas Kominfo Provsu',
                'asal_sekolah'              => $user->asal_sekolah ?? $user->instansi_asal,
                'photo'                     => $user->face_photo_path ? asset('storage/' . $user->face_photo_path) : null,
                'tanggal_mulai_formatted'   => $analytics['fullStart']->locale('id')->translatedFormat('d M Y'),
                'tanggal_selesai_formatted' => $analytics['fullEnd']->locale('id')->translatedFormat('d M Y'),
                'periode_label'             => $analytics['fullStart']->locale('id')->translatedFormat('d M Y') . ' — ' . $analytics['fullEnd']->locale('id')->translatedFormat('d M Y'),
            ],
            'stats' => [
                'total_hari_kerja_magang'   => $analytics['totalWorkdaysContract'],
                'hari_kerja_berjalan'       => $analytics['totalHariKerja'],
                'hadir'                     => $analytics['totalHadir'],
                'alpa'                      => $analytics['totalAlpa'],
                'rate'                      => $analytics['rate'],
            ],
            'history' => $history,
        ]);
    }

    /**
     * Unified Manajemen Personel (ASN, Pemagang, Ahli Bidang).
     */
    public function personel(Request $request)
    {
        $currentTipe = $request->get('tipe', 'pegawai');
        if (!in_array($currentTipe, ['pegawai', 'pemagang', 'ahli_bidang'])) {
            $currentTipe = 'pegawai';
        }

        // Query base untuk tab aktif
        $query = User::where('tipe_user', $currentTipe)
            ->withCount('attendances');

        if ($currentTipe === 'pegawai') {
            $query->orderBy('name', 'asc');
        } else {
            $query->orderBy('tanggal_selesai_magang', 'asc');
        }

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('nim_nisn', 'like', "%{$search}%")
                  ->orWhere('nomor_kontrak', 'like', "%{$search}%")
                  ->orWhere('posisi_ahli', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%")
                  ->orWhere('asal_sekolah', 'like', "%{$search}%")
                  ->orWhere('instansi_asal', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $personel = $query->paginate(15)->withQueryString();

        // Hitung total masing-masing kategori
        $counts = [
            'pegawai'     => User::where('tipe_user', 'pegawai')->count(),
            'pemagang'    => User::where('tipe_user', 'pemagang')->count(),
            'ahli_bidang' => User::where('tipe_user', 'ahli_bidang')->count(),
            'total'       => User::whereIn('tipe_user', ['pegawai', 'pemagang', 'ahli_bidang'])->count(),
        ];

        return view('admin.personel', compact('personel', 'currentTipe', 'counts'));
    }

    /**
     * Tambah Personel baru dari Admin.
     */
    public function storePersonel(Request $request)
    {
        $tipe = $request->input('tipe_user', 'pegawai');

        if ($tipe === 'pegawai') {
            $validated = $request->validate([
                'name'     => 'required|string|max:255',
                'nip'      => 'required|string|max:50|unique:users,nip',
                'email'    => 'nullable|email|max:255|unique:users,email',
                'bidang'   => 'required|string|max:255',
                'password' => 'required|string|min:6',
            ], [
                'nip.unique' => 'NIP ini telah terdaftar.',
            ]);

            User::create([
                'name'      => $validated['name'],
                'nip'       => $validated['nip'],
                'email'     => $validated['email'] ?? null,
                'bidang'    => $validated['bidang'],
                'password'  => Hash::make($validated['password']),
                'role'      => 'user',
                'tipe_user' => 'pegawai',
            ]);

            return redirect()->route('admin.personel', ['tipe' => 'pegawai'])
                ->with('success', "Pegawai ASN {$validated['name']} berhasil ditambahkan.");
        } elseif ($tipe === 'pemagang') {
            $validated = $request->validate([
                'name'                   => 'required|string|max:255',
                'nim_nisn'               => 'required|string|max:50',
                'asal_sekolah'           => 'required|string|max:255',
                'bidang'                 => 'required|string|max:255',
                'tanggal_mulai_magang'   => 'required|date',
                'tanggal_selesai_magang' => 'required|date|after:tanggal_mulai_magang',
                'email'                  => 'nullable|email|max:255|unique:users,email',
                'password'               => 'required|string|min:6',
            ]);

            User::create([
                'name'                   => $validated['name'],
                'nim_nisn'               => $validated['nim_nisn'],
                'asal_sekolah'           => $validated['asal_sekolah'],
                'bidang'                 => $validated['bidang'],
                'tanggal_mulai_magang'   => $validated['tanggal_mulai_magang'],
                'tanggal_selesai_magang' => $validated['tanggal_selesai_magang'],
                'email'                  => $validated['email'] ?? null,
                'password'               => Hash::make($validated['password']),
                'role'                   => 'user',
                'tipe_user'              => 'pemagang',
            ]);

            return redirect()->route('admin.personel', ['tipe' => 'pemagang'])
                ->with('success', "Pemagang {$validated['name']} berhasil ditambahkan.");
        } else { // ahli_bidang
            $validated = $request->validate([
                'name'                   => 'required|string|max:255',
                'nomor_kontrak'          => 'required|string|max:50|unique:users,nomor_kontrak',
                'posisi_ahli'            => 'required|string|max:100',
                'bidang'                 => 'required|string|max:255',
                'instansi_asal'          => 'nullable|string|max:255',
                'tanggal_mulai_magang'   => 'required|date',
                'tanggal_selesai_magang' => 'required|date|after:tanggal_mulai_magang',
                'email'                  => 'nullable|email|max:255|unique:users,email',
                'password'               => 'required|string|min:6',
            ], [
                'nomor_kontrak.unique' => 'Nomor kontrak / ID tenaga ahli ini telah terdaftar.',
            ]);

            User::create([
                'name'                   => $validated['name'],
                'nomor_kontrak'          => $validated['nomor_kontrak'],
                'nim_nisn'               => $validated['nomor_kontrak'],
                'posisi_ahli'            => $validated['posisi_ahli'],
                'bidang'                 => $validated['bidang'],
                'instansi_asal'          => $validated['instansi_asal'] ?? null,
                'asal_sekolah'           => $validated['instansi_asal'] ?? null,
                'tanggal_mulai_magang'   => $validated['tanggal_mulai_magang'],
                'tanggal_selesai_magang' => $validated['tanggal_selesai_magang'],
                'email'                  => $validated['email'] ?? null,
                'password'               => Hash::make($validated['password']),
                'role'                   => 'user',
                'tipe_user'              => 'ahli_bidang',
            ]);

            return redirect()->route('admin.personel', ['tipe' => 'ahli_bidang'])
                ->with('success', "Tenaga Ahli {$validated['name']} ({$validated['posisi_ahli']}) berhasil ditambahkan.");
        }
    }

    /**
     * Update data Personel dari Admin.
     */
    public function updatePersonel(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'name'   => 'required|string|max:255',
            'bidang' => 'required|string|max:255',
            'email'  => 'nullable|email|max:255|unique:users,email,' . $user->id,
        ];

        if ($user->isPegawai()) {
            $rules['nip'] = 'required|string|max:50|unique:users,nip,' . $user->id;
        } elseif ($user->isPemagang()) {
            $rules['nim_nisn']               = 'required|string|max:50';
            $rules['asal_sekolah']           = 'required|string|max:255';
            $rules['tanggal_mulai_magang']   = 'required|date';
            $rules['tanggal_selesai_magang'] = 'required|date|after:tanggal_mulai_magang';
        } else { // ahli_bidang
            $rules['nomor_kontrak']          = 'required|string|max:50|unique:users,nomor_kontrak,' . $user->id;
            $rules['posisi_ahli']            = 'required|string|max:100';
            $rules['instansi_asal']          = 'nullable|string|max:255';
            $rules['tanggal_mulai_magang']   = 'required|date';
            $rules['tanggal_selesai_magang'] = 'required|date|after:tanggal_mulai_magang';
        }

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:6';
        }

        $validated = $request->validate($rules);

        $updateData = [
            'name'   => $validated['name'],
            'bidang' => $validated['bidang'],
            'email'  => $validated['email'] ?? null,
        ];

        if ($user->isPegawai()) {
            $updateData['nip'] = $validated['nip'];
        } elseif ($user->isPemagang()) {
            $updateData['nim_nisn']               = $validated['nim_nisn'];
            $updateData['asal_sekolah']           = $validated['asal_sekolah'];
            $updateData['tanggal_mulai_magang']   = $validated['tanggal_mulai_magang'];
            $updateData['tanggal_selesai_magang'] = $validated['tanggal_selesai_magang'];
        } else {
            $updateData['nomor_kontrak']          = $validated['nomor_kontrak'];
            $updateData['nim_nisn']               = $validated['nomor_kontrak'];
            $updateData['posisi_ahli']            = $validated['posisi_ahli'];
            $updateData['instansi_asal']          = $validated['instansi_asal'] ?? null;
            $updateData['asal_sekolah']           = $validated['instansi_asal'] ?? null;
            $updateData['tanggal_mulai_magang']   = $validated['tanggal_mulai_magang'];
            $updateData['tanggal_selesai_magang'] = $validated['tanggal_selesai_magang'];
        }

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('admin.personel', ['tipe' => $user->tipe_user])
            ->with('success', "Data {$user->name} berhasil diperbarui.");
    }

    /**
     * Hapus Personel dan seluruh file terkait.
     */
    public function deletePersonel($id)
    {
        $user = User::findOrFail($id);
        if ($user->isAdmin()) {
            return back()->with('error', 'Akun Administrator tidak dapat dihapus.');
        }

        $tipe = $user->tipe_user;
        $nama = $user->name;

        // Hapus foto biometrik wajah
        if ($user->face_photo_path && Storage::disk('public')->exists($user->face_photo_path)) {
            Storage::disk('public')->delete($user->face_photo_path);
        }
        Storage::disk('public')->deleteDirectory('faces/' . $user->id);

        // Hapus foto absensi
        $attendances = $user->attendances()->whereNotNull('foto_path')->get();
        foreach ($attendances as $att) {
            if (Storage::disk('public')->exists($att->foto_path)) {
                Storage::disk('public')->delete($att->foto_path);
            }
        }
        Storage::disk('public')->deleteDirectory('absensi/' . $user->id);

        $user->attendances()->delete();
        $user->delete();

        return redirect()->route('admin.personel', ['tipe' => $tipe])
            ->with('success', "Data {$nama} berhasil dihapus.");
    }

    /**
     * Monitoring Pemagang Aktif (Redirect to unified Personel).
     */
    public function pemagang(Request $request)
    {
        return redirect()->route('admin.personel', array_merge($request->query(), ['tipe' => 'pemagang']));
    }

    /**
     * Monitoring Pegawai ASN Aktif (Redirect to unified Personel).
     */
    public function pegawai(Request $request)
    {
        return redirect()->route('admin.personel', array_merge($request->query(), ['tipe' => 'pegawai']));
    }

    /**
     * Hapus manual user pemagang (Redirects to deletePersonel).
     */
    public function deletePemagang($id)
    {
        return $this->deletePersonel($id);
    }

    /**
     * Hapus manual user pegawai (Redirects to deletePersonel).
     */
    public function deletePegawai($id)
    {
        return $this->deletePersonel($id);
    }

    /**
     * Reset Biometrik Wajah Pengguna (Pegawai atau Pemagang).
     */
    public function resetFace($id)
    {
        $user = User::findOrFail($id);

        if ($user->face_photo_path && Storage::disk('public')->exists($user->face_photo_path)) {
            Storage::disk('public')->delete($user->face_photo_path);
        }

        // Pastikan seluruh direktori faces milik user dihapus bersih
        Storage::disk('public')->deleteDirectory('faces/' . $user->id);

        $user->update([
            'face_photo_path'    => null,
            'face_registered_at' => null,
        ]);

        return back()->with('success', "Data biometrik wajah {$user->name} berhasil di-reset. Pengguna sekarang dapat mendaftarkan wajah baru.");
    }

    /**
     * Halaman Pengaturan Sistem.
     */
    public function pengaturan()
    {
        $settings = [
            'kantor_lat'               => AppSetting::get('kantor_lat', '3.5952'),
            'kantor_lng'               => AppSetting::get('kantor_lng', '98.6722'),
            'radius_maksimal'          => AppSetting::get('radius_maksimal', '50'),
            'jam_absen_harian_mulai'   => AppSetting::get('jam_absen_harian_mulai', '08:00'),
            'jam_absen_harian_selesai' => AppSetting::get('jam_absen_harian_selesai', '09:00'),
            'jam_absen_keluar_mulai'   => AppSetting::get('jam_absen_keluar_mulai', '16:00'),
            'jam_absen_keluar_selesai' => AppSetting::get('jam_absen_keluar_selesai', '17:30'),
            'apel_jam_mulai'           => AppSetting::get('apel_jam_mulai', '07:30'),
            'apel_jam_selesai'         => AppSetting::get('apel_jam_selesai', '08:00'),
            'apel_tenggang_menit'      => AppSetting::get('apel_tenggang_menit', '15'),
            'kode_akses_pegawai'       => AppSetting::get('kode_akses_pegawai', 'KOMINFO2026'),
            'tema_sistem'              => AppSetting::get('tema_sistem', 'dark'),
        ];

        return view('admin.pengaturan', compact('settings'));
    }

    /**
     * Update Pengaturan Sistem.
     */
    public function updatePengaturan(Request $request)
    {
        $request->validate([
            'kantor_lat'               => 'required|numeric|between:-90,90',
            'kantor_lng'               => 'required|numeric|between:-180,180',
            'radius_maksimal'          => 'required|integer|min:1|max:100000',
            'jam_absen_harian_mulai'   => 'required|date_format:H:i',
            'jam_absen_harian_selesai' => 'required|date_format:H:i|after:jam_absen_harian_mulai',
            'jam_absen_keluar_mulai'   => 'required|date_format:H:i',
            'jam_absen_keluar_selesai' => 'required|date_format:H:i|after:jam_absen_keluar_mulai',
            'apel_jam_mulai'           => 'required|date_format:H:i',
            'apel_jam_selesai'         => 'required|date_format:H:i|after:apel_jam_mulai',
            'apel_tenggang_menit'      => 'required|integer|min:0|max:120',
            'kode_akses_pegawai'       => 'required|string|min:4',
            'tema_sistem'              => 'nullable|in:dark,light',
        ], [
            'radius_maksimal.max'            => 'Batas radius maksimal tidak boleh melebihi 100.000 meter (100 km).',
            'jam_absen_harian_selesai.after' => 'Jam selesai harian harus lebih besar dari jam mulai.',
            'jam_absen_keluar_selesai.after' => 'Jam selesai keluar harian harus lebih besar dari jam mulai.',
            'apel_jam_selesai.after'         => 'Jam selesai apel harus lebih besar dari jam mulai apel.',
        ]);

        $keys = [
            'kantor_lat',
            'kantor_lng',
            'radius_maksimal',
            'jam_absen_harian_mulai',
            'jam_absen_harian_selesai',
            'jam_absen_keluar_mulai',
            'jam_absen_keluar_selesai',
            'apel_jam_mulai',
            'apel_jam_selesai',
            'apel_tenggang_menit',
            'kode_akses_pegawai',
            'tema_sistem',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                AppSetting::set($key, $request->input($key));
            }
        }

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    /**
     * Hapus record absensi dan file fotonya.
     */
    public function deleteAttendance($id)
    {
        $attendance = Attendance::findOrFail($id);

        if ($attendance->foto_path && Storage::disk('public')->exists($attendance->foto_path)) {
            Storage::disk('public')->delete($attendance->foto_path);
        }

        $attendance->delete();

        return back()->with('success', 'Data absensi berhasil dihapus.');
    }
}
