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
        $users = [
            [
                'email'    => 'owner@gmail.com',
                'name'     => 'Owner Reap Laundry',
                'phone'    => '081200000001',
                'password' => Hash::make('owner123'),
                'role'     => 'owner',
            ],
            [
                'email'    => 'staff@gmail.com',
                'name'     => 'Staf Reap Laundry',
                'phone'    => '081200000002',
                'password' => Hash::make('staff123'),
                'role'     => 'staff',
            ],
            [
                'email'    => 'customer@gmail.com',
                'name'     => 'Budi Customer',
                'phone'    => '081200000003',
                'password' => Hash::make('customer123'),
                'role'     => 'customer',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name'     => $user['name'],
                    'phone'    => $user['phone'],
                    'password' => $user['password'],
                    'role'     => $user['role'],
                ]
            );
        }

        $services = [
            ['name' => 'Reguler', 'duration_hours' => 48, 'price_per_kg' => 7000],
            ['name' => 'Express', 'duration_hours' => 24, 'price_per_kg' => 12000],
            ['name' => 'Super Express', 'duration_hours' => 6, 'price_per_kg' => 18000],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                [
                    'duration_hours' => $service['duration_hours'],
                    'price_per_kg' => $service['price_per_kg'],
                ]
            );
        }
    }
}