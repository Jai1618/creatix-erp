<?php

namespace App\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * AdminAuditServiceInterface — Contract for audit logs and activity tracking.
 */
interface AdminAuditServiceInterface
{
    public function getPaginatedAuditLogs(int $perPage = 20): LengthAwarePaginator;
    public function getRecentLogs(int $limit = 5): array;
    public function recordEvent(string $event, ?object $model = null, array $old = [], array $new = []): void;
}
