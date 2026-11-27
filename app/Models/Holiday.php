<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tanggal',
        'kategori',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'tanggal'   => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Cek apakah suatu tanggal adalah hari libur aktif.
     */
    public static function isHoliday($date): bool
    {
        $d = $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();
        return static::active()->whereDate('tanggal', $d)->exists();
    }

    /**
     * Ambil data libur untuk suatu tanggal jika ada.
     */
    public static function getHoliday($date): ?self
    {
        $d = $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();
        return static::active()->whereDate('tanggal', $d)->first();
    }
}
