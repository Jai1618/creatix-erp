<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Batch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCourseManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Branch $branch;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $this->branch = Branch::create([
            'name'      => 'Course Campus',
            'code'      => 'CRS-01',
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name'                 => 'Course Admin',
            'email'                => 'courseadmin@creatix.edu',
            'password'             => bcrypt('Admin@123'),
            'role'                 => 'admin',
            'status'               => 'active',
            'onboarding_completed' => true,
        ]);

        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_courses_page()
    {
        Course::create([
            'branch_id' => $this->branch->id,
            'name'      => 'Python Foundations',
            'code'      => 'PY-101',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.courses'));

        $response->assertStatus(200);
        $response->assertSee('Python Foundations');
    }

    public function test_admin_can_create_course()
    {
        $courseData = [
            'branch_id'      => $this->branch->id,
            'name'           => 'Data Science Advanced',
            'code'           => 'DS-301',
            'duration_weeks' => 16,
            'total_fee'      => 50000,
            'description'    => 'Deep learning & Neural networks',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $courseData);

        $response->assertRedirect();
        $this->assertDatabaseHas('courses', [
            'name'       => 'Data Science Advanced',
            'code'       => 'DS-301',
            'fee_amount' => 50000,
        ]);
    }

    public function test_admin_can_update_course()
    {
        $course = Course::create([
            'branch_id' => $this->branch->id,
            'name'      => 'Initial Course',
            'code'      => 'INIT-01',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.courses.update', $course->id), [
            'name'           => 'Renamed Course',
            'code'           => 'INIT-01',
            'duration_weeks' => 12,
            'total_fee'      => 30000,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('courses', [
            'id'   => $course->id,
            'name' => 'Renamed Course',
        ]);
    }

    public function test_admin_can_delete_course()
    {
        $course = Course::create([
            'branch_id' => $this->branch->id,
            'name'      => 'Temporary Course',
            'code'      => 'TMP-99',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.courses.delete', $course->id));

        $response->assertRedirect();
        $this->assertSoftDeleted('courses', ['id' => $course->id]);
    }

    public function test_admin_can_create_batch_for_course()
    {
        $course = Course::create([
            'branch_id' => $this->branch->id,
            'name'      => 'Java Enterprise',
            'code'      => 'JAVA-101',
            'is_active' => true,
        ]);

        $batchData = [
            'course_id'  => $course->id,
            'branch_id'  => $this->branch->id,
            'name'       => 'Morning Batch Alpha',
            'start_date' => now()->toDateString(),
            'end_date'   => now()->addMonths(4)->toDateString(),
            'status'     => 'active',
            'max_seats'  => 30,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.batches.store'), $batchData);

        $response->assertRedirect();
        $this->assertDatabaseHas('batches', [
            'course_id' => $course->id,
            'name'      => 'Morning Batch Alpha',
            'status'    => 'active',
        ]);
    }
}
