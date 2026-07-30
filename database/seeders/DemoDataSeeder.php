<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Branch;
use App\Models\Department;
use App\Models\OnboardingStep;
use Illuminate\Support\Facades\Hash;

/**
 * DemoDataSeeder — creates 1 user per role + demo branch, dept, and onboarding.
 * Used for testing the entire auth + onboarding flow.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Demo Branch ──────────────────────────────────────────────────
        $branch = Branch::firstOrCreate(
            ['code' => 'HQ-001'],
            [
                'name'         => 'Creatix HQ',
                'city'         => 'Bangalore',
                'state'        => 'Karnataka',
                'country'      => 'India',
                'address'      => '123, MG Road, Bangalore',
                'phone'        => '080-12345678',
                'email'        => 'hq@creatix.edu',
                'manager_name' => 'Super Admin',
                'is_active'    => true,
            ]
        );

        // ─── Demo Department ───────────────────────────────────────────────
        $dept = Department::firstOrCreate(
            ['name' => 'Technology', 'branch_id' => $branch->id],
            ['code' => 'TECH', 'is_active' => true]
        );

        // ─── Demo Users (1 per role) ───────────────────────────────────────
        $users = [
            [
                'name'     => 'Super Admin',
                'email'    => 'admin@creatix.edu',
                'phone'    => '9000000001',
                'role'     => 'admin',
                'password' => 'Admin@123',
            ],
            [
                'name'     => 'Priya Teacher',
                'email'    => 'teacher@creatix.edu',
                'phone'    => '9000000002',
                'role'     => 'teacher',
                'password' => 'Teacher@123',
            ],
            [
                'name'     => 'Rahul Student',
                'email'    => 'student@creatix.edu',
                'phone'    => '9000000003',
                'role'     => 'student',
                'password' => 'Student@123',
            ],
            [
                'name'     => 'Amit Staff',
                'email'    => 'staff@creatix.edu',
                'phone'    => '9000000004',
                'role'     => 'staff',
                'password' => 'Staff@123',
            ],
            [
                'name'     => 'Neha Sales',
                'email'    => 'sales@creatix.edu',
                'phone'    => '9000000005',
                'role'     => 'sales',
                'password' => 'Sales@123',
            ],
            [
                'name'     => 'Pooja Receptionist',
                'email'    => 'receptionist@creatix.edu',
                'phone'    => '9000000006',
                'role'     => 'receptionist',
                'password' => 'Recept@123',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name'                 => $userData['name'],
                    'phone'                => $userData['phone'],
                    'password'             => Hash::make($userData['password']),
                    'role'                 => $userData['role'],
                    'status'               => 'active',
                    'branch_id'            => $branch->id,
                    'onboarding_completed' => true,
                    'email_verified_at'    => now(),
                ]
            );

            // Assign Spatie role
            $user->syncRoles([$userData['role']]);

            // Initialize complete onboarding record
            $totalSteps = match ($userData['role']) {
                'admin', 'staff'           => 3,
                'teacher', 'student'       => 4,
                'sales', 'receptionist'    => 2,
                default                    => 3,
            };

            OnboardingStep::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'role'            => $userData['role'],
                    'completed_steps' => range(1, $totalSteps),
                    'current_step'    => $totalSteps + 1,
                    'total_steps'     => $totalSteps,
                    'is_complete'     => true,
                    'completed_at'    => now(),
                ]
            );

            $this->command->info("✅ Created user: {$userData['email']} / {$userData['password']}");
        }

        $this->command->info('');
        $this->command->info('🎉 Demo data seeded! Login credentials:');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            collect($users)->map(fn ($u) => [$u['role'], $u['email'], $u['password']])->toArray()
        );
    }
}
