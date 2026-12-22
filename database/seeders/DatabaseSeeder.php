<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo dan 3 layanan dibuat di LaundryInitialSeeder
        $this->call(LaundryInitialSeeder::class);

        $staff = User::where('email', 'staff@gmail.com')->firstOrFail();
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();

        $reguler = Service::where('duration_hours', 48)->firstOrFail();
        $express = Service::where('duration_hours', 24)->firstOrFail();
        $super = Service::where('duration_hours', 6)->firstOrFail();

        $contoh = [
            ['INV-0001', $reguler, 3.5, 'washing', 'unpaid', now()->toDateString()],
            ['INV-0002', $express, 2.0, 'done', 'paid', now()->toDateString()],
            ['INV-0003', $super, 1.5, 'picked_up', 'paid', now()->subDay()->toDateString()],
        ];

        foreach ($contoh as [$invoice, $service, $berat, $statusCucian, $statusBayar, $tanggal]) {
            Order::updateOrCreate(
                ['invoice_number' => $invoice],
                [
                    'customer_id' => $customer->id,
                    'staff_id' => $staff->id,
                    'service_id' => $service->id,
                    'weight_kg' => $berat,
                    'total_price' => $berat * $service->price_per_kg,
                    'laundry_status' => $statusCucian,
                    'payment_status' => $statusBayar,
                    'order_date' => $tanggal,
                ]
            );
        }
    }
}