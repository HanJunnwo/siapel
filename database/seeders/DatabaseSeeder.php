<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\ImportantDay;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin Utama ────────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@kominfo.go.id'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@kominfo.go.id',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'bidang'   => 'Administrator',
            ]
        );

        // ── 3 Akun Demo (ASN, Pemagang, Ahli Bidang) ───────────────────────────
        User::updateOrCreate(
            ['email' => 'asn.demo@kominfo.go.id'],
            [
                'name'      => 'Budi Santoso, S.Kom',
                'nip'       => '199001012020121001',
                'email'     => 'asn.demo@kominfo.go.id',
                'no_hp'     => '081234567801',
                'bidang'    => 'Bidang Aplikasi Informatika',
                'password'  => Hash::make('password'),
                'role'      => 'user',
                'tipe_user' => 'pegawai',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pemagang.demo@kominfo.go.id'],
            [
                'name'                   => 'Siti Rahma',
                'nim_nisn'               => '2108107010001',
                'asal_sekolah'           => 'Universitas Sumatera Utara',
                'bidang'                 => 'Bidang Pengelolaan Informasi Publik',
                'tanggal_mulai_magang'   => now('Asia/Jakarta')->subMonth()->toDateString(),
                'tanggal_selesai_magang' => now('Asia/Jakarta')->addMonths(3)->toDateString(),
                'email'                  => 'pemagang.demo@kominfo.go.id',
                'no_hp'                  => '081234567802',
                'password'               => Hash::make('password'),
                'role'                   => 'user',
                'tipe_user'              => 'pemagang',
            ]
        );

        User::updateOrCreate(
            ['email' => 'ahli.demo@kominfo.go.id'],
            [
                'name'                   => 'Andi Wijaya, M.T',
                'nomor_kontrak'          => 'KTR/KOMINFO/2026/01',
                'posisi_ahli'            => 'Tenaga Ahli Keamanan Siber',
                'instansi_asal'          => 'Independen / Konsultan IT',
                'bidang'                 => 'Bidang Persandian dan Keamanan Informasi',
                'tanggal_mulai_magang'   => now('Asia/Jakarta')->subMonth()->toDateString(),
                'tanggal_selesai_magang' => now('Asia/Jakarta')->addMonths(6)->toDateString(),
                'email'                  => 'ahli.demo@kominfo.go.id',
                'no_hp'                  => '081234567803',
                'password'               => Hash::make('password'),
                'role'                   => 'user',
                'tipe_user'              => 'ahli_bidang',
            ]
        );

        // ── App Settings (Standar Operasional Diskominfo Provsu) ───────────────
        $settings = [
            'kantor_lat'               => '3.6016584',
            'kantor_lng'               => '98.6824084',
            'radius_maksimal'          => '50',
            'jam_absen_harian_mulai'   => '07:30',
            'jam_absen_harian_selesai' => '09:00',
            'kode_akses_pegawai'       => 'KOMINFO2026',
            'apel_jam_mulai'           => '07:30',
            'apel_jam_selesai'         => '08:00',
            'tema_sistem'              => 'dark',
            'face_min_similarity'      => '60',
        ];

        foreach ($settings as $key => $value) {
            AppSetting::set($key, $value);
        }

        // ── Upacara Resmi Kedinasan & Hari Libur Nasional Resmi (SKB 3 Menteri) ──
        $currentYear = (int) now('Asia/Jakarta')->year;
        \App\Services\HolidayService::seedOfficialCeremonies($currentYear);
        \App\Services\HolidayService::seedNationalHolidays($currentYear);
    }
}
