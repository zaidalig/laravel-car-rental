<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalActivatesVehicleTest extends TestCase
{
    use RefreshDatabase;

    protected function makeReservedRental(): Rental
    {
        $vehicle = Vehicle::create([
            'plate' => 'TST-0001',
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2023,
            'daily_rate' => 50.00,
            'status' => 'available',
        ]);

        $customer = Customer::create([
            'customer_code' => 'CUS-900',
            'name' => 'Test Customer',
            'status' => 'active',
        ]);

        return Rental::create([
            'vehicle_id' => $vehicle->id,
            'customer_id' => $customer->id,
            'start_date' => today(),
            'end_date' => today()->addDays(3),
            'daily_rate' => 50.00,
            'total' => 200.00,
            'status' => 'reserved',
        ]);
    }

    public function test_agent_can_activate_rental_and_vehicle_becomes_rented(): void
    {
        $user = User::create([
            'name' => 'Agent',
            'email' => 'agent-rental@test.local',
            'password' => 'password',
            'role' => 'agent',
            'status' => 'active',
        ]);

        $rental = $this->makeReservedRental();

        $this->actingAs($user)
            ->patch("/rentals/{$rental->id}/activate")
            ->assertRedirect();

        $rental->refresh();
        $this->assertEquals('active', $rental->status);
        $this->assertEquals('rented', $rental->vehicle->fresh()->status);
    }

    public function test_completing_rental_sets_vehicle_available(): void
    {
        $user = User::create([
            'name' => 'Desk',
            'email' => 'desk-rental@test.local',
            'password' => 'password',
            'role' => 'desk',
            'status' => 'active',
        ]);

        $rental = $this->makeReservedRental();
        $rental->update(['status' => 'active']);
        $rental->vehicle->update(['status' => 'rented']);

        $this->actingAs($user)
            ->patch("/rentals/{$rental->id}/complete")
            ->assertRedirect();

        $rental->refresh();
        $this->assertEquals('completed', $rental->status);
        $this->assertEquals('available', $rental->vehicle->fresh()->status);
    }

    public function test_viewer_cannot_activate_rental(): void
    {
        $user = User::create([
            'name' => 'Viewer',
            'email' => 'view-rental@test.local',
            'password' => 'password',
            'role' => 'viewer',
            'status' => 'active',
        ]);

        $rental = $this->makeReservedRental();

        $this->actingAs($user)
            ->patch("/rentals/{$rental->id}/activate")
            ->assertForbidden();

        $this->assertEquals('reserved', $rental->fresh()->status);
        $this->assertEquals('available', $rental->vehicle->fresh()->status);
    }
}
