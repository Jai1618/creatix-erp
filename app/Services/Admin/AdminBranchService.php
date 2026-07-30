<?php

namespace App\Services\Admin;

use App\Contracts\AdminBranchServiceInterface;
use App\Models\Branch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * AdminBranchService — Concrete implementation of AdminBranchServiceInterface.
 */
class AdminBranchService implements AdminBranchServiceInterface
{
    public function getAllBranches(): Collection
    {
        return Branch::orderBy('name')->get();
    }

    public function getPaginatedBranches(?string $search = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Branch::withCount(['users', 'courses', 'leads'])->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    public function getBranchById(int $id): Branch
    {
        return Branch::with(['users', 'departments', 'courses', 'leads'])->findOrFail($id);
    }

    public function createBranch(array $data): Branch
    {
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        return Branch::create($data);
    }

    public function updateBranch(int $id, array $data): Branch
    {
        $branch = Branch::findOrFail($id);
        $branch->update($data);
        return $branch;
    }

    public function deleteBranch(int $id): bool
    {
        $branch = Branch::findOrFail($id);
        return (bool) $branch->delete();
    }

    public function getBranchStats(): array
    {
        return [
            'total'     => Branch::count(),
            'active'    => Branch::where('is_active', true)->count(),
            'inactive'  => Branch::where('is_active', false)->count(),
        ];
    }
}
