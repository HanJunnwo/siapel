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
        // ── Admin ─────────────────────────────────────────────────────────────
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

        // ── Contoh Pegawai ────────────────────────────────────────────────────
        User::updateOrCreate(
            ['nip' => '198501012010011001'],
            [
                'name'      => 'Budi Santoso',
                'nip'       => '198501012010011001',
                'bidang'    => 'Bidang Aptika',
                'tipe_user' => 'pegawai',
                'role'      => 'user',
                'password'  => Hash::make('password'),
            ]
        );

        // ── Contoh Pemagang ───────────────────────────────────────────────────
        User::updateOrCreate(
            ['nim_nisn' => '2024001'],
            [
                'name'                    => 'Sari Rahayu',
                'nim_nisn'                => '2024001',
                'asal_sekolah'            => 'Universitas Sumatera Utara',
                'bidang'                  => 'Bidang Aptika',
                'tipe_user'               => 'pemagang',
                'role'                    => 'user',
                'tanggal_mulai_magang'    => '2026-11-01',
                'tanggal_selesai_magang'  => '2027-01-31',
                'password'                => Hash::make('password'),
            ]
        );

        // ── App Settings ──────────────────────────────────────────────────────
        $settings = [
            'kantor_lat'               => '3.5952',
            'kantor_lng'               => '98.6722',
            'radius_maksimal'          => '50',
            'jam_absen_harian_mulai'   => '08:00',
            'jam_absen_harian_selesai' => '09:00',
            'kode_akses_pegawai'       => 'KOMINFO2026',
            'apel_jam_mulai'           => '07:30',
            'apel_jam_selesai'         => '08:00',
        ];

        foreach ($settings as $key => $value) {
            AppSetting::set($key, $value);
        }

        // ── Contoh Important Day ──────────────────────────────────────────────
        ImportantDay::updateOrCreate(
            ['tanggal' => '2026-08-17', 'nama_acara' => 'HUT RI ke-80'],
            [
                'nama_acara'   => 'HUT RI ke-80',
                'tanggal'      => '2026-08-17',
                'jam_mulai'    => '07:00',
                'jam_selesai'  => '08:00',
                'target_user'  => 'semua',
                'keterangan'   => 'Upacara Peringatan Hari Ulang Tahun Kemerdekaan Republik Indonesia ke-80',
            ]
        );
    }
}
