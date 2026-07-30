<?php

namespace App\Services\CRM;

use App\Contracts\CrmFollowupServiceInterface;
use App\Models\LeadFollowup;
use App\Models\Lead;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * CrmFollowupService — Concrete implementation of CrmFollowupServiceInterface.
 */
class CrmFollowupService implements CrmFollowupServiceInterface
{
    public function getFollowupsForLead(int $leadId): Collection
    {
        return LeadFollowup::with(['doneBy', 'lead'])
            ->where('lead_id', $leadId)
            ->latest('followed_up_at')
            ->get();
    }

    public function getPendingFollowups(?int $branchId = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = LeadFollowup::with(['lead.branch', 'lead.course', 'doneBy'])
            ->latest('followed_up_at');

        if ($branchId) {
            $query->whereHas('lead', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }

        return $query->paginate($perPage);
    }

    public function addFollowup(array $data, int $doneByUserId): LeadFollowup
    {
        return DB::transaction(function () use ($data, $doneByUserId) {
            $data['done_by'] = $doneByUserId;
            $data['followed_up_at'] = $data['followed_up_at'] ?? now();

            $followup = LeadFollowup::create($data);

            // Update parent lead's next followup date and outcome/status if provided
            $lead = Lead::findOrFail($data['lead_id']);
            $updateFields = [];

            if (!empty($data['next_followup_date'])) {
                $updateFields['next_followup_date'] = $data['next_followup_date'];
            }

            if (!empty($data['outcome'])) {
                if ($data['outcome'] === 'converted') {
                    $updateFields['status'] = 'converted';
                } elseif ($data['outcome'] === 'interested') {
                    $updateFields['status'] = 'interested';
                } elseif ($data['outcome'] === 'not_interested') {
                    $updateFields['status'] = 'not_interested';
                } else {
                    $updateFields['status'] = 'contacted';
                }
            }

            if (!empty($updateFields)) {
                $lead->update($updateFields);
            }

            return $followup->load(['lead', 'doneBy']);
        });
    }

    public function updateFollowup(int $id, array $data): LeadFollowup
    {
        $followup = LeadFollowup::findOrFail($id);
        $followup->update($data);
        return $followup->fresh(['lead', 'doneBy']);
    }

    public function deleteFollowup(int $id): bool
    {
        $followup = LeadFollowup::findOrFail($id);
        return (bool) $followup->delete();
    }
}
