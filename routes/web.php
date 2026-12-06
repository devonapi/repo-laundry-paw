<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== Fitur Pelanggan (Devon) =====
Route::resource('customers', CustomerController::class)->except(['show']);

// ===== Fitur Pengguna/Staf (Devon) =====
Route::resource('staff', StaffController::class)
    ->except(['show'])
    ->parameters(['staff' => 'user']);