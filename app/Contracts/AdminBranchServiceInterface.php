<?php

namespace App\Contracts;

use App\Models\Branch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * AdminBranchServiceInterface — Contract for managing organization branches and their relations.
 */
interface AdminBranchServiceInterface
{
    public function getAllBranches(): Collection;
    public function getPaginatedBranches(?string $search = null, int $perPage = 15): LengthAwarePaginator;
    public function getBranchById(int $id): Branch;
    public function createBranch(array $data): Branch;
    public function updateBranch(int $id, array $data): Branch;
    public function deleteBranch(int $id): bool;
    public function getBranchStats(): array;
}
