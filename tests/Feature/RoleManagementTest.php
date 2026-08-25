<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup permissions
        Permission::create(['name' => 'roles.view']);
        Permission::create(['name' => 'roles.create']);
        Permission::create(['name' => 'roles.update']);
        Permission::create(['name' => 'roles.delete']);
        
        $superAdminRole = Role::create(['name' => 'Super Admin']);
        // Super Admin gets all permissions implicitly via Gate check in AuthServiceProvider, 
        // but for the sake of the test setup we can assign them or just let the Gate handle it.
        // Actually, we'll assign it to avoid test logic issues.
        $superAdminRole->givePermissionTo(Permission::all());

        Role::create(['name' => 'Staff']);
    }

    public function test_super_admin_can_view_roles_list()
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Admin');

        $response = $this->actingAs($superAdmin)->get('/roles');

        $response->assertStatus(200);
    }

    public function test_non_super_admin_cannot_view_roles_list()
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');

        $response = $this->actingAs($staff)->get('/roles');

        $response->assertStatus(403);
    }

    public function test_super_admin_can_create_role()
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Admin');

        $roleData = [
            'name' => 'New Test Role',
            'permissions' => ['roles.view', 'roles.create'],
        ];

        $response = $this->actingAs($superAdmin)->post('/roles', $roleData);

        $response->assertRedirect('/roles');
        $this->assertDatabaseHas('roles', ['name' => 'New Test Role']);
        
        $role = Role::where('name', 'New Test Role')->first();
        $this->assertTrue($role->hasPermissionTo('roles.view'));
        $this->assertTrue($role->hasPermissionTo('roles.create'));
    }

    public function test_super_admin_can_update_role()
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Admin');
        
        $roleToEdit = Role::create(['name' => 'Role To Edit']);

        $updateData = [
            'name' => 'Updated Role Name',
            'permissions' => ['roles.update'],
        ];

        $response = $this->actingAs($superAdmin)->put('/roles/' . $roleToEdit->id, $updateData);

        $response->assertRedirect('/roles');
        $this->assertDatabaseHas('roles', [
            'id' => $roleToEdit->id,
            'name' => 'Updated Role Name',
        ]);
        
        $role = Role::find($roleToEdit->id);
        $this->assertTrue($role->hasPermissionTo('roles.update'));
        $this->assertFalse($role->hasPermissionTo('roles.view')); // Because we replaced the permissions
    }

    public function test_super_admin_can_delete_custom_role()
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Admin');
        
        $roleToDelete = Role::create(['name' => 'Custom Role']);

        $response = $this->actingAs($superAdmin)->delete('/roles/' . $roleToDelete->id);

        $response->assertRedirect('/roles');
        $this->assertDatabaseMissing('roles', ['id' => $roleToDelete->id]);
    }

    public function test_super_admin_cannot_delete_core_roles()
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Admin');
        
        $staffRole = Role::where('name', 'Staff')->first();

        $response = $this->actingAs($superAdmin)->delete('/roles/' . $staffRole->id);

        $response->assertStatus(403);
        $this->assertDatabaseHas('roles', ['id' => $staffRole->id]);
    }
}
