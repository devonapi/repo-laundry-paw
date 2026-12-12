<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== Fitur Pelanggan (Devon) =====
Route::middleware(['auth', 'role:owner,staff'])->group(function () {
    Route::resource('customers', CustomerController::class)->except(['show']);
});

// ===== Fitur Pesanan & Status Cucian/Bayar (Ibra) =====
Route::middleware(['auth', 'role:owner,staff'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
});

// ===== Fitur Pengguna/Staf (Devon) =====
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::resource('staff', StaffController::class)
        ->except(['show'])
        ->parameters(['staff' => 'user']);
});

// ===== Fitur Login (Wildan) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');