<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup permissions
        Permission::create(['name' => 'users.view']);
        Permission::create(['name' => 'users.create']);
        Permission::create(['name' => 'users.update']);
        Permission::create(['name' => 'users.delete']);
        
        $adminRole = Role::create(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());
    }

    public function test_admin_can_view_users_list()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $response = $this->actingAs($admin)->get('/users');

        $response->assertStatus(200);
    }

    public function test_unauthorized_user_cannot_view_users_list()
    {
        $user = User::factory()->create(); // No roles

        $response = $this->actingAs($user)->get('/users');

        $response->assertStatus(403);
    }

    public function test_admin_can_create_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $userData = [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'status' => 'Active',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        $response = $this->actingAs($admin)->post('/users', $userData);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', ['email' => 'newuser@example.com']);
    }

    public function test_admin_can_update_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        
        $userToEdit = User::factory()->create();

        $updateData = [
            'name' => 'Updated Name',
            'email' => $userToEdit->email,
            'status' => 'Inactive',
        ];

        $response = $this->actingAs($admin)->put('/users/' . $userToEdit->id, $updateData);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'id' => $userToEdit->id,
            'name' => 'Updated Name',
            'status' => 'Inactive',
        ]);
    }

    public function test_admin_can_delete_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        
        $userToDelete = User::factory()->create();

        $response = $this->actingAs($admin)->delete('/users/' . $userToDelete->id);

        $response->assertRedirect('/users');
        $this->assertSoftDeleted($userToDelete);
    }

    public function test_admin_cannot_delete_self()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $response = $this->actingAs($admin)->delete('/users/' . $admin->id);

        $response->assertStatus(403);
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'deleted_at' => null]);
    }
}
