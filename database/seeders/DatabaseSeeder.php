<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Fleet Owner', 'email' => 'owner@example.com', 'password' => 'password', 'role' => 'owner', 'status' => 'active'],
            ['name' => 'Rental Agent', 'email' => 'agent@example.com', 'password' => 'password', 'role' => 'agent', 'status' => 'active'],
            ['name' => 'Front Desk', 'email' => 'desk@example.com', 'password' => 'password', 'role' => 'desk', 'status' => 'active'],
            ['name' => 'Read Only', 'email' => 'viewer@example.com', 'password' => 'password', 'role' => 'viewer', 'status' => 'inactive'],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        $vehicles = [
            ['plate' => 'ABC-1234', 'make' => 'Toyota', 'model' => 'Corolla', 'year' => 2022, 'daily_rate' => 45.00, 'status' => 'available'],
            ['plate' => 'XYZ-5678', 'make' => 'Honda', 'model' => 'Civic', 'year' => 2021, 'daily_rate' => 42.00, 'status' => 'available'],
            ['plate' => 'DEF-9012', 'make' => 'Ford', 'model' => 'Explorer', 'year' => 2023, 'daily_rate' => 75.00, 'status' => 'rented'],
            ['plate' => 'GHI-3456', 'make' => 'BMW', 'model' => 'X3', 'year' => 2024, 'daily_rate' => 120.00, 'status' => 'available'],
            ['plate' => 'JKL-7890', 'make' => 'Nissan', 'model' => 'Altima', 'year' => 2020, 'daily_rate' => 38.00, 'status' => 'maintenance'],
            ['plate' => 'MNO-2468', 'make' => 'Chevrolet', 'model' => 'Malibu', 'year' => 2022, 'daily_rate' => 40.00, 'status' => 'available'],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }

        $customers = [
            ['customer_code' => 'CUS-001', 'name' => 'Ali Hassan', 'email' => 'ali@mail.test', 'phone' => '+92 300 1111111', 'license_number' => 'DL-10001', 'address' => 'Street 1, Lahore'],
            ['customer_code' => 'CUS-002', 'name' => 'Sara Khan', 'email' => 'sara@mail.test', 'phone' => '+92 300 2222222', 'license_number' => 'DL-10002', 'address' => 'Street 2, Karachi'],
            ['customer_code' => 'CUS-003', 'name' => 'Bilal Ahmed', 'email' => 'bilal@mail.test', 'phone' => '+92 300 3333333', 'license_number' => 'DL-10003', 'address' => 'Street 3, Islamabad'],
            ['customer_code' => 'CUS-004', 'name' => 'Nadia Iqbal', 'email' => 'nadia@mail.test', 'phone' => '+92 300 4444444', 'license_number' => 'DL-10004', 'address' => 'Street 4, Multan'],
            ['customer_code' => 'CUS-005', 'name' => 'Omar Farooq', 'email' => 'omar@mail.test', 'phone' => '+92 300 5555555', 'license_number' => 'DL-10005', 'address' => 'Street 5, Peshawar'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer + ['status' => 'active']);
        }

        $rentals = [
            // Active rental (vehicle 3 is rented)
            [
                'vehicle_id' => 3, 'customer_id' => 1,
                'start_date' => today()->subDays(2), 'end_date' => today()->addDays(5),
                'daily_rate' => 75.00, 'total' => 525.00, 'status' => 'active',
            ],
            // Reserved upcoming
            [
                'vehicle_id' => 1, 'customer_id' => 2,
                'start_date' => today()->addDays(3), 'end_date' => today()->addDays(10),
                'daily_rate' => 45.00, 'total' => 360.00, 'status' => 'reserved',
            ],
            // Completed with payment
            [
                'vehicle_id' => 4, 'customer_id' => 3,
                'start_date' => today()->subDays(14), 'end_date' => today()->subDays(7),
                'daily_rate' => 120.00, 'total' => 960.00, 'status' => 'completed',
            ],
            // Completed earlier
            [
                'vehicle_id' => 6, 'customer_id' => 4,
                'start_date' => today()->subDays(30), 'end_date' => today()->subDays(25),
                'daily_rate' => 40.00, 'total' => 240.00, 'status' => 'completed',
            ],
            // Cancelled reservation
            [
                'vehicle_id' => 2, 'customer_id' => 5,
                'start_date' => today()->addDays(1), 'end_date' => today()->addDays(4),
                'daily_rate' => 42.00, 'total' => 168.00, 'status' => 'cancelled',
            ],
        ];

        foreach ($rentals as $rental) {
            Rental::create($rental + ['user_id' => 2]);
        }

        $payments = [
            ['rental_id' => 3, 'amount' => 960.00, 'method' => 'card', 'paid_at' => today()->subDays(7)->setTime(14, 30)],
            ['rental_id' => 4, 'amount' => 240.00, 'method' => 'cash', 'paid_at' => today()->subDays(25)->setTime(10, 0)],
            ['rental_id' => 1, 'amount' => 150.00, 'method' => 'transfer', 'paid_at' => today()->setTime(9, 15)],
        ];

        foreach ($payments as $payment) {
            Payment::create($payment);
        }
    }
}
