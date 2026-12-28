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
        'reminder_days',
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

    public function reminders()
    {
        return $this->hasMany(ImportantDayReminder::class);
    }

    /**
     * Daftar hari pengingat (H-N) sebelum acara berlangsung, mis. [2, 1].
     *
     * @return int[]
     */
    public function getReminderDaysListAttribute(): array
    {
        $raw = trim((string) ($this->reminder_days ?? '1'));
        if ($raw === '' || $raw === 'none' || $raw === '0') {
            return [];
        }

        $days = array_map('intval', explode(',', $raw));

        return array_values(array_unique(array_filter($days, fn (int $d) => $d > 0)));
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
