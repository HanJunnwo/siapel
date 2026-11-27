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
                  ->orWhere('nomor_kontrak', 'like', "%{$search}%")
                  ->orWhere('posisi_ahli', 'like', "%{$search}%")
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
                  ->orWhere('nomor_kontrak', 'like', "%{$search}%")
                  ->orWhere('posisi_ahli', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%");
            });
        }

        $counts = [
            'total'       => (clone $countQuery)->count(),
            'pegawai'     => (clone $countQuery)->whereHas('user', fn($q) => $q->where('tipe_user', 'pegawai'))->count(),
            'pemagang'    => (clone $countQuery)->whereHas('user', fn($q) => $q->where('tipe_user', 'pemagang'))->count(),
            'ahli_bidang' => (clone $countQuery)->whereHas('user', fn($q) => $q->where('tipe_user', 'ahli_bidang'))->count(),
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
