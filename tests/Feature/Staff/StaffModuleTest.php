<?php

namespace Tests\Feature\Staff;

use Tests\TestCase;
use App\Models\User;
use App\Models\StaffProfile;
use App\Models\StaffAttendance;
use App\Models\LeaveRequest;
use App\Models\StaffTask;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StaffModuleTest extends TestCase
{
    private User $staffUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staffUser = User::where('email', 'staff@creatix.edu')->first();
        if (!$this->staffUser) {
            $this->staffUser = User::factory()->create([
                'name'                 => 'Amit Staff',
                'email'                => 'staff@creatix.edu',
                'role'                 => 'staff',
                'status'               => 'active',
                'onboarding_completed' => true,
            ]);
            $this->staffUser->syncRoles(['staff']);
        }
    }

    public function test_staff_dashboard_loads_with_dynamic_data(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.dashboard'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/Dashboard')
            ->has('stats')
            ->has('scheduleRows')
            ->has('notifications')
            ->has('deadlines')
        );
    }

    public function test_staff_attendance_page_loads_and_clock_toggle_works(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.attendance'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/Attendance')
            ->has('clockedIn')
            ->has('logs')
            ->has('monthlyRate')
        );

        // Test Clock action
        $postResponse = $this->actingAs($this->staffUser)->post(route('staff.attendance.clock'));
        $postResponse->assertSessionHas('success');
    }

    public function test_staff_qr_attendance_loads(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.attendance.qr'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/QrAttendance')
            ->has('user')
            ->has('profile')
        );
    }

    public function test_staff_schedule_loads(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.schedule'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/Schedule')
            ->has('timetable')
            ->has('days')
        );
    }

    public function test_staff_leave_page_and_leave_application_submission(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.leave'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/Leave')
            ->has('leaveRequests')
            ->has('quota')
        );

        // Apply new leave
        $postResponse = $this->actingAs($this->staffUser)->post(route('staff.leave.apply'), [
            'type'      => 'Casual Leave',
            'from_date' => now()->addDays(5)->toDateString(),
            'to_date'   => now()->addDays(6)->toDateString(),
            'reason'    => 'Family function at native place',
        ]);
        $postResponse->assertSessionHas('success');

        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $this->staffUser->id,
            'reason'  => 'Family function at native place',
            'status'  => 'pending',
        ]);
    }

    public function test_staff_tasks_page_and_toggle_action(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.tasks'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/Tasks')
            ->has('tasks')
            ->has('pendingCount')
            ->has('completedCount')
        );

        $task = StaffTask::where('user_id', $this->staffUser->id)->first();
        if ($task) {
            $postResponse = $this->actingAs($this->staffUser)->post(route('staff.tasks.toggle', $task->id));
            $postResponse->assertSessionHas('success');
        }
    }

    public function test_staff_performance_loads(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.performance'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/Performance')
            ->has('overallScore')
            ->has('grade')
            ->has('kpis')
            ->has('appraisals')
        );
    }

    public function test_staff_materials_loads(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.materials'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/Materials')
            ->has('materials')
        );
    }

    public function test_staff_notifications_loads(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.notifications'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/Notifications')
            ->has('notifications')
        );
    }

    public function test_staff_profile_loads_and_updates(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('staff.profile'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staff/Profile')
            ->has('user')
            ->has('profile')
        );

        $putResponse = $this->actingAs($this->staffUser)->put(route('staff.profile.update'), [
            'name'                    => 'Amit Kumar Staff',
            'phone'                   => '+91 99999 88888',
            'phone_alt'               => '+91 98765 43210',
            'address'                 => '123 New Tech Park, Bangalore',
            'city'                    => 'Bangalore',
            'state'                   => 'Karnataka',
            'pincode'                 => '560001',
            'emergency_contact_name'  => 'Neha Verma',
            'emergency_contact_phone' => '+91 98888 77777',
            'emergency_contact_relation' => 'Spouse',
        ]);
        $putResponse->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id'    => $this->staffUser->id,
            'name'  => 'Amit Kumar Staff',
            'phone' => '+91 99999 88888',
        ]);
    }
}
