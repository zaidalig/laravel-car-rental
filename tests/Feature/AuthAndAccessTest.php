<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_owner_can_view_dashboard(): void
    {
        $user = User::create([
            'name' => 'Owner',
            'email' => 'owner@test.local',
            'password' => 'password',
            'role' => 'owner',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_owner_can_access_all_modules(): void
    {
        $user = User::create([
            'name' => 'Owner',
            'email' => 'owner-all@test.local',
            'password' => 'password',
            'role' => 'owner',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/vehicles')->assertOk();
        $this->actingAs($user)->get('/rentals')->assertOk();
        $this->actingAs($user)->get('/users')->assertOk();
    }

    public function test_agent_can_manage_fleet_but_not_users(): void
    {
        $user = User::create([
            'name' => 'Agent',
            'email' => 'agent@test.local',
            'password' => 'password',
            'role' => 'agent',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/vehicles')->assertOk();
        $this->actingAs($user)->get('/rentals')->assertOk();
        $this->actingAs($user)->get('/users')->assertForbidden();
    }

    public function test_desk_can_manage_rentals_but_not_fleet(): void
    {
        $user = User::create([
            'name' => 'Desk',
            'email' => 'desk@test.local',
            'password' => 'password',
            'role' => 'desk',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/rentals')->assertOk();
        $this->actingAs($user)->get('/vehicles')->assertForbidden();
    }

    public function test_viewer_cannot_manage_rentals(): void
    {
        $user = User::create([
            'name' => 'Viewer',
            'email' => 'viewer@test.local',
            'password' => 'password',
            'role' => 'viewer',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/rentals')->assertForbidden();
    }
}
