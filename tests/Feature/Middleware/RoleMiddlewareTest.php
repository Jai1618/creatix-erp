<?php

namespace Tests\Feature\Middleware;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\OnboardingStep;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * RoleMiddlewareTest — tests that routes are properly protected by role guards.
 */
class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    private Branch $branch;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $this->branch = Branch::create([
            'name' => 'Test Branch', 'code' => 'TEST-001', 'is_active' => true,
        ]);
    }

    private function makeUser(string $role): User
    {
        $user = User::create([
            'name'                 => ucfirst($role),
            'email'                => $role . '@test.com',
            'password'             => bcrypt('password'),
            'role'                 => $role,
            'status'               => 'active',
            'branch_id'            => $this->branch->id,
            'onboarding_completed' => true,
            'email_verified_at'    => now(),
        ]);
        $user->assignRole($role);
        OnboardingStep::create([
            'user_id'         => $user->id,
            'role'            => $role,
            'completed_steps' => [1, 2, 3],
            'current_step'    => 4,
            'total_steps'     => 3,
            'is_complete'     => true,
            'completed_at'    => now(),
        ]);
        return $user;
    }

    // ─── Guest Access ───────────────────────────────────────────────────────

    /** @test */
    public function guest_cannot_access_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    /** @test */
    public function guest_cannot_access_teacher_dashboard(): void
    {
        $this->get('/teacher')->assertRedirect('/login');
    }

    /** @test */
    public function guest_cannot_access_student_dashboard(): void
    {
        $this->get('/student')->assertRedirect('/login');
    }

    /** @test */
    public function guest_cannot_access_sales_dashboard(): void
    {
        $this->get('/sales')->assertRedirect('/login');
    }

    // ─── Cross-Role Access Blocked ───────────────────────────────────────────

    /** @test */
    public function teacher_cannot_access_admin_dashboard(): void
    {
        $teacher = $this->makeUser('teacher');

        $this->actingAs($teacher)
             ->get('/admin')
             ->assertRedirect('/login');
    }

    /** @test */
    public function student_cannot_access_admin_dashboard(): void
    {
        $student = $this->makeUser('student');

        $this->actingAs($student)
             ->get('/admin')
             ->assertRedirect('/login');
    }

    /** @test */
    public function student_cannot_access_teacher_dashboard(): void
    {
        $student = $this->makeUser('student');

        $this->actingAs($student)
             ->get('/teacher')
             ->assertRedirect('/login');
    }

    /** @test */
    public function sales_cannot_access_admin_dashboard(): void
    {
        $sales = $this->makeUser('sales');

        $this->actingAs($sales)
             ->get('/admin')
             ->assertRedirect('/login');
    }

    /** @test */
    public function admin_cannot_access_student_dashboard(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
             ->get('/student')
             ->assertRedirect('/login');
    }

    // ─── Correct Role Access Allowed ────────────────────────────────────────

    /** @test */
    public function admin_can_access_admin_dashboard(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
             ->get('/admin')
             ->assertStatus(200);
    }

    /** @test */
    public function teacher_can_access_teacher_dashboard(): void
    {
        $teacher = $this->makeUser('teacher');

        $this->actingAs($teacher)
             ->get('/teacher')
             ->assertStatus(200);
    }

    /** @test */
    public function student_can_access_student_dashboard(): void
    {
        $student = $this->makeUser('student');

        $this->actingAs($student)
             ->get('/student')
             ->assertStatus(200);
    }

    // ─── Onboarding Guard ───────────────────────────────────────────────────

    /** @test */
    public function incomplete_onboarding_redirects_to_wizard(): void
    {
        $teacher = User::create([
            'name'                 => 'New Teacher',
            'email'                => 'newteacher@test.com',
            'password'             => bcrypt('password'),
            'role'                 => 'teacher',
            'status'               => 'active',
            'branch_id'            => $this->branch->id,
            'onboarding_completed' => false,
            'email_verified_at'    => now(),
        ]);
        $teacher->assignRole('teacher');
        OnboardingStep::create([
            'user_id'         => $teacher->id,
            'role'            => 'teacher',
            'completed_steps' => [],
            'current_step'    => 1,
            'total_steps'     => 4,
            'is_complete'     => false,
        ]);

        $this->actingAs($teacher)
             ->get('/teacher')
             ->assertRedirect(route('onboarding.teacher.step', ['step' => 1]));
    }
}
