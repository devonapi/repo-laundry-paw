<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== Fitur Pelanggan (Devon) =====
Route::resource('customers', CustomerController::class)->except(['show']);