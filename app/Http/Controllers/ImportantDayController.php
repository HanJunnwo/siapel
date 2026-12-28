<?php

namespace App\Http\Controllers;

use App\Models\ImportantDay;
use App\Models\User;
use App\Services\ImportantDayReminderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ImportantDayController extends Controller
{
    /**
     * Tampilkan daftar seluruh hari penting.
     */
    public function index(Request $request)
    {
        $today = now('Asia/Jakarta')->toDateString();
        $query = ImportantDay::withCount(['attendances', 'reminders'])->orderBy('tanggal', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_acara', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('target_user')) {
            $query->where('target_user', $request->target_user);
        }

        if ($request->status === 'mendatang') {
            $query->whereDate('tanggal', '>=', $today);
        } elseif ($request->status === 'riwayat') {
            $query->whereDate('tanggal', '<', $today);
        }

        $events = $query->paginate(15)->withQueryString();

        $counts = [
            'total'     => ImportantDay::count(),
            'mendatang' => ImportantDay::whereDate('tanggal', '>=', $today)->count(),
            'riwayat'   => ImportantDay::whereDate('tanggal', '<', $today)->count(),
        ];

        return view('admin.hari-penting.index', compact('events', 'counts'));
    }

    /**
     * Generate otomatis seluruh upacara resmi kedinasan dan hari libur nasional untuk tahun berjalan.
     */
    public function generateOfficialCeremonies(Request $request)
    {
        $currentYear = (int) now('Asia/Jakarta')->year;
        $ceremoniesCount = \App\Services\HolidayService::seedOfficialCeremonies($currentYear);
        $holidaysCount = \App\Services\HolidayService::seedNationalHolidays($currentYear);

        return redirect()->route('admin.hari-penting.index')->with('success', "Berhasil mensinkronkan {$ceremoniesCount} Upacara Resmi Kedinasan dan {$holidaysCount} Hari Libur Nasional tahun {$currentYear}.");
    }

    /**
     * Tampilkan form tambah hari penting.
     */
    public function create()
    {
        return view('admin.hari-penting.create');
    }

    /**
     * Simpan jadwal hari penting baru.
     */
    public function store(Request $request, ImportantDayReminderService $reminderService)
    {
        $request->validate([
            'nama_acara'     => 'required|string|max:255',
            'tanggal'        => 'required|date',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
            'target_user'    => 'required|in:semua,pegawai_saja',
            'keterangan'     => 'nullable|string',
            'reminder_days'  => ['nullable', Rule::in(['none', '1', '2', '2,1'])],
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $data = $request->only(['nama_acara', 'tanggal', 'jam_mulai', 'jam_selesai', 'target_user', 'keterangan']);
        $data['reminder_days'] = $request->input('reminder_days', '1') ?: '1';

        $hariPenting = ImportantDay::create($data);
        $reminderSummary = $reminderService->sendDueReminders(onlyEventId: $hariPenting->id);

        $msg = 'Jadwal Hari Penting berhasil ditambahkan.';
        if ($reminderSummary['sent'] > 0) {
            $msg .= " Email pengingat otomatis terkirim ke {$reminderSummary['sent']} peserta.";
        } elseif ($reminderSummary['failed'] > 0) {
            $msg .= ' Namun pengiriman email pengingat gagal — periksa konfigurasi SMTP di .env.';
        }

        return redirect()->route('admin.hari-penting.index')->with('success', $msg);
    }

    /**
     * Tampilkan detail peserta & status absensi (sudah absen & belum absen) untuk hari penting tertentu.
     */
    public function show(Request $request, $id)
    {
        $hariPenting = ImportantDay::findOrFail($id);

        // Subquery closure presensi spesifik acara hari penting ini
        $attSubquery = function ($q) use ($hariPenting) {
            $q->where('important_day_id', $hariPenting->id)
              ->orWhere(function ($sub) use ($hariPenting) {
                  $sub->where('jenis', 'hari_penting')
                      ->whereDate('tanggal', $hariPenting->tanggal);
              });
        };

        // Query dasar peserta wajib hadir (non-admin)
        $baseTargetQuery = User::where('role', '!=', 'admin');
        if ($hariPenting->target_user === 'pegawai_saja') {
            $baseTargetQuery->where('tipe_user', 'pegawai');
        } else {
            $baseTargetQuery->where(function ($q) {
                $q->whereIn('tipe_user', ['pegawai', 'pemagang', 'ahli_bidang'])
                  ->orWhereNull('tipe_user');
            });
        }

        // Kalkulasi Statistik Keseluruhan
        $totalTarget   = (clone $baseTargetQuery)->count();
        $totalHadir    = (clone $baseTargetQuery)->whereHas('attendances', $attSubquery)->count();
        $totalBelum    = max(0, $totalTarget - $totalHadir);
        $rate          = $totalTarget > 0 ? round(($totalHadir / $totalTarget) * 100, 1) : 0;
        $countPegawai    = (clone $baseTargetQuery)->where('tipe_user', 'pegawai')->count();
        $countPemagang   = (clone $baseTargetQuery)->where('tipe_user', 'pemagang')->count();
        $countAhliBidang = (clone $baseTargetQuery)->where('tipe_user', 'ahli_bidang')->count();

        // Query peserta dengan relasi attendance
        $usersQuery = (clone $baseTargetQuery)->with(['attendances' => $attSubquery]);

        // Filter: Tipe User (Pegawai ASN vs Pemagang vs Ahli Bidang)
        if ($request->filled('tipe_user') && in_array($request->tipe_user, ['pegawai', 'pemagang', 'ahli_bidang'])) {
            $usersQuery->where('tipe_user', $request->tipe_user);
        }

        // Filter: Status Absensi (sudah absen vs belum absen)
        if ($request->status === 'hadir') {
            $usersQuery->whereHas('attendances', $attSubquery);
        } elseif ($request->status === 'belum') {
            $usersQuery->whereDoesntHave('attendances', $attSubquery);
        }

        // Filter: Pencarian Nama / NIP / NIM / Bidang / Instansi
        if ($request->filled('search')) {
            $search = trim($request->search);
            $usersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('nim_nisn', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%")
                  ->orWhere('asal_sekolah', 'like', "%{$search}%");
            });
        }

        $users = $usersQuery->orderBy('name', 'asc')->paginate(25)->withQueryString();

        $stats = [
            'totalTarget'   => $totalTarget,
            'totalHadir'    => $totalHadir,
            'totalBelum'    => $totalBelum,
            'rate'          => $rate,
            'countPegawai'    => $countPegawai,
            'countPemagang'   => $countPemagang,
            'countAhliBidang' => $countAhliBidang,
        ];

        return view('admin.hari-penting.show', compact('hariPenting', 'users', 'stats'));
    }

    /**
     * Tampilkan form edit hari penting.
     */
    public function edit($id)
    {
        $hariPenting = ImportantDay::findOrFail($id);
        return view('admin.hari-penting.edit', compact('hariPenting'));
    }

    /**
     * Perbarui jadwal hari penting.
     */
    public function update(Request $request, $id, ImportantDayReminderService $reminderService)
    {
        $hariPenting = ImportantDay::findOrFail($id);

        $now = now('Asia/Jakarta');
        $todayDate = $now->toDateString();
        $currentTime = $now->format('H:i');

        $request->validate([
            'nama_acara'     => 'required|string|max:255',
            'tanggal'        => 'required|date|after_or_equal:' . $todayDate,
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
            'target_user'    => 'required|in:semua,pegawai_saja',
            'keterangan'     => 'nullable|string',
            'reminder_days'  => ['nullable', Rule::in(['none', '1', '2', '2,1'])],
        ], [
            'tanggal.after_or_equal' => 'Tanggal acara tidak boleh berupa tanggal yang sudah lewat dari hari ini.',
            'jam_selesai.after'      => 'Jam selesai presensi harus lebih besar dari jam mulai.',
        ]);

        if ($request->tanggal === $todayDate && $request->jam_selesai <= $currentTime) {
            return back()->withErrors(['jam_selesai' => "Untuk jadwal hari ini, jam selesai presensi harus lebih besar dari waktu saat ini ({$currentTime} WIB)."])->withInput();
        }

        $data = $request->only(['nama_acara', 'tanggal', 'jam_mulai', 'jam_selesai', 'target_user', 'keterangan']);
        $data['reminder_days'] = $request->input('reminder_days', '1') ?: '1';

        $hariPenting->update($data);
        $reminderSummary = $reminderService->sendDueReminders(onlyEventId: $hariPenting->id);

        $msg = 'Jadwal Hari Penting berhasil diperbarui.';
        if ($reminderSummary['sent'] > 0) {
            $msg .= " Email pengingat otomatis terkirim ke {$reminderSummary['sent']} peserta.";
        }

        return redirect()->route('admin.hari-penting.index')->with('success', $msg);
    }

    /**
     * Kirim email pengingat secara manual dari Admin untuk jadwal hari penting mendatang.
     */
    public function sendReminder($id, ImportantDayReminderService $reminderService)
    {
        $hariPenting = ImportantDay::findOrFail($id);

        if ($hariPenting->tanggal->lt(now('Asia/Jakarta')->startOfDay())) {
            return redirect()->route('admin.hari-penting.index')->with('error', 'Acara ini sudah lewat sehingga pengingat tidak dapat dikirim.');
        }

        $result = $reminderService->sendManualNow($hariPenting);

        if ($result['sent'] > 0) {
            return redirect()->route('admin.hari-penting.index')->with(
                'success',
                "Email pengingat '{$hariPenting->nama_acara}' berhasil dikirim ke {$result['sent']} peserta"
                . ($result['skipped'] > 0 ? " ({$result['skipped']} sudah pernah menerima / email tidak valid)." : '.')
            );
        }

        if ($result['failed'] > 0) {
            return redirect()->route('admin.hari-penting.index')->with(
                'error',
                "Gagal mengirim email pengingat ({$result['failed']} gagal). Periksa konfigurasi MAIL_* / SMTP di .env."
            );
        }

        return redirect()->route('admin.hari-penting.index')->with(
            'info',
            'Tidak ada email baru yang dikirim (seluruh peserta ber-email sudah menerima pengingat atau belum ada peserta dengan email).'
        );
    }

    /**
     * Hapus jadwal hari penting.
     */
    public function destroy($id)
    {
        $hariPenting = ImportantDay::findOrFail($id);
        $hariPenting->delete();

        return redirect()->route('admin.hari-penting.index')->with('success', 'Jadwal Hari Penting berhasil dihapus.');
    }
}
