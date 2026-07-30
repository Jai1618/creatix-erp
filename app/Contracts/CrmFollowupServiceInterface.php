<?php

namespace App\Contracts;

use App\Models\LeadFollowup;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * CrmFollowupServiceInterface — Contract for managing lead follow-ups and interactions.
 */
interface CrmFollowupServiceInterface
{
    public function getFollowupsForLead(int $leadId): Collection;
    public function getPendingFollowups(?int $branchId = null, int $perPage = 15): LengthAwarePaginator;
    public function addFollowup(array $data, int $doneByUserId): LeadFollowup;
    public function updateFollowup(int $id, array $data): LeadFollowup;
    public function deleteFollowup(int $id): bool;
}
