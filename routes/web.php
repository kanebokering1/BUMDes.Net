<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Resource Routes
    Route::resource('pelanggan', \App\Http\Controllers\PelangganController::class);
    Route::post('pelanggan/{pelanggan}/verify', [\App\Http\Controllers\PelangganController::class, 'verify'])->name('pelanggan.verify');
    Route::resource('paket', \App\Http\Controllers\PaketController::class);
    Route::resource('langganan', \App\Http\Controllers\LanggananController::class);
    Route::resource('tagihan', \App\Http\Controllers\TagihanController::class);
    Route::resource('pembayaran', \App\Http\Controllers\PembayaranController::class);
    Route::resource('users', \App\Http\Controllers\UserController::class);
    
    // Laporan Routes
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [\App\Http\Controllers\LaporanController::class, 'index'])->name('index');
    });
});
