<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

#[Fillable(['group', 'key', 'value', 'type'])]
class SiteSetting extends Model
{
    use FlushesSiteCache;

    public const CACHE_KEY = 'getrider.settings';

    /** All settings as key => value, with defaults from config/getrider.php filled in. */
    public static function allValues(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $defaults = [];
            foreach (config('getrider.settings') as $group) {
                foreach ($group['fields'] as $key => $field) {
                    $defaults[$key] = $field['default'] ?? null;
                }
            }

            $stored = Schema::hasTable('site_settings')
                ? static::query()->pluck('value', 'key')->all()
                : [];

            return array_merge($defaults, $stored);
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return Arr::get(static::allValues(), $key) ?? $default;
    }

    public static function bool(string $key): bool
    {
        return filter_var(static::get($key, false), FILTER_VALIDATE_BOOLEAN);
    }

    public static function put(string $key, mixed $value, string $group = 'general', string $type = 'string'): void
    {
        static::updateOrCreate(['key' => $key], [
            'group' => $group,
            'type' => $type,
            'value' => is_bool($value) ? ($value ? '1' : '0') : $value,
        ]);
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }
}
