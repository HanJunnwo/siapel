<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis',
        'tanggal',
        'checked_in_at',
        'foto_path',
        'latitude',
        'longitude',
        'jarak_meter',
        'important_day_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'       => 'date',
            'checked_in_at' => 'datetime',
            'latitude'      => 'decimal:8',
            'longitude'     => 'decimal:8',
            'jarak_meter'   => 'decimal:2',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function importantDay()
    {
        return $this->belongsTo(ImportantDay::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeToday($query)
    {
        return $query->whereDate('tanggal', now()->toDateString());
    }

    public function scopeOfType($query, string $jenis)
    {
        return $query->where('jenis', $jenis);
    }
}
