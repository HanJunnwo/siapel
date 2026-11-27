<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\User;
use App\Services\InternCleanupService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi login (NIP, NIM/NISN, atau Email).
     */
    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required'    => 'NIP, NIM/NISN, atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($request->input('login'));

        // Cari user berdasarkan email, nip, atau nim_nisn
        $user = User::where('email', $loginInput)
            ->orWhere('nip', $loginInput)
            ->orWhere('nim_nisn', $loginInput)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => ['Kredensial yang diberikan tidak cocok dengan data kami.'],
            ]);
        }

        // Jika pemagang, cek apakah periode magang sudah berakhir
        if ($user->isPemagang() && $user->tanggal_selesai_magang) {
            $today = Carbon::today('Asia/Jakarta');
            if ($user->tanggal_selesai_magang->lt($today)) {
                // Jalankan cleanup service untuk menghapus data pemagang expired
                app(InternCleanupService::class)->cleanup();

                throw ValidationException::withMessages([
                    'login' => ['Masa magang Anda telah berakhir. Akun dan data absensi telah dinonaktifkan sesuai kebijakan dinas.'],
                ]);
            }
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))->with('success', "Selamat datang kembali, {$user->name}!");
        }

        return redirect()->intended(route('user.dashboard'))->with('success', "Selamat datang kembali, {$user->name}!");
    }

    /**
     * Tampilkan form registrasi.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Registrasi khusus Pegawai (tipe_user = pegawai).
     */
    public function registerPegawai(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'nip'        => 'required|string|max:30|unique:users,nip',
            'email'      => 'nullable|email|max:255|unique:users,email',
            'bidang'     => 'required|string|max:255',
            'password'   => 'required|string|min:6|confirmed',
            'kode_akses' => 'required|string',
        ], [
            'nip.unique'           => 'NIP ini telah terdaftar dalam sistem.',
            'password.confirmed'   => 'Konfirmasi password tidak cocok.',
            'kode_akses.required'  => 'Kode Akses Pegawai wajib diisi untuk verifikasi ASN.',
        ]);

        // Verifikasi Kode Akses Pegawai dari Admin Settings
        $validToken = AppSetting::get('kode_akses_pegawai', 'KOMINFO2026');
        if ($request->kode_akses !== $validToken) {
            throw ValidationException::withMessages([
                'kode_akses' => ['Kode Akses Pegawai tidak cocok dengan pengaturan sistem Kominfo Sumut. Hubungi Admin Bidang.'],
            ]);
        }

        $user = User::create([
            'name'      => $request->name,
            'nip'       => $request->nip,
            'email'     => $request->email,
            'bidang'    => $request->bidang,
            'password'  => Hash::make($request->password),
            'role'      => 'user',
            'tipe_user' => 'pegawai',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard')->with('success', 'Pendaftaran Pegawai berhasil! Selamat bertugas di Kominfo Sumut.');
    }

    /**
     * Registrasi khusus Pemagang (tipe_user = pemagang).
     */
    public function registerPemagang(Request $request)
    {
        $request->validate([
            'name'                   => 'required|string|max:255',
            'nim_nisn'               => 'required|string|max:50',
            'asal_sekolah'           => 'required|string|max:255',
            'bidang'                 => 'required|string|max:255',
            'tanggal_mulai_magang'   => 'required|date',
            'tanggal_selesai_magang' => 'required|date|after:tanggal_mulai_magang',
            'email'                  => 'nullable|email|max:255|unique:users,email',
            'password'               => 'required|string|min:6|confirmed',
        ], [
            'tanggal_selesai_magang.after' => 'Tanggal selesai magang harus setelah tanggal mulai.',
            'password.confirmed'           => 'Konfirmasi password tidak cocok.',
        ]);

        $today = Carbon::today('Asia/Jakarta');
        if (Carbon::parse($request->tanggal_selesai_magang)->lt($today)) {
            throw ValidationException::withMessages([
                'tanggal_selesai_magang' => ['Tanggal selesai magang tidak boleh di masa lalu.'],
            ]);
        }

        $user = User::create([
            'name'                   => $request->name,
            'nim_nisn'               => $request->nim_nisn,
            'asal_sekolah'           => $request->asal_sekolah,
            'bidang'                 => $request->bidang,
            'tanggal_mulai_magang'   => $request->tanggal_mulai_magang,
            'tanggal_selesai_magang' => $request->tanggal_selesai_magang,
            'email'                  => $request->email,
            'password'               => Hash::make($request->password),
            'role'                   => 'user',
            'tipe_user'              => 'pemagang',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard')->with('success', 'Pendaftaran Pemagang berhasil! Selamat datang di Kominfo Sumut.');
    }

    /**
     * Registrasi khusus Ahli Bidang / Tenaga Ahli (tipe_user = ahli_bidang).
     */
    public function registerAhliBidang(Request $request)
    {
        $request->validate([
            'name'                     => 'required|string|max:255',
            'nomor_kontrak'            => 'required|string|max:50|unique:users,nomor_kontrak',
            'posisi_ahli'              => 'required|string|max:100',
            'instansi_asal'            => 'nullable|string|max:255',
            'bidang'                   => 'required|string|max:255',
            'tanggal_mulai_kontrak'    => 'required|date',
            'tanggal_selesai_kontrak'  => 'required|date|after:tanggal_mulai_kontrak',
            'email'                    => 'nullable|email|max:255|unique:users,email',
            'password'                 => 'required|string|min:6|confirmed',
            'kode_akses'               => 'required|string',
        ], [
            'nomor_kontrak.unique'          => 'Nomor Kontrak / ID Tenaga Ahli ini telah terdaftar dalam sistem.',
            'tanggal_selesai_kontrak.after' => 'Tanggal selesai kontrak harus setelah tanggal mulai kontrak.',
            'password.confirmed'            => 'Konfirmasi password tidak cocok.',
            'kode_akses.required'           => 'Kode Akses Tenaga Ahli wajib diisi untuk verifikasi dinas.',
        ]);

        // Verifikasi Kode Akses dari Admin Settings
        $validToken = AppSetting::get('kode_akses_pegawai', 'KOMINFO2026');
        if ($request->kode_akses !== $validToken) {
            throw ValidationException::withMessages([
                'kode_akses' => ['Kode Akses tidak cocok dengan pengaturan sistem Kominfo Sumut. Hubungi Admin Bidang.'],
            ]);
        }

        $today = Carbon::today('Asia/Jakarta');
        if (Carbon::parse($request->tanggal_selesai_kontrak)->lt($today)) {
            throw ValidationException::withMessages([
                'tanggal_selesai_kontrak' => ['Tanggal selesai masa kontrak tidak boleh di masa lalu.'],
            ]);
        }

        $user = User::create([
            'name'                   => $request->name,
            'nomor_kontrak'          => $request->nomor_kontrak,
            'nim_nisn'               => $request->nomor_kontrak,
            'posisi_ahli'            => $request->posisi_ahli,
            'instansi_asal'          => $request->instansi_asal,
            'asal_sekolah'           => $request->instansi_asal,
            'bidang'                 => $request->bidang,
            'tanggal_mulai_magang'   => $request->tanggal_mulai_kontrak,
            'tanggal_selesai_magang' => $request->tanggal_selesai_kontrak,
            'email'                  => $request->email,
            'password'               => Hash::make($request->password),
            'role'                   => 'user',
            'tipe_user'              => 'ahli_bidang',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard')->with('success', 'Pendaftaran Ahli Bidang berhasil! Selamat bertugas di Kominfo Sumut.');
    }

    /**
     * Logout user.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem Siapel.');
    }
}
