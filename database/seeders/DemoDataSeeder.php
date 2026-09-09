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

            // Seed role-specific profiles & demo datasets
            if ($user->role === 'staff') {
                \App\Models\StaffProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'branch_id'                  => $branch->id,
                        'department_id'              => $dept->id,
                        'employee_id'                => 'STF-2023-084',
                        'designation'                => 'Senior Lecturer',
                        'dob'                        => '1990-05-15',
                        'gender'                     => 'male',
                        'phone_alt'                  => '+91 98765 43210',
                        'address'                    => 'Flat 402, Green Glen Heights, Sector 14, City',
                        'city'                       => 'Bangalore',
                        'state'                      => 'Karnataka',
                        'pincode'                    => '560001',
                        'salary'                     => 65000.00,
                        'joining_date'               => '2020-08-12',
                        'emergency_contact_name'     => 'Anjali Verma',
                        'emergency_contact_phone'    => '+91 98765 00000',
                        'emergency_contact_relation' => 'Spouse',
                    ]
                );

                // Seed Attendance logs
                $dates = [
                    ['date' => now()->toDateString(), 'in' => now()->startOfDay()->addHours(8)->addMinutes(54), 'out' => null, 'status' => 'present', 'mins' => 375],
                    ['date' => now()->subDay()->toDateString(), 'in' => now()->subDay()->startOfDay()->addHours(8)->addMinutes(58), 'out' => now()->subDay()->startOfDay()->addHours(17)->addMinutes(2), 'status' => 'present', 'mins' => 484],
                    ['date' => now()->subDays(2)->toDateString(), 'in' => now()->subDays(2)->startOfDay()->addHours(9)->addMinutes(12), 'out' => now()->subDays(2)->startOfDay()->addHours(17)->addMinutes(10), 'status' => 'present', 'mins' => 478],
                    ['date' => now()->subDays(3)->toDateString(), 'in' => now()->subDays(3)->startOfDay()->addHours(8)->addMinutes(50), 'out' => now()->subDays(3)->startOfDay()->addHours(17)->addMinutes(0), 'status' => 'present', 'mins' => 490],
                    ['date' => now()->subDays(4)->toDateString(), 'in' => null, 'out' => null, 'status' => 'on_leave', 'mins' => 0],
                ];

                foreach ($dates as $d) {
                    \App\Models\StaffAttendance::updateOrCreate(
                        ['user_id' => $user->id, 'attendance_date' => $d['date']],
                        [
                            'branch_id'       => $branch->id,
                            'check_in_at'     => $d['in'],
                            'check_out_at'    => $d['out'],
                            'working_minutes' => $d['mins'],
                            'status'          => $d['status'],
                        ]
                    );
                }

                // Seed Leave Requests
                $leaves = [
                    ['type' => 'casual', 'from' => now()->addDays(2), 'to' => now()->addDays(3), 'days' => 2, 'reason' => 'Personal work at hometown', 'status' => 'approved'],
                    ['type' => 'medical', 'from' => now()->addDays(10), 'to' => now()->addDays(10), 'days' => 1, 'reason' => 'Routine medical health checkup', 'status' => 'pending'],
                    ['type' => 'earned', 'from' => now()->subMonth(), 'to' => now()->subMonth()->addDays(3), 'days' => 4, 'reason' => 'Family vacation trip', 'status' => 'approved'],
                    ['type' => 'casual', 'from' => now()->subMonths(2), 'to' => now()->subMonths(2), 'days' => 1, 'reason' => 'Urgent household errand', 'status' => 'rejected'],
                ];

                foreach ($leaves as $l) {
                    \App\Models\LeaveRequest::updateOrCreate(
                        ['user_id' => $user->id, 'from_date' => $l['from']->toDateString()],
                        [
                            'branch_id'  => $branch->id,
                            'type'       => $l['type'],
                            'to_date'    => $l['to']->toDateString(),
                            'total_days' => $l['days'],
                            'reason'     => $l['reason'],
                            'status'     => $l['status'],
                        ]
                    );
                }

                // Seed Staff Tasks
                $tasks = [
                    ['title' => 'Upload Mid-Term Exam Question Papers', 'category' => 'Academics', 'priority' => 'High', 'due_date' => now()->addDays(2), 'completed' => false],
                    ['title' => 'Verify Student Attendance Shortage List', 'category' => 'Administration', 'priority' => 'Medium', 'due_date' => now()->addDays(4), 'completed' => false],
                    ['title' => 'Grade CS-301 Assignment 2 Submissions', 'category' => 'Grading', 'priority' => 'High', 'due_date' => now()->addDays(3), 'completed' => true, 'completed_at' => now()->subDay()],
                    ['title' => 'Submit AI Lab Equipment Requirement Note', 'category' => 'Infrastructure', 'priority' => 'Low', 'due_date' => now()->addDays(8), 'completed' => false],
                    ['title' => 'Prepare Faculty Monthly Progress Report', 'category' => 'Reporting', 'priority' => 'Medium', 'due_date' => now()->addDays(12), 'completed' => false],
                ];

                foreach ($tasks as $t) {
                    \App\Models\StaffTask::updateOrCreate(
                        ['user_id' => $user->id, 'title' => $t['title']],
                        $t
                    );
                }

                // Seed User Notifications
                $notifs = [
                    ['title' => 'Faculty Meeting Rescheduled', 'body' => "Tomorrow's sync moved to 3:00 PM in Main Hall.", 'type' => 'announcements', 'is_read' => false],
                    ['title' => 'Leave Application Approved', 'body' => 'Your casual leave request for Oct 26 has been approved by HOD.', 'type' => 'leave', 'is_read' => false],
                    ['title' => '15 New Assignment Submissions', 'body' => 'Students uploaded DSA Assignment 2 for review.', 'type' => 'tasks', 'is_read' => false],
                    ['title' => 'Exam Hall Invigilation Duties Assigned', 'body' => 'You are assigned as chief invigilator for Block B Room 102 on Nov 05.', 'type' => 'announcements', 'is_read' => true],
                ];

                foreach ($notifs as $n) {
                    \App\Models\UserNotification::updateOrCreate(
                        ['user_id' => $user->id, 'title' => $n['title']],
                        $n
                    );
                }
            }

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
