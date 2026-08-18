<?php

namespace App\Services\Website;

use App\Contracts\SiteSettingServiceInterface;
use App\Models\SiteSetting;

/**
 * SiteSettingService — Manages site-wide key-value settings with transparent caching.
 *
 * SOLID:
 * - SRP: Only settings retrieval and update. Cache logic delegated to SiteSetting model.
 * - DIP: Controller/PublicController depend on the interface, not this class.
 *
 * Scalability:
 * - All reads are cache-backed via SiteSetting::get() / SiteSetting::getGroup().
 * - Callers are completely unaware of the cache — transparent caching pattern.
 * - Swapping Redis <-> file cache = change config only, zero code change here.
 */
class SiteSettingService implements SiteSettingServiceInterface
{
    /**
     * Default stat values used when DB has no rows yet (first-run graceful degradation).
     */
    private const STAT_DEFAULTS = [
        'total_students'    => '15,000+',
        'placement_rate'    => '98.4%',
        'hiring_partners'   => '180+',
        'highest_package'   => '32.5 LPA',
        'avg_ctc_hike'      => '145%',
        'rating'            => '4.95/5',
        'experience_years'  => '10+',
        'total_courses'     => '25+',
    ];

    public function getStats(): array
    {
        $stats = SiteSetting::getGroup('stats');

        // Merge with defaults — OCP: new stats don't need code changes here
        return array_merge(self::STAT_DEFAULTS, array_filter($stats));
    }

    public function getAllGrouped(): array
    {
        $groups = ['stats', 'contact', 'social', 'seo', 'general'];
        $result = [];

        foreach ($groups as $group) {
            $result[$group] = SiteSetting::where('group', $group)
                ->get(['id', 'key', 'value', 'type', 'label', 'description'])
                ->toArray();
        }

        return $result;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return SiteSetting::get($key, $default);
    }

    public function getGroup(string $group): array
    {
        return SiteSetting::getGroup($group);
    }

    public function bulkUpdate(array $keyValuePairs): void
    {
        SiteSetting::bulkSet($keyValuePairs);
    }
}
