<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LaundryInitialSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'staff@reaplaundry.test'],
            [
                'name' => 'Staff Reap Laundry',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => 'staff',
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@reaplaundry.test'],
            [
                'name' => 'Budi Customer',
                'phone' => '081298765432',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ]
        );

        $services = [
            ['name' => 'Reguler', 'duration_hours' => 48, 'price_per_kg' => 7000],
            ['name' => 'Express', 'duration_hours' => 24, 'price_per_kg' => 12000],
            ['name' => 'Super Express', 'duration_hours' => 6, 'price_per_kg' => 18000],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['name' => $service['name']],
                [
                    'duration_hours' => $service['duration_hours'],
                    'price_per_kg' => $service['price_per_kg'],
                ]
            );
        }
    }
}