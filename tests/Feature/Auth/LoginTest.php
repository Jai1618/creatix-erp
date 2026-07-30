<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\OnboardingStep;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * LoginTest — tests role-aware login for all 6 roles.
 * Tests: successful login, wrong role, wrong password, lockout, redirect.
 */
class LoginTest extends TestCase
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

    private function createUser(string $role, string $email, bool $onboarded = true): User
    {
        $user = User::create([
            'name'                 => ucfirst($role) . ' User',
            'email'                => $email,
            'password'             => bcrypt('Test@123'),
            'role'                 => $role,
            'status'               => 'active',
            'branch_id'            => $this->branch->id,
            'onboarding_completed' => $onboarded,
            'email_verified_at'    => now(),
        ]);
        $user->assignRole($role);

        if ($onboarded) {
            OnboardingStep::create([
                'user_id'         => $user->id,
                'role'            => $role,
                'completed_steps' => [1, 2, 3],
                'current_step'    => 4,
                'total_steps'     => 3,
                'is_complete'     => true,
                'completed_at'    => now(),
            ]);
        }

        return $user;
    }

    // ─── Successful Login Tests (per role) ──────────────────────────────────

    /** @test */
    public function admin_can_login_and_redirect_to_dashboard(): void
    {
        $this->createUser('admin', 'admin@test.com');

        $response = $this->post('/login', [
            'email'    => 'admin@test.com',
            'password' => 'Test@123',
            'role'     => 'admin',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    /** @test */
    public function teacher_can_login_and_redirect_to_dashboard(): void
    {
        $this->createUser('teacher', 'teacher@test.com');

        $response = $this->post('/login', [
            'email'    => 'teacher@test.com',
            'password' => 'Test@123',
            'role'     => 'teacher',
        ]);

        $response->assertRedirect(route('teacher.dashboard'));
        $this->assertAuthenticated();
    }

    /** @test */
    public function student_can_login_and_redirect_to_dashboard(): void
    {
        $this->createUser('student', 'student@test.com');

        $response = $this->post('/login', [
            'email'    => 'student@test.com',
            'password' => 'Test@123',
            'role'     => 'student',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();
    }

    /** @test */
    public function staff_can_login_and_redirect_to_dashboard(): void
    {
        $this->createUser('staff', 'staff@test.com');

        $response = $this->post('/login', [
            'email'    => 'staff@test.com',
            'password' => 'Test@123',
            'role'     => 'staff',
        ]);

        $response->assertRedirect(route('staff.dashboard'));
        $this->assertAuthenticated();
    }

    /** @test */
    public function sales_can_login_and_redirect_to_dashboard(): void
    {
        $this->createUser('sales', 'sales@test.com');

        $response = $this->post('/login', [
            'email'    => 'sales@test.com',
            'password' => 'Test@123',
            'role'     => 'sales',
        ]);

        $response->assertRedirect(route('sales.dashboard'));
        $this->assertAuthenticated();
    }

    /** @test */
    public function receptionist_can_login_and_redirect_to_dashboard(): void
    {
        $this->createUser('receptionist', 'recept@test.com');

        $response = $this->post('/login', [
            'email'    => 'recept@test.com',
            'password' => 'Test@123',
            'role'     => 'receptionist',
        ]);

        $response->assertRedirect(route('receptionist.dashboard'));
        $this->assertAuthenticated();
    }

    // ─── Failure Tests ──────────────────────────────────────────────────────

    /** @test */
    public function login_fails_with_wrong_password(): void
    {
        $this->createUser('admin', 'admin2@test.com');

        $response = $this->post('/login', [
            'email'    => 'admin2@test.com',
            'password' => 'wrongpassword',
            'role'     => 'admin',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /** @test */
    public function login_fails_with_wrong_role(): void
    {
        $this->createUser('admin', 'admin3@test.com');

        // Try to login as teacher with admin credentials
        $response = $this->post('/login', [
            'email'    => 'admin3@test.com',
            'password' => 'Test@123',
            'role'     => 'teacher',   // wrong role
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /** @test */
    public function login_requires_valid_role(): void
    {
        $response = $this->post('/login', [
            'email'    => 'test@test.com',
            'password' => 'Test@123',
            'role'     => 'supervillain', // invalid role
        ]);

        $response->assertSessionHasErrors('role');
    }

    /** @test */
    public function inactive_user_cannot_login(): void
    {
        $user = $this->createUser('student', 'inactive@test.com');
        $user->update(['status' => 'inactive']);

        $response = $this->post('/login', [
            'email'    => 'inactive@test.com',
            'password' => 'Test@123',
            'role'     => 'student',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /** @test */
    public function user_redirected_to_onboarding_if_not_complete(): void
    {
        $user = $this->createUser('teacher', 'new_teacher@test.com', onboarded: false);
        $user->update(['onboarding_completed' => false]);

        OnboardingStep::create([
            'user_id'         => $user->id,
            'role'            => 'teacher',
            'completed_steps' => [],
            'current_step'    => 1,
            'total_steps'     => 4,
            'is_complete'     => false,
        ]);

        $response = $this->post('/login', [
            'email'    => 'new_teacher@test.com',
            'password' => 'Test@123',
            'role'     => 'teacher',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('onboarding.teacher.step', ['step' => 1]));
    }

    /** @test */
    public function authenticated_user_cannot_see_login_page(): void
    {
        $user = $this->createUser('admin', 'admin4@test.com');

        $response = $this->actingAs($user)->get('/login');
        $response->assertRedirect();
    }
}
