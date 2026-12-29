<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ===== Dashboard & Laporan Mingguan (Owner saja) =====
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [LaporanController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan/mingguan', [LaporanController::class, 'mingguan'])->name('laporan.mingguan');
    Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export.csv');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
});

// ===== Kelola Staf (sementara dibatasi ke admin/internal; jangan di owner) =====
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('staff', StaffController::class)
        ->except(['show'])
        ->parameters(['staff' => 'user']);
});

// ===== Dashboard Staff =====
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff/dashboard', [LaporanController::class, 'staffDashboard'])->name('staff.dashboard');
});

// ===== Dashboard Customer & Struk Lunas =====
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', [LaporanController::class, 'customerDashboard'])->name('customer.dashboard');
    Route::get('/customer/orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');
});

// ===== Pelanggan (Devon) dan Pesanan (Ibra) =====
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::resource('customers', CustomerController::class)->except(['show']);

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
});

// ===== Login, Logout & Lupa Password =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');