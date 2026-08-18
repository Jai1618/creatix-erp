<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

/**
 * SiteSettingServiceInterface — Contract for site-wide key-value settings.
 *
 * SOLID:
 * - ISP: Only settings operations — completely separate from other content.
 * - OCP: getStats() returns a typed array; adding new stat = add DB row + return key. No code change.
 *
 * Scalability:
 * - Implementation uses cache internally — callers don't care about caching strategy.
 * - Cache implementation can be swapped (Redis, Memcached) without changing this contract.
 */
interface SiteSettingServiceInterface
{
    /**
     * Get formatted stats for public home page counters.
     * Returns: ['total_students', 'placement_rate', 'hiring_partners', ...]
     */
    public function getStats(): array;

    /**
     * Get all settings grouped by their group key for admin management UI.
     * Returns: ['stats' => [...], 'contact' => [...], 'social' => [...]]
     */
    public function getAllGrouped(): array;

    /**
     * Get a single setting value by key.
     */
    public function get(string $key, mixed $default = null): mixed;

    /**
     * Get all key-value pairs for a specific settings group.
     */
    public function getGroup(string $group): array;

    /**
     * Bulk update multiple settings at once — admin settings form save.
     */
    public function bulkUpdate(array $keyValuePairs): void;
}
