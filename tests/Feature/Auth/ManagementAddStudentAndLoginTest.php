<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\StudentProfile;
use App\Models\OnboardingStep;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ManagementAddStudentAndLoginTest extends TestCase
{
    use RefreshDatabase;

    private Branch $branch;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $this->branch = Branch::create([
            'name' => 'HQ Branch', 'code' => 'HQ-001', 'is_active' => true,
        ]);

        $this->admin = User::create([
            'name'                 => 'Admin User',
            'email'                => 'admin@test.com',
            'password'             => bcrypt('Admin@123'),
            'role'                 => 'admin',
            'status'               => 'active',
            'branch_id'            => $this->branch->id,
            'onboarding_completed' => true,
            'email_verified_at'    => now(),
        ]);
        $this->admin->assignRole('admin');

        OnboardingStep::create([
            'user_id'         => $this->admin->id,
            'role'            => 'admin',
            'completed_steps' => [1, 2, 3],
            'current_step'    => 4,
            'total_steps'     => 3,
            'is_complete'     => true,
        ]);
    }

    /** @test */
    public function management_can_register_student_and_student_can_login_and_complete_onboarding(): void
    {
        // 1. Admin registers new student
        $response = $this->actingAs($this->admin)->post('/admin/students/register', [
            'first_name' => 'Rohan',
            'last_name'  => 'Mehta',
            'email'      => 'rohan.mehta@test.com',
            'phone'      => '9123456789',
            'password'   => 'Student@123',
        ]);

        $response->assertRedirect(route('admin.students'));

        // Verify student created in DB
        $newStudent = User::where('email', 'rohan.mehta@test.com')->first();
        $this->assertNotNull($newStudent);
        $this->assertEquals('student', $newStudent->role);
        $this->assertFalse($newStudent->onboarding_completed);
        $this->assertNotNull($newStudent->studentProfile);
        $this->assertEquals('Rohan', $newStudent->studentProfile->first_name);

        // 2. Admin logs out
        $this->post('/logout');
        $this->assertGuest();

        // 3. New student logs in
        $loginResponse = $this->post('/login', [
            'email'    => 'rohan.mehta@test.com',
            'password' => 'Student@123',
            'role'     => 'student',
        ]);

        $this->assertAuthenticatedAs($newStudent);

        // System should redirect new student to step 1 of onboarding wizard!
        $loginResponse->assertRedirect(route('onboarding.student.step', ['step' => 1]));

        // 4. Student submits onboarding step 1
        $step1Res = $this->actingAs($newStudent)->post(route('onboarding.student.step.save', ['step' => 1]), [
            'first_name'     => 'Rohan',
            'last_name'      => 'Mehta',
            'guardian_name'  => 'Suresh Mehta',
            'guardian_phone' => '9876500000',
        ]);
        $step1Res->assertRedirect(route('onboarding.student.step', ['step' => 2]));

        // Student submits step 2
        $step2Res = $this->actingAs($newStudent)->post(route('onboarding.student.step.save', ['step' => 2]), [
            'last_qualification' => 'B.Tech',
        ]);
        $step2Res->assertRedirect(route('onboarding.student.step', ['step' => 3]));

        // Student submits step 3
        $step3Res = $this->actingAs($newStudent)->post(route('onboarding.student.step.save', ['step' => 3]), []);
        $step3Res->assertRedirect(route('onboarding.student.step', ['step' => 4]));

        // Student submits step 4 (final step)
        $step4Res = $this->actingAs($newStudent)->post(route('onboarding.student.step.save', ['step' => 4]), []);

        // Should complete onboarding and redirect to student dashboard!
        $step4Res->assertRedirect(route('student.dashboard'));

        $this->assertTrue($newStudent->fresh()->onboarding_completed);

        // 5. Verify student can access dashboard now
        $dashRes = $this->actingAs($newStudent)->get('/student');
        $dashRes->assertStatus(200);
    }
}
