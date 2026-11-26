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
     * Hapus otomatis seluruh hari penting yang sudah lewat dari hari ini
     * (tanggal < hari ini, atau tanggal == hari ini dan jam_selesai < jam sekarang).
     *
     * @return int Jumlah baris yang terhapus
     */
    public static function purgePastEvents(): int
    {
        $now = now('Asia/Jakarta');
        $today = $now->toDateString();
        $currentTime = $now->format('H:i:s');

        return static::where('tanggal', '<', $today)
            ->orWhere(function ($q) use ($today, $currentTime) {
                $q->where('tanggal', $today)
                  ->where('jam_selesai', '<', $currentTime);
            })
            ->delete();
    }
}
