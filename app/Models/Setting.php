<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * A single site setting stored as a key and value.
 *
 * @property int $id
 * @property string $key
 * @property string|null $value
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    public const CACHE_KEY = 'site-settings';

    /** Social networks shown in the header and footer, in display order. */
    public const SOCIALS = ['instagram', 'facebook', 'x', 'pinterest'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Every setting as key => value, cached until a setting changes.
     *
     * @return array<string, string|null>
     */
    public static function values(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::values()[$key] ?? $default;
    }

    /**
     * Save several settings at once.
     *
     * @param  array<string, string|null>  $values
     */
    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Copy the stored settings over the matching config('site.*') values,
     * so every page that reads the config shows the admin's details.
     */
    public static function applyToConfig(): void
    {
        $values = static::values();

        foreach (['phone', 'email', 'address', 'license'] as $key) {
            if (filled($values[$key] ?? null)) {
                config(["site.{$key}" => $values[$key]]);
            }
        }

        if (filled($values['phone'] ?? null)) {
            config(['site.phone_href' => static::phoneHref($values['phone'])]);
        }

        $socials = config('site.socials', []);

        foreach (self::SOCIALS as $network) {
            if (array_key_exists($network, $values)) {
                $socials[$network] = $values[$network];
            }
        }

        // An empty link hides that network's icon.
        config(['site.socials' => array_filter($socials, 'filled')]);
    }

    /** "+1 352 729 5459" => "+13527295459" for tel: links. */
    public static function phoneHref(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        return str_starts_with(trim($phone), '+') ? '+'.$digits : $digits;
    }
}
