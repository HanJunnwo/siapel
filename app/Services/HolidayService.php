<?php

namespace App\Services;

use App\Models\Holiday;
use App\Models\ImportantDay;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HolidayService
{
    /**
     * Cek apakah suatu tanggal adalah hari libur nasional atau cuti bersama.
     */
    public static function isHoliday($date): bool
    {
        $d = $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();
        return Holiday::isHoliday($d);
    }

    /**
     * Ambil data libur jika ada.
     */
    public static function getHoliday($date): ?Holiday
    {
        $d = $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();
        return Holiday::getHoliday($d);
    }

    /**
     * Cek apakah suatu tanggal adalah hari kerja aktif (Senin–Jumat dan BUKAN hari libur).
     */
    public static function isWorkingDay($date): bool
    {
        $c = $date instanceof Carbon ? $date->copy() : Carbon::parse($date);
        $dayOfWeekIso = $c->dayOfWeekIso; // 1=Senin, ..., 7=Minggu

        if (!in_array($dayOfWeekIso, [1, 2, 3, 4, 5])) {
            return false;
        }

        return !self::isHoliday($c);
    }

    /**
     * Cek apakah hari ini merupakan hari pelaksanaan Apel Pagi (Hari Senin dan BUKAN hari libur).
     */
    public static function isApelDay($date): bool
    {
        $c = $date instanceof Carbon ? $date->copy() : Carbon::parse($date);
        if ($c->dayOfWeekIso !== 1) {
            return false;
        }

        return !self::isHoliday($c);
    }

    /**
     * Sinkronisasi data Hari Libur Nasional (API + Data Resmi SKB 3 Menteri).
     */
    public static function seedNationalHolidays(int $year = 2026): int
    {
        $holidays = self::getOfficialNationalHolidaysData($year);
        $count = 0;

        foreach ($holidays as $h) {
            Holiday::updateOrCreate(
                ['tanggal' => $h['tanggal']],
                [
                    'nama'       => $h['nama'],
                    'kategori'   => $h['kategori'] ?? 'libur_nasional',
                    'keterangan' => $h['keterangan'] ?? 'Hari Libur Nasional Republik Indonesia',
                    'is_active'  => true,
                ]
            );
            $count++;
        }

        return $count;
    }

    /**
     * Generate otomatis seluruh Jadwal Upacara Resmi Kedinasan (Diskominfo & Pemprov Sumut)
     * Hanya memasukkan hari penting kenegaraan/kedinasan yang memang mewajibkan upacara bagi ASN & Pemagang.
     */
    public static function seedOfficialCeremonies(int $year = 2026): int
    {
        $ceremonies = [
            [
                'nama_acara'  => 'Hari Jadi Provinsi Sumatera Utara (HUT Pemprov Sumut)',
                'tanggal'     => sprintf('%04d-04-15', $year),
                'jam_mulai'   => '07:30',
                'jam_selesai' => '09:00',
                'target_user' => 'semua',
                'keterangan'  => 'Upacara Resmi Peringatan Hari Jadi ke-78 Provinsi Sumatera Utara. Wajib mengenakan pakaian adat/batik daerah/seragam dinas.',
            ],
            [
                'nama_acara'  => 'Hari Kebangkitan Nasional (Harkitnas)',
                'tanggal'     => sprintf('%04d-05-20', $year),
                'jam_mulai'   => '07:30',
                'jam_selesai' => '09:00',
                'target_user' => 'semua',
                'keterangan'  => 'Upacara Resmi Peringatan Harkitnas Kementerian Komunikasi dan Digital / Diskominfo Sumut. Berseragam kemeja putih & celana/rok hitam rapi.',
            ],
            [
                'nama_acara'  => 'Hari Lahir Pancasila',
                'tanggal'     => sprintf('%04d-06-01', $year),
                'jam_mulai'   => '07:30',
                'jam_selesai' => '09:00',
                'target_user' => 'semua',
                'keterangan'  => 'Upacara Peringatan Hari Lahir Pancasila Tingkat Provinsi Sumatera Utara. Berseragam batik dinas/Korpri bagi ASN, kemeja putih hitam bagi pemagang.',
            ],
            [
                'nama_acara'  => 'HUT Kemerdekaan Republik Indonesia ke-81',
                'tanggal'     => sprintf('%04d-08-17', $year),
                'jam_mulai'   => '07:00',
                'jam_selesai' => '10:00',
                'target_user' => 'semua',
                'keterangan'  => 'Upacara Resmi Peringatan Detik-Detik Proklamasi Kemerdekaan RI. Halaman Kantor Diskominfo Provsu. Wajib hadir tepat waktu.',
            ],
            [
                'nama_acara'  => 'Hari Kesaktian Pancasila',
                'tanggal'     => sprintf('%04d-10-01', $year),
                'jam_mulai'   => '07:30',
                'jam_selesai' => '09:00',
                'target_user' => 'semua',
                'keterangan'  => 'Upacara Peringatan Hari Kesaktian Pancasila Kedinasan Diskominfo Provsu. Wajib berseragam resmi kedinasan lengkap.',
            ],
            [
                'nama_acara'  => 'Hari Sumpah Pemuda',
                'tanggal'     => sprintf('%04d-10-28', $year),
                'jam_mulai'   => '07:30',
                'jam_selesai' => '09:00',
                'target_user' => 'semua',
                'keterangan'  => 'Upacara Peringatan Hari Sumpah Pemuda bagi seluruh ASN dan Pemagang binaan Diskominfo Sumut.',
            ],
            [
                'nama_acara'  => 'Hari Pahlawan Nasional',
                'tanggal'     => sprintf('%04d-11-10', $year),
                'jam_mulai'   => '07:30',
                'jam_selesai' => '09:00',
                'target_user' => 'semua',
                'keterangan'  => 'Upacara Resmi Hari Pahlawan Nasional di Lapangan Upacara Kantor Diskominfo Provsu. Mengheningkan cipta secara serentak.',
            ],
            [
                'nama_acara'  => 'HUT KORPRI (Korps Pegawai Republik Indonesia)',
                'tanggal'     => sprintf('%04d-11-29', $year),
                'jam_mulai'   => '07:30',
                'jam_selesai' => '09:00',
                'target_user' => 'semua',
                'keterangan'  => 'Upacara Resmi Peringatan Hari Ulang Tahun KORPRI bagi seluruh jajaran aparatur dan unit kerja dinas.',
            ],

        ];

        $today = Carbon::today('Asia/Jakarta');
        $count = 0;

        foreach ($ceremonies as $c) {
            $eventDate = Carbon::parse($c['tanggal'], 'Asia/Jakarta');
            // Jangan masukkan jadwal yang tanggalnya sudah lewat jauh di masa lalu
            if ($eventDate->lt($today)) {
                continue;
            }

            ImportantDay::firstOrCreate(
                [
                    'tanggal'    => $c['tanggal'],
                    'nama_acara' => $c['nama_acara'],
                ],
                [
                    'jam_mulai'   => $c['jam_mulai'],
                    'jam_selesai' => $c['jam_selesai'],
                    'target_user' => $c['target_user'],
                    'keterangan'  => $c['keterangan'],
                ]
            );
            $count++;
        }

        return $count;
    }

    /**
     * Data master hari libur nasional Indonesia (SKB 3 Menteri).
     */
    public static function getOfficialNationalHolidaysData(int $year): array
    {
        $all = [
            2025 => [
                ['tanggal' => '2025-01-01', 'nama' => 'Tahun Baru 2025 Masehi'],
                ['tanggal' => '2025-01-27', 'nama' => 'Isra Mi\'raj Nabi Muhammad SAW'],
                ['tanggal' => '2025-01-29', 'nama' => 'Tahun Baru Imlek 2576 Kongzili'],
                ['tanggal' => '2025-03-29', 'nama' => 'Hari Suci Nyepi (Tahun Baru Saka 1947)'],
                ['tanggal' => '2025-03-31', 'nama' => 'Hari Raya Idul Fitri 1446 H (Hari Ke-1)'],
                ['tanggal' => '2025-04-01', 'nama' => 'Hari Raya Idul Fitri 1446 H (Hari Ke-2)'],
                ['tanggal' => '2025-04-18', 'nama' => 'Wafat Yesus Kristus'],
                ['tanggal' => '2025-04-20', 'nama' => 'Kebangkitan Yesus Kristus (Paskah)'],
                ['tanggal' => '2025-05-01', 'nama' => 'Hari Buruh Internasional'],
                ['tanggal' => '2025-05-12', 'nama' => 'Hari Raya Waisak 2569 BE'],
                ['tanggal' => '2025-05-29', 'nama' => 'Kenaikan Yesus Kristus'],
                ['tanggal' => '2025-06-01', 'nama' => 'Hari Lahir Pancasila'],
                ['tanggal' => '2025-06-07', 'nama' => 'Hari Raya Idul Adha 1446 H'],
                ['tanggal' => '2025-06-27', 'nama' => '1 Muharram / Tahun Baru Islam 1447 H'],
                ['tanggal' => '2025-08-17', 'nama' => 'Proklamasi Kemerdekaan RI'],
                ['tanggal' => '2025-09-05', 'nama' => 'Maulid Nabi Muhammad SAW'],
                ['tanggal' => '2025-12-25', 'nama' => 'Hari Raya Natal'],
            ],
            2026 => [
                ['tanggal' => '2026-01-01', 'nama' => 'Tahun Baru 2026 Masehi'],
                ['tanggal' => '2026-01-16', 'nama' => 'Isra Mi\'raj Nabi Muhammad SAW'],
                ['tanggal' => '2026-02-17', 'nama' => 'Tahun Baru Imlek 2577 Kongzili'],
                ['tanggal' => '2026-03-19', 'nama' => 'Hari Suci Nyepi (Tahun Baru Saka 1948)'],
                ['tanggal' => '2026-03-20', 'nama' => 'Hari Raya Idul Fitri 1447 H (Hari Ke-1)'],
                ['tanggal' => '2026-03-21', 'nama' => 'Hari Raya Idul Fitri 1447 H (Hari Ke-2)'],
                ['tanggal' => '2026-04-03', 'nama' => 'Wafat Yesus Kristus'],
                ['tanggal' => '2026-05-01', 'nama' => 'Hari Buruh Internasional'],
                ['tanggal' => '2026-05-14', 'nama' => 'Kenaikan Yesus Kristus'],
                ['tanggal' => '2026-05-27', 'nama' => 'Hari Raya Idul Adha 1447 H'],
                ['tanggal' => '2026-05-31', 'nama' => 'Hari Raya Waisak 2570 BE'],
                ['tanggal' => '2026-06-01', 'nama' => 'Hari Lahir Pancasila'],
                ['tanggal' => '2026-06-16', 'nama' => 'Tahun Baru Islam 1448 H'],
                ['tanggal' => '2026-08-17', 'nama' => 'Hari Kemerdekaan RI ke-81'],
                ['tanggal' => '2026-08-25', 'nama' => 'Maulid Nabi Muhammad SAW'],
                ['tanggal' => '2026-12-25', 'nama' => 'Hari Raya Natal'],
            ],
            2027 => [
                ['tanggal' => '2027-01-01', 'nama' => 'Tahun Baru 2027 Masehi'],
                ['tanggal' => '2027-01-06', 'nama' => 'Isra Mi\'raj Nabi Muhammad SAW'],
                ['tanggal' => '2027-02-06', 'nama' => 'Tahun Baru Imlek 2578 Kongzili'],
                ['tanggal' => '2027-03-09', 'nama' => 'Hari Raya Idul Fitri 1448 H (Hari Ke-1)'],
                ['tanggal' => '2027-03-10', 'nama' => 'Hari Raya Idul Fitri 1448 H (Hari Ke-2)'],
                ['tanggal' => '2027-03-26', 'nama' => 'Wafat Yesus Kristus'],
                ['tanggal' => '2027-04-08', 'nama' => 'Hari Suci Nyepi (Tahun Baru Saka 1949)'],
                ['tanggal' => '2027-05-01', 'nama' => 'Hari Buruh Internasional'],
                ['tanggal' => '2027-05-06', 'nama' => 'Kenaikan Yesus Kristus'],
                ['tanggal' => '2027-05-16', 'nama' => 'Hari Raya Idul Adha 1448 H'],
                ['tanggal' => '2027-05-20', 'nama' => 'Hari Raya Waisak 2571 BE'],
                ['tanggal' => '2027-06-01', 'nama' => 'Hari Lahir Pancasila'],
                ['tanggal' => '2027-06-06', 'nama' => 'Tahun Baru Islam 1449 H'],
                ['tanggal' => '2027-08-15', 'nama' => 'Maulid Nabi Muhammad SAW'],
                ['tanggal' => '2027-08-17', 'nama' => 'Hari Kemerdekaan RI'],
                ['tanggal' => '2027-12-25', 'nama' => 'Hari Raya Natal'],
            ],
        ];

        return $all[$year] ?? $all[2026];
    }
}
