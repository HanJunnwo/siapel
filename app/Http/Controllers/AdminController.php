<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Models\AppSetting;
use App\Models\Attendance;
use App\Models\ImportantDay;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Dashboard ringkasan Admin.
     */
    public function dashboard()
    {
        // ── Auto-delete hari penting yang sudah lewat dari hari ini / sudah berakhir ──
        ImportantDay::purgePastEvents();

        $today = Carbon::today('Asia/Jakarta')->toDateString();

        $stats = [
            'total_today'     => Attendance::whereDate('tanggal', $today)->count(),
            'apel_today'      => Attendance::whereDate('tanggal', $today)->where('jenis', 'apel')->count(),
            'hari_penting_today' => Attendance::whereDate('tanggal', $today)->where('jenis', 'hari_penting')->count(),
            'harian_today'    => Attendance::whereDate('tanggal', $today)->where('jenis', 'harian')->count(),
            'total_pegawai'   => User::where('tipe_user', 'pegawai')->count(),
            'total_pemagang'  => User::where('tipe_user', 'pemagang')->count(),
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
     * Rekap dan Laporan Absensi lengkap dengan filter, pencarian, dan pagination.
     */
    public function rekap(Request $request)
    {
        $query = Attendance::with(['user', 'importantDay'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('checked_in_at', 'desc');

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('tipe_user')) {
            $query->whereHas('user', fn($q) => $q->where('tipe_user', $request->tipe_user));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('nim_nisn', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%");
            });
        }

        // Base query for quick-switch role counts
        $countQuery = Attendance::query();
        if ($request->filled('tanggal_dari')) {
            $countQuery->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $countQuery->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }
        if ($request->filled('jenis')) {
            $countQuery->where('jenis', $request->jenis);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $countQuery->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('nim_nisn', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%");
            });
        }

        $counts = [
            'total'    => (clone $countQuery)->count(),
            'pegawai'  => (clone $countQuery)->whereHas('user', fn($q) => $q->where('tipe_user', 'pegawai'))->count(),
            'pemagang' => (clone $countQuery)->whereHas('user', fn($q) => $q->where('tipe_user', 'pemagang'))->count(),
        ];

        $attendances = $query->paginate(15)->withQueryString();

        return view('admin.rekap', compact('attendances', 'counts'));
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
     * Monitoring Pemagang Aktif.
     */
    public function pemagang(Request $request)
    {
        $query = User::where('tipe_user', 'pemagang')
            ->withCount('attendances')
            ->orderBy('tanggal_selesai_magang', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nim_nisn', 'like', "%{$search}%")
                  ->orWhere('asal_sekolah', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $pemagang = $query->paginate(15)->withQueryString();

        return view('admin.pemagang', compact('pemagang'));
    }

    /**
     * Monitoring Pegawai ASN Aktif.
     */
    public function pegawai(Request $request)
    {
        $query = User::where('tipe_user', 'pegawai')
            ->withCount('attendances')
            ->orderBy('name', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $pegawai = $query->paginate(15)->withQueryString();

        return view('admin.pegawai', compact('pegawai'));
    }

    /**
     * Hapus manual user pemagang beserta seluruh foto dan riwayat absensinya.
     */
    public function deletePemagang($id)
    {
        $user = User::findOrFail($id);
        if (!$user->isPemagang()) {
            return back()->with('error', 'Hanya data pemagang yang dapat dihapus dari menu ini.');
        }

        // Hapus foto wajah registrasi jika ada
        if ($user->face_photo_path && Storage::disk('public')->exists($user->face_photo_path)) {
            Storage::disk('public')->delete($user->face_photo_path);
        }

        // Hapus foto absensi dari storage
        $attendances = $user->attendances()->whereNotNull('foto_path')->get();
        foreach ($attendances as $att) {
            if (Storage::disk('public')->exists($att->foto_path)) {
                Storage::disk('public')->delete($att->foto_path);
            }
        }

        $folder = "absensi/{$user->id}";
        if (Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->deleteDirectory($folder);
        }

        $nama = $user->name;
        $user->delete();

        return back()->with('success', "Data pemagang {$nama} beserta seluruh riwayat dan foto absensinya berhasil dihapus.");
    }

    /**
     * Hapus manual user pegawai beserta seluruh foto dan riwayat absensinya.
     */
    public function deletePegawai($id)
    {
        $user = User::findOrFail($id);
        if (!$user->isPegawai()) {
            return back()->with('error', 'Hanya data pegawai ASN yang dapat dihapus dari menu ini.');
        }

        if ($user->face_photo_path && Storage::disk('public')->exists($user->face_photo_path)) {
            Storage::disk('public')->delete($user->face_photo_path);
        }

        $attendances = $user->attendances()->whereNotNull('foto_path')->get();
        foreach ($attendances as $att) {
            if (Storage::disk('public')->exists($att->foto_path)) {
                Storage::disk('public')->delete($att->foto_path);
            }
        }

        $folder = "absensi/{$user->id}";
        if (Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->deleteDirectory($folder);
        }

        $nama = $user->name;
        $user->delete();

        return back()->with('success', "Data pegawai {$nama} berhasil dihapus.");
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
            'apel_jam_mulai'           => AppSetting::get('apel_jam_mulai', '07:30'),
            'apel_jam_selesai'         => AppSetting::get('apel_jam_selesai', '08:00'),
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
            'apel_jam_mulai'           => 'required|date_format:H:i',
            'apel_jam_selesai'         => 'required|date_format:H:i|after:apel_jam_mulai',
            'kode_akses_pegawai'       => 'required|string|min:4',
            'tema_sistem'              => 'nullable|in:dark,light',
        ], [
            'radius_maksimal.max'            => 'Batas radius maksimal tidak boleh melebihi 100.000 meter (100 km).',
            'jam_absen_harian_selesai.after' => 'Jam selesai harian harus lebih besar dari jam mulai.',
            'apel_jam_selesai.after'         => 'Jam selesai apel harus lebih besar dari jam mulai apel.',
        ]);

        $keys = [
            'kantor_lat',
            'kantor_lng',
            'radius_maksimal',
            'jam_absen_harian_mulai',
            'jam_absen_harian_selesai',
            'apel_jam_mulai',
            'apel_jam_selesai',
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
