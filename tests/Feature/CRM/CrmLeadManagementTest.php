<?php

namespace Tests\Feature\CRM;

use App\Models\User;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Lead;
use App\Models\StudentProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmLeadManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Branch $branch;
    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $this->branch = Branch::create([
            'name'      => 'Mumbai Main Branch',
            'code'      => 'MUM-01',
            'city'      => 'Mumbai',
            'is_active' => true,
        ]);

        $this->course = Course::create([
            'branch_id'      => $this->branch->id,
            'name'           => 'Full Stack Web Dev',
            'code'           => 'FSD-101',
            'duration_weeks' => 24,
            'total_fee'      => 45000,
            'is_active'      => true,
        ]);

        $this->admin = User::create([
            'name'                 => 'Super Admin',
            'email'                => 'admin@creatix.edu',
            'phone'                => '9999999999',
            'password'             => bcrypt('Admin@123'),
            'role'                 => 'admin',
            'status'               => 'active',
            'branch_id'            => $this->branch->id,
            'onboarding_completed' => true,
        ]);

        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_leads_submodule()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.crm.leads'));

        $response->assertStatus(200);
        $response->assertSee('Lead Management');
    }

    public function test_admin_can_view_followup_submodule()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.crm.followup'));

        $response->assertStatus(200);
        $response->assertSee('Follow-up Management');
    }

    public function test_admin_can_view_registration_submodule()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.crm.registration'));

        $response->assertStatus(200);
        $response->assertSee('Student Registration');
    }

    public function test_admin_can_view_documents_submodule()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.crm.documents'));

        $response->assertStatus(200);
        $response->assertSee('Document Verification');
    }

    public function test_admin_can_view_status_pipeline_submodule()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.crm.status'));

        $response->assertStatus(200);
        $response->assertSee('Admission Status Pipeline');
    }

    public function test_admin_can_create_lead_with_branch_and_course_relations()
    {
        $leadData = [
            'name'               => 'Rohan Sharma',
            'email'              => 'rohan@example.com',
            'phone'              => '9876543210',
            'city'               => 'Mumbai',
            'source'             => 'Website',
            'branch_id'          => $this->branch->id,
            'course_id'          => $this->course->id,
            'status'             => 'new',
            'next_followup_date' => now()->addDays(2)->toDateString(),
            'notes'              => 'Interested in weekend batch',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.crm.leads.store'), $leadData);

        $response->assertRedirect();
        $this->assertDatabaseHas('leads', [
            'name'       => 'Rohan Sharma',
            'email'      => 'rohan@example.com',
            'branch_id'  => $this->branch->id,
            'course_id'  => $this->course->id,
            'created_by' => $this->admin->id,
        ]);
    }

    public function test_admin_can_update_lead()
    {
        $lead = Lead::create([
            'name'       => 'Original Name',
            'email'      => 'original@example.com',
            'phone'      => '9000000000',
            'branch_id'  => $this->branch->id,
            'created_by' => $this->admin->id,
            'status'     => 'new',
        ]);

        $updateData = [
            'name'   => 'Updated Name',
            'phone'  => '9000000000',
            'status' => 'interested',
            'notes'  => 'Client expressed high interest.',
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.crm.leads.update', $lead->id), $updateData);

        $response->assertRedirect();
        $this->assertDatabaseHas('leads', [
            'id'     => $lead->id,
            'name'   => 'Updated Name',
            'status' => 'interested',
        ]);
    }

    public function test_admin_can_record_lead_followup()
    {
        $lead = Lead::create([
            'name'       => 'Followup Test Lead',
            'phone'      => '9111111111',
            'branch_id'  => $this->branch->id,
            'created_by' => $this->admin->id,
            'status'     => 'new',
        ]);

        $followupData = [
            'lead_id'            => $lead->id,
            'type'               => 'call',
            'outcome'            => 'interested',
            'next_followup_date' => now()->addDays(5)->toDateString(),
            'notes'              => 'Discussed fee structure.',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.crm.followup.store'), $followupData);

        $response->assertRedirect();
        $this->assertDatabaseHas('lead_followups', [
            'lead_id' => $lead->id,
            'done_by' => $this->admin->id,
            'type'    => 'call',
            'outcome' => 'interested',
        ]);

        $this->assertDatabaseHas('leads', [
            'id'     => $lead->id,
            'status' => 'interested',
        ]);
    }

    public function test_admin_can_convert_lead_to_student()
    {
        $lead = Lead::create([
            'name'       => 'Convertible Lead',
            'email'      => 'student.lead@example.com',
            'phone'      => '9222222222',
            'branch_id'  => $this->branch->id,
            'course_id'  => $this->course->id,
            'created_by' => $this->admin->id,
            'status'     => 'interested',
        ]);

        $convertData = [
            'branch_id' => $this->branch->id,
            'course_id' => $this->course->id,
            'password'  => 'Student@123',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.crm.leads.convert', $lead->id), $convertData);

        $response->assertRedirect();
        $this->assertDatabaseHas('leads', [
            'id'     => $lead->id,
            'status' => 'converted',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'student.lead@example.com',
            'role'  => 'student',
        ]);

        $this->assertDatabaseHas('student_profiles', [
            'branch_id'  => $this->branch->id,
            'first_name' => 'Convertible',
        ]);
    }

    public function test_admin_can_delete_lead()
    {
        $lead = Lead::create([
            'name'       => 'To Be Deleted',
            'phone'      => '9333333333',
            'branch_id'  => $this->branch->id,
            'created_by' => $this->admin->id,
            'status'     => 'new',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.crm.leads.delete', $lead->id));

        $response->assertRedirect();
        $this->assertSoftDeleted('leads', ['id' => $lead->id]);
    }
}
