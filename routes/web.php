<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== Fitur Dashboard & Laporan Mingguan (Abie) =====
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [LaporanController::class, 'dashboard'])->name('dashboard');
});

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/laporan/mingguan', [LaporanController::class, 'mingguan'])->name('laporan.mingguan');
    Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export.csv');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
});

Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff/dashboard', [LaporanController::class, 'staffDashboard'])->name('staff.dashboard');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', [LaporanController::class, 'customerDashboard'])->name('customer.dashboard');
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