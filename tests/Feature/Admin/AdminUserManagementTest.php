<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Branch $branch;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $this->branch = Branch::create([
            'name'      => 'Bangalore Hub',
            'code'      => 'BLR-01',
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name'                 => 'Main Admin',
            'email'                => 'mainadmin@creatix.edu',
            'password'             => bcrypt('Admin@123'),
            'role'                 => 'admin',
            'status'               => 'active',
            'branch_id'            => $this->branch->id,
            'onboarding_completed' => true,
        ]);

        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_users_list()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users'));

        $response->assertStatus(200);
        $response->assertSee('User &amp; Roles Management', false);
        $response->assertSee('Main Admin');
    }

    public function test_admin_can_create_user_with_role_profile()
    {
        $userData = [
            'name'      => 'Karan Johar',
            'email'     => 'karan.teacher@creatix.edu',
            'phone'     => '9888877777',
            'password'  => 'Teacher@123',
            'role'      => 'teacher',
            'branch_id' => $this->branch->id,
            'status'    => 'active',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), $userData);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'name'      => 'Karan Johar',
            'email'     => 'karan.teacher@creatix.edu',
            'role'      => 'teacher',
            'branch_id' => $this->branch->id,
        ]);

        $newUser = User::where('email', 'karan.teacher@creatix.edu')->first();
        $this->assertNotNull($newUser->teacherProfile);
    }

    public function test_admin_can_update_user_details()
    {
        $targetUser = User::create([
            'name'                 => 'Staff User',
            'email'                => 'staff.user@creatix.edu',
            'password'             => bcrypt('Staff@123'),
            'role'                 => 'staff',
            'status'               => 'active',
            'branch_id'            => $this->branch->id,
            'onboarding_completed' => true,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $targetUser->id), [
            'name'   => 'Updated Staff Name',
            'email'  => 'staff.user@creatix.edu',
            'role'   => 'sales',
            'status' => 'active',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id'   => $targetUser->id,
            'name' => 'Updated Staff Name',
            'role' => 'sales',
        ]);
    }

    public function test_admin_can_toggle_user_status()
    {
        $targetUser = User::create([
            'name'                 => 'Active User',
            'email'                => 'active.user@creatix.edu',
            'password'             => bcrypt('User@123'),
            'role'                 => 'student',
            'status'               => 'active',
            'onboarding_completed' => true,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.users.toggle-status', $targetUser->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id'     => $targetUser->id,
            'status' => 'inactive',
        ]);
    }

    public function test_admin_can_delete_user()
    {
        $targetUser = User::create([
            'name'                 => 'User To Delete',
            'email'                => 'delete.me@creatix.edu',
            'password'             => bcrypt('User@123'),
            'role'                 => 'student',
            'status'               => 'active',
            'onboarding_completed' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.users.delete', $targetUser->id));

        $response->assertRedirect();
        $this->assertSoftDeleted('users', ['id' => $targetUser->id]);
    }
}
