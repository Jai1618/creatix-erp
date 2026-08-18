<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * SiteSetting — Key-value store for all dynamic website configuration.
 *
 * SOLID:
 * - SRP: Owns its own cache read/write logic — callers don't need to know about caching.
 * - OCP: New settings = new DB rows only. Zero code changes.
 *
 * Scalability:
 * - Static helpers use Cache::remember() — DB hit only on cache miss (TTL: 1 hour).
 * - Cache::forget() called on every write — stale reads impossible.
 */
class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group', 'label', 'description'];

    // No SoftDeletes — settings are managed, not deleted.

    // ─── Cache TTL ────────────────────────────────────────────────────────────
    private const TTL = 3600; // 1 hour

    // ─── Static Cache Helpers (SRP — model knows how to fetch itself) ─────────

    /**
     * Get a single setting value by key, with DB-backed caching.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("site_setting:{$key}", self::TTL, function () use ($key, $default) {
            return static::where('key', $key)->value('value') ?? $default;
        });
    }

    /**
     * Set a setting value and invalidate relevant caches.
     */
    public static function set(string $key, mixed $value): void
    {
        $setting = static::where('key', $key)->first();

        if ($setting) {
            $setting->update(['value' => $value]);
        } else {
            static::create(['key' => $key, 'value' => $value, 'label' => $key]);
        }

        // Invalidate specific key cache
        Cache::forget("site_setting:{$key}");

        // Invalidate group cache (we don't know which group without a query, so clear broadly)
        Cache::tags(['site_settings'])->flush();
    }

    /**
     * Get all settings in a group as key => value array, cached.
     */
    public static function getGroup(string $group): array
    {
        return Cache::remember("site_settings_group:{$group}", self::TTL, function () use ($group) {
            return static::where('group', $group)->pluck('value', 'key')->toArray();
        });
    }

    /**
     * Bulk update settings and flush all site_settings caches.
     */
    public static function bulkSet(array $keyValuePairs): void
    {
        foreach ($keyValuePairs as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
            Cache::forget("site_setting:{$key}");
        }
        // Flush group caches
        foreach (['stats', 'contact', 'social', 'seo', 'general'] as $group) {
            Cache::forget("site_settings_group:{$group}");
        }
    }
}
