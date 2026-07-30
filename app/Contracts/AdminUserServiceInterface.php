<?php

namespace App\Contracts;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * AdminUserServiceInterface — Contract for managing and querying users in admin context.
 * SOLID (ISP): Segregates user query and mutation interface from dashboard stats.
 */
interface AdminUserServiceInterface
{
    public function getPaginatedUsers(?string $role = null, ?string $search = null, int $perPage = 15): LengthAwarePaginator;
    public function getRoleCounts(): array;
    public function getTeachersList(?string $search = null): object;
    public function getStudentsList(?string $search = null): object;

    public function createUser(array $data): User;
    public function updateUser(int $id, array $data): User;
    public function deleteUser(int $id): bool;
    public function toggleUserStatus(int $id): User;
}
