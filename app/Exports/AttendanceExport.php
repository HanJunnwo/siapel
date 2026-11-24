<?php

namespace App\Exports;

use App\Models\Attendance;
use Illuminate\Support\Collection;

/**
 * AttendanceExport — kompatibel dengan maatwebsite/excel.
 * Jika paket belum terinstall, AdminController akan fallback ke CSV manual.
 */
class AttendanceExport
{
    protected Collection $data;
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
        $this->data    = $this->buildQuery()->get();
    }

    private function buildQuery()
    {
        $query = Attendance::with(['user', 'importantDay'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('checked_in_at', 'desc');

        if (!empty($this->filters['tanggal_dari'])) {
            $query->whereDate('tanggal', '>=', $this->filters['tanggal_dari']);
        }

        if (!empty($this->filters['tanggal_sampai'])) {
            $query->whereDate('tanggal', '<=', $this->filters['tanggal_sampai']);
        }

        if (!empty($this->filters['jenis'])) {
            $query->where('jenis', $this->filters['jenis']);
        }

        if (!empty($this->filters['tipe_user'])) {
            $query->whereHas('user', fn($q) => $q->where('tipe_user', $this->filters['tipe_user']));
        }

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('nip', 'like', "%{$search}%")
                ->orWhere('nim_nisn', 'like', "%{$search}%")
            );
        }

        return $query;
    }

    /**
     * Untuk maatwebsite/excel: collection() method.
     */
    public function collection(): Collection
    {
        return $this->data->map(function (Attendance $a) {
            $tipe = $a->user?->isPegawai() ? 'Pegawai ASN' : ($a->user?->isPemagang() ? 'Pemagang' : 'Admin');
            return [
                'No'             => '',
                'Nama'           => $a->user?->name,
                'Peran'          => $tipe,
                'NIP/NIM'        => $a->user?->nip ?? $a->user?->nim_nisn,
                'Instansi/Kampus'=> $a->user?->asal_sekolah ?? 'Dinas Kominfo Sumut',
                'Bidang'         => $a->user?->bidang ?? '-',
                'Jenis Absen'    => $this->labelJenis($a->jenis),
                'Tanggal'        => $a->tanggal?->format('d/m/Y'),
                'Jam Masuk'      => $a->checked_in_at?->setTimezone('Asia/Jakarta')->format('H:i:s'),
                'Jarak (m)'      => number_format((float) $a->jarak_meter, 2, ',', '.'),
                'Acara'          => $a->importantDay?->nama_acara ?? '-',
            ];
        });
    }

    /**
     * Untuk maatwebsite/excel: headings() method.
     */
    public function headings(): array
    {
        return [
            'No', 'Nama', 'Peran', 'NIP/NIM', 'Instansi/Kampus', 'Bidang', 'Jenis Absen',
            'Tanggal', 'Jam Masuk', 'Jarak (m)', 'Acara',
        ];
    }

    /**
     * Export ke CSV manual (tanpa maatwebsite/excel).
     * Dipanggil oleh AdminController::exportRekap().
     */
    public function toCsvResponse(string $filename = 'rekap-absensi.csv')
    {
        $rows    = $this->collection();
        $headers = $this->headings();

        $callback = function () use ($rows, $headers) {
            $handle = fopen('php://output', 'w');
            // BOM untuk Excel agar terbaca UTF-8
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, $headers);

            $no = 1;
            foreach ($rows as $row) {
                $row['No'] = $no++;
                fputcsv($handle, array_values($row));
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function labelJenis(string $jenis): string
    {
        return match ($jenis) {
            'apel'         => 'Apel Senin',
            'hari_penting' => 'Hari Penting',
            'harian'       => 'Absen Harian',
            default        => $jenis,
        };
    }
}
