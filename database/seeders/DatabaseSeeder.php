<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo (password semua: password)
        User::create([
            'name' => 'Pemilik Reap Laundry',
            'email' => 'owner@reaplaundry.test',
            'phone' => '081200000001',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        $staff = User::create([
            'name' => 'Staf Reap Laundry',
            'email' => 'staff@reaplaundry.test',
            'phone' => '081200000002',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        $customer = User::create([
            'name' => 'Pelanggan Demo',
            'email' => 'customer@reaplaundry.test',
            'phone' => '081200000003',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // Hasil dari wawancara ye gw ambil 
        $reguler = Service::create(['name' => 'Reguler', 'duration_hours' => 48, 'price_per_kg' => 6000]);
        $express = Service::create(['name' => 'Express', 'duration_hours' => 24, 'price_per_kg' => 9000]);
        $super   = Service::create(['name' => 'Super Express', 'duration_hours' => 6, 'price_per_kg' => 14000]);

        // Contoh pesanan buat dashboard
        Order::create([
            'invoice_number' => 'INV-0001',
            'customer_id' => $customer->id,
            'staff_id' => $staff->id,
            'service_id' => $reguler->id,
            'weight_kg' => 3.5,
            'total_price' => 3.5 * 6000,
            'laundry_status' => 'washing',
            'payment_status' => 'unpaid',
            'order_date' => now()->toDateString(),
        ]);

        Order::create([
            'invoice_number' => 'INV-0002',
            'customer_id' => $customer->id,
            'staff_id' => $staff->id,
            'service_id' => $express->id,
            'weight_kg' => 2.0,
            'total_price' => 2.0 * 9000,
            'laundry_status' => 'done',
            'payment_status' => 'paid',
            'order_date' => now()->toDateString(),
        ]);

        Order::create([
            'invoice_number' => 'INV-0003',
            'customer_id' => $customer->id,
            'staff_id' => $staff->id,
            'service_id' => $super->id,
            'weight_kg' => 1.5,
            'total_price' => 1.5 * 14000,
            'laundry_status' => 'picked_up',
            'payment_status' => 'paid',
            'order_date' => now()->subDay()->toDateString(),
        ]);
    }
}