<?php

namespace App\Contracts;

use App\Models\Lead;
use App\Models\StudentProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * CrmLeadServiceInterface — Contract for managing and querying prospective student leads.
 * SOLID (ISP & DIP): Segregates CRM domain contract from core admin services.
 */
interface CrmLeadServiceInterface
{
    public function getPaginatedLeads(?string $search = null, ?string $status = null, ?int $courseId = null, ?int $branchId = null, int $perPage = 15): LengthAwarePaginator;
    public function getLeadById(int $id): Lead;
    public function getLeadStats(): array;
    public function getLeadsGroupedByStatus(): array;

    public function createLead(array $data, int $creatorUserId): Lead;
    public function updateLead(int $id, array $data): Lead;
    public function deleteLead(int $id): bool;
    public function updateLeadStatus(int $id, string $status): Lead;

    public function convertLeadToStudent(int $leadId, array $studentData): StudentProfile;
}
