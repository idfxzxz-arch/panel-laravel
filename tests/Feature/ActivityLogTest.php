<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::create(['name' => 'Super Admin']);
        Role::create(['name' => 'Staff']);
    }

    public function test_super_admin_can_view_activity_logs()
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Admin');

        $response = $this->actingAs($superAdmin)->get('/activity-logs');

        $response->assertStatus(200);
    }

    public function test_staff_cannot_view_activity_logs()
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');

        $response = $this->actingAs($staff)->get('/activity-logs');

        $response->assertStatus(403);
    }

    public function test_activity_log_is_recorded_on_login()
    {
        $user = User::factory()->create([
            'password' => bcrypt($password = 'password'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => $password,
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        
        $this->assertDatabaseHas('activity_log', [
            'event' => 'login',
            'subject_type' => User::class,
            'subject_id' => $user->id,
        ]);
        
        $user->refresh();
        $this->assertNotNull($user->last_login_at);
    }
}
