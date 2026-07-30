<?php

namespace App\Contracts;

use App\Models\Department;
use Illuminate\Support\Collection;

/**
 * AdminDepartmentServiceInterface — Contract for managing organizational departments.
 */
interface AdminDepartmentServiceInterface
{
    public function getAllDepartments(?int $branchId = null): Collection;
    public function createDepartment(array $data): Department;
    public function updateDepartment(int $id, array $data): Department;
    public function deleteDepartment(int $id): bool;
}
