<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBranchManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $this->admin = User::create([
            'name'                 => 'Branch Admin',
            'email'                => 'branchadmin@creatix.edu',
            'password'             => bcrypt('Admin@123'),
            'role'                 => 'admin',
            'status'               => 'active',
            'onboarding_completed' => true,
        ]);

        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_branches_list()
    {
        Branch::create([
            'name'      => 'Pune Campus',
            'code'      => 'PUN-01',
            'city'      => 'Pune',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.branches.index'));

        $response->assertStatus(200);
        $response->assertSee('Pune Campus');
    }

    public function test_admin_can_create_branch()
    {
        $branchData = [
            'name'    => 'Delhi Campus',
            'code'    => 'DEL-01',
            'city'    => 'New Delhi',
            'state'   => 'Delhi',
            'address' => 'Connaught Place Center',
            'phone'   => '9876543210',
            'email'   => 'delhi@creatix.edu',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.branches.store'), $branchData);

        $response->assertRedirect();
        $this->assertDatabaseHas('branches', [
            'name' => 'Delhi Campus',
            'code' => 'DEL-01',
            'city' => 'New Delhi',
        ]);
    }

    public function test_admin_can_update_branch()
    {
        $branch = Branch::create([
            'name'      => 'Original Branch',
            'code'      => 'ORIG-01',
            'city'      => 'Original City',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.branches.update', $branch->id), [
            'name'      => 'Updated Branch Name',
            'code'      => 'ORIG-01',
            'city'      => 'New City',
            'is_active' => 0,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('branches', [
            'id'        => $branch->id,
            'name'      => 'Updated Branch Name',
            'city'      => 'New City',
            'is_active' => false,
        ]);
    }

    public function test_admin_can_delete_branch()
    {
        $branch = Branch::create([
            'name'      => 'Temporary Branch',
            'code'      => 'TMP-01',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.branches.delete', $branch->id));

        $response->assertRedirect();
        $this->assertSoftDeleted('branches', ['id' => $branch->id]);
    }
}
