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
