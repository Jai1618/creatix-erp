<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * RolePermissionSeeder — creates all roles and granular permissions.
 */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Create Permissions ────────────────────────────────────────────
        $permissions = [
            // Users
            'view-users', 'create-users', 'edit-users', 'delete-users',
            // Teachers
            'view-teachers', 'create-teachers', 'edit-teachers', 'delete-teachers',
            // Students
            'view-students', 'create-students', 'edit-students', 'delete-students',
            // Courses
            'view-courses', 'create-courses', 'edit-courses', 'delete-courses',
            // Batches
            'view-batches', 'create-batches', 'edit-batches', 'delete-batches',
            // Fees
            'view-fees', 'create-fees', 'edit-fees', 'delete-fees', 'collect-fees',
            // Attendance
            'view-attendance', 'mark-attendance',
            // LMS
            'view-lms', 'manage-lms-content',
            // Assignments
            'view-assignments', 'create-assignments', 'grade-assignments',
            // Leads / CRM
            'view-leads', 'create-leads', 'edit-leads', 'convert-leads',
            // Reports
            'view-reports', 'export-reports',
            // Placements
            'view-placements', 'manage-placements',
            // Leave
            'request-leave', 'approve-leave',
            // Branches
            'view-branches', 'manage-branches',
            // Audit
            'view-audit-logs',
            // Settings
            'manage-settings',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ─── Create Roles & Assign Permissions ────────────────────────────
        $rolePermissions = [
            'admin' => $permissions, // All permissions

            'teacher' => [
                'view-students', 'view-batches', 'view-courses',
                'view-attendance', 'mark-attendance',
                'view-lms', 'manage-lms-content',
                'view-assignments', 'create-assignments', 'grade-assignments',
                'view-placements', 'manage-placements',
                'request-leave',
            ],

            'student' => [
                'view-courses', 'view-batches',
                'view-attendance',
                'view-lms',
                'view-assignments',
            ],

            'staff' => [
                'view-attendance',
                'request-leave',
            ],

            'sales' => [
                'view-students', 'create-students', 'edit-students',
                'view-leads', 'create-leads', 'edit-leads', 'convert-leads',
                'view-fees', 'create-fees', 'collect-fees',
                'view-courses', 'view-batches',
                'view-reports',
                'request-leave',
            ],

            'receptionist' => [
                'view-students', 'create-students', 'edit-students',
                'view-leads', 'create-leads', 'edit-leads',
                'view-fees', 'collect-fees',
                'view-attendance',
                'view-courses', 'view-batches',
                'request-leave',
            ],
        ];

        foreach ($rolePermissions as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($perms);
        }

        $this->command->info('✅ Roles and permissions seeded successfully.');
    }
}
