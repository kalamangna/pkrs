<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = Cache::remember('ikanlele_settings_map', 300, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });

        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget('ikanlele_settings_map');
    }

    public static function allMap(): array
    {
        return Cache::remember('ikanlele_settings_map', 300, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }
}
