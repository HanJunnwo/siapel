<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\InternCleanupService;
use App\Services\OtpService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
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
     * Normalisasi nomor HP menjadi digit saja.
     */
    private function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? '';
    }

    /**
     * Verifikasi kode OTP registrasi dari cache.
     */
    private function verifyOtp(string $noHp, string $otp): void
    {
        $cachedOtp = Cache::get("otp_register_{$noHp}");

        if (!$cachedOtp || !hash_equals((string) $cachedOtp, trim($otp))) {
            throw ValidationException::withMessages([
                'otp' => ['Kode OTP tidak valid atau sudah kedaluwarsa. Silakan kirim ulang OTP.'],
            ]);
        }

        Cache::forget("otp_register_{$noHp}");
    }

    /**
     * Aturan validasi bersama untuk nomor HP (08 + 9..11 digit = total 11..13 digit angka) dan kode OTP.
     */
    private function phoneOtpRules(): array
    {
        return [
            'no_hp' => ['required', 'string', 'regex:/^08[0-9]{9,11}$/'],
            'otp'   => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
        ];
    }

    /**
     * Pesan error validasi bersama untuk nomor HP dan kode OTP.
     */
    private function phoneOtpMessages(): array
    {
        return [
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex'    => 'Nomor HP harus diawali 08 dan diikuti 9 sampai 11 digit angka.',
            'otp.required'   => 'Kode OTP wajib diisi.',
            'otp.size'       => 'Kode OTP harus 6 digit.',
            'otp.regex'      => 'Kode OTP hanya boleh berisi angka.',
        ];
    }

    /**
     * Kirim kode OTP 6 digit ke WhatsApp / SMS nomor HP untuk verifikasi registrasi.
     */
    public function sendOtp(Request $request, OtpService $otpService)
    {
        $request->validate([
            'no_hp' => ['required', 'string', 'regex:/^08[0-9]{9,11}$/'],
        ], [
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex'    => 'Nomor HP harus diawali 08 dan diikuti 9 sampai 11 digit angka.',
        ]);

        $noHp = $this->normalizePhone($request->input('no_hp'));
        if (!preg_match('/^08[0-9]{9,11}$/', $noHp)) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP harus diawali 08 dan diikuti 9 sampai 11 digit angka.',
            ], 422);
        }

        $cooldownKey = "otp_cooldown_{$noHp}";
        if (Cache::has($cooldownKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Tunggu 60 detik sebelum mengirim ulang kode OTP.',
            ], 429);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $delivery = $otpService->send($noHp, $otp);

        if (!$delivery['sent']) {
            return response()->json([
                'success' => false,
                'message' => $delivery['error'] ?? 'Gagal mengirim kode OTP ke WhatsApp/SMS.',
            ], $delivery['configured'] ? 502 : 503);
        }

        Cache::put("otp_register_{$noHp}", $otp, now()->addMinutes(5));
        Cache::put($cooldownKey, true, now()->addSeconds(60));

        Log::info("OTP registrasi Siapel berhasil dikirim ke {$noHp}");

        return response()->json([
            'success' => true,
            'message' => 'Kode OTP telah dikirim ke WhatsApp/SMS nomor Anda (berlaku 5 menit).',
        ]);
    }

    /**
     * Registrasi khusus Pegawai (tipe_user = pegawai).
     */
    public function registerPegawai(Request $request)
    {
        $request->validate(array_merge([
            'name'     => 'required|string|max:255',
            'nip'      => 'required|string|max:30|unique:users,nip',
            'email'    => 'nullable|email|max:255|unique:users,email',
            'bidang'   => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ], $this->phoneOtpRules()), array_merge([
            'nip.unique'         => 'NIP ini telah terdaftar dalam sistem.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ], $this->phoneOtpMessages()));

        $noHp = $this->normalizePhone($request->no_hp);
        $this->verifyOtp($noHp, $request->otp);

        $user = User::create([
            'name'      => $request->name,
            'nip'       => $request->nip,
            'email'     => $request->email,
            'no_hp'     => $noHp,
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
        $request->validate(array_merge([
            'name'                   => 'required|string|max:255',
            'nim_nisn'               => 'required|string|max:50',
            'asal_sekolah'           => 'required|string|max:255',
            'bidang'                 => 'required|string|max:255',
            'tanggal_mulai_magang'   => 'required|date',
            'tanggal_selesai_magang' => 'required|date|after:tanggal_mulai_magang',
            'email'                  => 'nullable|email|max:255|unique:users,email',
            'password'               => 'required|string|min:6|confirmed',
        ], $this->phoneOtpRules()), array_merge([
            'tanggal_selesai_magang.after' => 'Tanggal selesai magang harus setelah tanggal mulai.',
            'password.confirmed'           => 'Konfirmasi password tidak cocok.',
        ], $this->phoneOtpMessages()));

        $today = Carbon::today('Asia/Jakarta');
        if (Carbon::parse($request->tanggal_selesai_magang)->lt($today)) {
            throw ValidationException::withMessages([
                'tanggal_selesai_magang' => ['Tanggal selesai magang tidak boleh di masa lalu.'],
            ]);
        }

        $noHp = $this->normalizePhone($request->no_hp);
        $this->verifyOtp($noHp, $request->otp);

        $user = User::create([
            'name'                   => $request->name,
            'nim_nisn'               => $request->nim_nisn,
            'asal_sekolah'           => $request->asal_sekolah,
            'bidang'                 => $request->bidang,
            'tanggal_mulai_magang'   => $request->tanggal_mulai_magang,
            'tanggal_selesai_magang' => $request->tanggal_selesai_magang,
            'email'                  => $request->email,
            'no_hp'                  => $noHp,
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
        $request->validate(array_merge([
            'name'                     => 'required|string|max:255',
            'instansi_asal'            => 'nullable|string|max:255',
            'bidang'                   => 'required|string|max:255',
            'tanggal_mulai_kontrak'    => 'required|date',
            'tanggal_selesai_kontrak'  => 'required|date|after:tanggal_mulai_kontrak',
            'email'                    => 'nullable|email|max:255|unique:users,email',
            'password'                 => 'required|string|min:6|confirmed',
        ], $this->phoneOtpRules()), array_merge([
            'tanggal_selesai_kontrak.after' => 'Tanggal selesai kontrak harus setelah tanggal mulai kontrak.',
            'password.confirmed'            => 'Konfirmasi password tidak cocok.',
        ], $this->phoneOtpMessages()));

        $today = Carbon::today('Asia/Jakarta');
        if (Carbon::parse($request->tanggal_selesai_kontrak)->lt($today)) {
            throw ValidationException::withMessages([
                'tanggal_selesai_kontrak' => ['Tanggal selesai masa kontrak tidak boleh di masa lalu.'],
            ]);
        }

        $noHp = $this->normalizePhone($request->no_hp);
        $this->verifyOtp($noHp, $request->otp);

        $user = User::create([
            'name'                   => $request->name,
            'nomor_kontrak'          => null,
            'nim_nisn'               => null,
            'posisi_ahli'            => $request->bidang,
            'instansi_asal'          => $request->instansi_asal,
            'asal_sekolah'           => $request->instansi_asal,
            'bidang'                 => $request->bidang,
            'tanggal_mulai_magang'   => $request->tanggal_mulai_kontrak,
            'tanggal_selesai_magang' => $request->tanggal_selesai_kontrak,
            'email'                  => $request->email,
            'no_hp'                  => $noHp,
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
