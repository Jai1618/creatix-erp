<?php

namespace App\Services\Admin;

use App\Contracts\AdminUserServiceInterface;
use App\Models\User;
use App\Models\AdminProfile;
use App\Models\TeacherProfile;
use App\Models\StudentProfile;
use App\Models\StaffProfile;
use App\Models\SalesProfile;
use App\Models\ReceptionistProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * AdminUserService — Manages admin user queries, filters, role counts, and full CRUD.
 * SOLID (SRP & DIP): Manages user lifecycle and profile relations.
 */
class AdminUserService implements AdminUserServiceInterface
{
    public function getPaginatedUsers(?string $role = null, ?string $search = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = User::with('branch')->latest('id');

        if ($role && $role !== 'all') {
            $query->where('role', strtolower($role));
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    public function getRoleCounts(): array
    {
        return [
            'all'          => User::count(),
            'admin'        => User::where('role', 'admin')->count(),
            'teacher'      => User::where('role', 'teacher')->count(),
            'student'      => User::where('role', 'student')->count(),
            'staff'        => User::where('role', 'staff')->count(),
            'sales'        => User::where('role', 'sales')->count(),
            'receptionist' => User::where('role', 'receptionist')->count(),
        ];
    }

    public function getTeachersList(?string $search = null): object
    {
        $query = User::where('role', 'teacher')->with(['teacherProfile', 'branch']);
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }
        return $query->get();
    }

    public function getStudentsList(?string $search = null): object
    {
        $query = User::where('role', 'student')->with(['studentProfile', 'branch']);
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }
        return $query->get();
    }

    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $data['password'] = Hash::make($data['password'] ?? 'Password@123');
            $data['status']   = $data['status'] ?? 'active';

            $user = User::create([
                'name'                 => $data['name'],
                'email'                => $data['email'],
                'phone'                => $data['phone'] ?? null,
                'password'             => $data['password'],
                'role'                 => $data['role'],
                'status'               => $data['status'],
                'branch_id'            => $data['branch_id'] ?? null,
                'onboarding_completed' => true,
            ]);

            $user->assignRole($data['role']);

            $nameParts = explode(' ', trim($user->name), 2);
            $firstName = $nameParts[0] ?? $user->name;
            $lastName  = $nameParts[1] ?? '.';

            // Create corresponding profile record if not existing
            switch ($data['role']) {
                case 'admin':
                    AdminProfile::create(['user_id' => $user->id, 'designation' => 'Administrator']);
                    break;
                case 'teacher':
                    TeacherProfile::create(['user_id' => $user->id, 'employee_id' => 'EMP-' . str_pad((string)$user->id, 4, '0', STR_PAD_LEFT)]);
                    break;
                case 'student':
                    StudentProfile::create([
                        'user_id'    => $user->id,
                        'student_id' => 'STU-' . str_pad((string)$user->id, 5, '0', STR_PAD_LEFT),
                        'first_name' => $firstName,
                        'last_name'  => $lastName,
                        'phone'      => $user->phone,
                        'branch_id'  => $user->branch_id,
                    ]);
                    break;
                case 'staff':
                    StaffProfile::create(['user_id' => $user->id, 'employee_id' => 'STF-' . str_pad((string)$user->id, 4, '0', STR_PAD_LEFT)]);
                    break;
                case 'sales':
                    SalesProfile::create(['user_id' => $user->id, 'employee_id' => 'SLS-' . str_pad((string)$user->id, 4, '0', STR_PAD_LEFT)]);
                    break;
                case 'receptionist':
                    ReceptionistProfile::create(['user_id' => $user->id, 'employee_id' => 'RCP-' . str_pad((string)$user->id, 4, '0', STR_PAD_LEFT)]);
                    break;
            }

            return $user->load('branch');
        });
    }

    public function updateUser(int $id, array $data): User
    {
        return DB::transaction(function () use ($id, $data) {
            $user = User::findOrFail($id);

            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $oldRole = $user->role;
            $user->update($data);

            if (isset($data['role']) && $data['role'] !== $oldRole) {
                $user->syncRoles([$data['role']]);
            }

            return $user->fresh('branch');
        });
    }

    public function deleteUser(int $id): bool
    {
        $user = User::findOrFail($id);
        return (bool) $user->delete();
    }

    public function toggleUserStatus(int $id): User
    {
        $user = User::findOrFail($id);
        $newStatus = ($user->status === 'active') ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);
        return $user;
    }
}
