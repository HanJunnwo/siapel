<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Attendance;
use App\Models\ImportantDay;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function dashboard()
    {
        $user     = Auth::user();
        $settings = AppSetting::asArray();
        $now      = Carbon::now('Asia/Jakarta');
        $todayDate  = $now->toDateString();
        $currentTime = $now->format('H:i');
        $dayOfWeek   = $now->dayOfWeek; // 0=Sun, 1=Mon ... 6=Sat

        $activeSchedules = [];

        // ── 1. Absen Apel Pagi (jenis = 'apel') ──────────────────────────────
        $apelMulai   = $settings['apel_jam_mulai'];
        $apelSelesai = $settings['apel_jam_selesai'];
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
            $jamHarianMulai   = $settings['jam_absen_harian_mulai'];
            $jamHarianSelesai = $settings['jam_absen_harian_selesai'];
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

        return view('user.dashboard', compact(
            'user', 'activeSchedules', 'canAbsenNow', 'todayAttendances', 'settings'
        ));
    }

    public function riwayat(Request $request)
    {
        $user  = Auth::user();
        $query = Attendance::with('importantDay')
            ->where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('checked_in_at', 'desc');

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        } else {
            $query->whereYear('tanggal', Carbon::now('Asia/Jakarta')->year);
        }

        $attendances = $query->paginate(20)->withQueryString();

        return view('user.riwayat', compact('user', 'attendances'));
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
