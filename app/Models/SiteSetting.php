<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

class SiteSetting extends Model
{
    public const CACHE_KEY = 'alaz_site_settings_all';

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * @return array<string, mixed>
     */
    public static function allCached(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, now()->addHours(6), function (): array {
                return self::query()
                    ->pluck('value', 'key')
                    ->map(function ($val) {
                        if (! is_string($val)) {
                            return $val;
                        }
                        $trimmed = trim($val);
                        if (($trimmed !== '' && ($trimmed[0] === '[' || $trimmed[0] === '{'))) {
                            $decoded = json_decode($trimmed, true);
                            if (json_last_error() === JSON_ERROR_NONE) {
                                return $decoded;
                            }
                        }

                        return $val;
                    })
                    ->all();
            });
        } catch (Throwable) {
            return [];
        }
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = self::allCached();

        return array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== ''
            ? $all[$key]
            : $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general'): void
    {
        $stored = is_array($value)
            ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : (is_bool($value) ? ($value ? '1' : '0') : (string) ($value ?? ''));

        self::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $stored, 'group' => $group],
        );

        self::clearCache();
    }

    public static function setMany(array $pairs, string $group = 'general'): void
    {
        foreach ($pairs as $key => $value) {
            $stored = is_array($value)
                ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : (is_bool($value) ? ($value ? '1' : '0') : (string) ($value ?? ''));

            self::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $stored, 'group' => $group],
            );
        }

        self::clearCache();
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
