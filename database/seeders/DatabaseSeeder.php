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

        // ── Akun Demo (ASN, Pemagang, Ahli Bidang) ─────────────────────────────
        User::updateOrCreate(
            ['email' => 'asn@kominfo.go.id'],
            [
                'name'      => 'Demo Pegawai ASN',
                'email'     => 'asn@kominfo.go.id',
                'password'  => Hash::make('password'),
                'role'      => 'user',
                'tipe_user' => 'pegawai',
                'nip'       => '199001012020011001',
                'bidang'    => 'Bidang Aplikasi Informatika',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pemagang@kominfo.go.id'],
            [
                'name'                   => 'Demo Pemagang',
                'email'                  => 'pemagang@kominfo.go.id',
                'password'               => Hash::make('password'),
                'role'                   => 'user',
                'tipe_user'              => 'pemagang',
                'nim_nisn'               => '2101020001',
                'asal_sekolah'           => 'Universitas Sumatera Utara',
                'bidang'                 => 'Bidang Statistik & Persandian',
                'tanggal_mulai_magang'   => now('Asia/Jakarta')->subMonth()->toDateString(),
                'tanggal_selesai_magang' => now('Asia/Jakarta')->addMonths(2)->toDateString(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'ahlibidang@kominfo.go.id'],
            [
                'name'                   => 'Demo Ahli Bidang',
                'email'                  => 'ahlibidang@kominfo.go.id',
                'password'               => Hash::make('password'),
                'role'                   => 'user',
                'tipe_user'              => 'ahli_bidang',
                'nomor_kontrak'          => 'KTR-2026-001',
                'posisi_ahli'            => 'Tenaga Ahli Keamanan Siber',
                'bidang'                 => 'Bidang Persandian & Keamanan Informasi',
                'tanggal_mulai_magang'   => now('Asia/Jakarta')->subMonth()->toDateString(),
                'tanggal_selesai_magang' => now('Asia/Jakarta')->addMonths(6)->toDateString(),
            ]
        );

        // ── App Settings (Standar Operasional Diskominfo Provsu) ───────────────
        $settings = [
            'kantor_lat'               => '3.6016584',
            'kantor_lng'               => '98.6824084',
            'radius_maksimal'          => '50',
            'jam_absen_harian_mulai'   => '07:30',
            'jam_absen_harian_selesai' => '09:00',
            'jam_absen_keluar_mulai'   => '16:00',
            'jam_absen_keluar_selesai' => '17:30',
            'kode_akses_pegawai'       => 'KOMINFO2026',
            'apel_jam_mulai'           => '07:30',
            'apel_jam_selesai'         => '08:00',
            'apel_tenggang_menit'      => '15',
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
