<?php

namespace App\Services\Admin;

use App\Contracts\AdminDepartmentServiceInterface;
use App\Models\Department;
use Illuminate\Support\Collection;

/**
 * AdminDepartmentService — Concrete implementation of AdminDepartmentServiceInterface.
 */
class AdminDepartmentService implements AdminDepartmentServiceInterface
{
    public function getAllDepartments(?int $branchId = null): Collection
    {
        $query = Department::with('branch')->orderBy('name');
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        return $query->get();
    }

    public function createDepartment(array $data): Department
    {
        return Department::create($data);
    }

    public function updateDepartment(int $id, array $data): Department
    {
        $dept = Department::findOrFail($id);
        $dept->update($data);
        return $dept;
    }

    public function deleteDepartment(int $id): bool
    {
        $dept = Department::findOrFail($id);
        return (bool) $dept->delete();
    }
}
