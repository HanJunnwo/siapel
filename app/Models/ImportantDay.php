<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportantDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_acara',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'target_user',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeToday($query)
    {
        return $query->whereDate('tanggal', now()->toDateString());
    }

    public function scopeActive($query, string $currentTime)
    {
        return $query->where('jam_mulai', '<=', $currentTime)
                     ->where('jam_selesai', '>=', $currentTime);
    }

    /**
     * Jadwal dan acara yang sudah lewat tetap disimpan sebagai riwayat resmi.
     * Tidak dihapus otomatis agar admin dapat melihat riwayat presensi di rekap.
     *
     * @return int
     */
    public static function purgePastEvents(): int
    {
        return 0;
    }
}
