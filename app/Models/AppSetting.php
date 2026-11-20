<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    // ─── Static Helpers ──────────────────────────────────────────────────────

    /**
     * Ambil nilai setting berdasarkan key.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    /**
     * Set / update nilai setting berdasarkan key.
     */
    public static function set(string $key, mixed $value): self
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        return $setting;
    }

    /**
     * Ambil settings sebagai key => value array.
     */
    public static function asArray(): array
    {
        return static::pluck('value', 'key')->toArray();
    }
}
