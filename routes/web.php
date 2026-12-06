<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('welcome');
});

// --- Route Dashboard & Laporan Mingguan (Abi) ---
// Catatan: Middleware auth/role bisa ditambahkan setelah branch fitur/auth-search di-merge ke main
Route::get('/dashboard', [LaporanController::class, 'dashboard'])->name('dashboard');
Route::get('/laporan/mingguan', [LaporanController::class, 'mingguan'])->name('laporan.mingguan');
Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export.csv');
Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');