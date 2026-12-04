<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 30)->unique();
            $table->foreignId('customer_id')->constrained('users');
            $table->foreignId('staff_id')->constrained('users');
            $table->foreignId('service_id')->constrained('services');
            $table->decimal('weight_kg', 5, 2);
            $table->decimal('total_price', 12, 2);
            $table->enum('laundry_status', ['received', 'washing', 'drying', 'ironing', 'packing', 'done', 'picked_up'])->default('received');
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
            $table->date('order_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};