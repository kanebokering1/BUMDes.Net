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
    Route::post('langganan/{langganan}/activate', [\App\Http\Controllers\LanggananController::class, 'activate'])->name('langganan.activate');
    Route::post('langganan/{langganan}/suspend', [\App\Http\Controllers\LanggananController::class, 'suspend'])->name('langganan.suspend');
    Route::post('langganan/{langganan}/resume', [\App\Http\Controllers\LanggananController::class, 'resume'])->name('langganan.resume');
    Route::resource('tagihan', \App\Http\Controllers\TagihanController::class);
    Route::resource('pembayaran', \App\Http\Controllers\PembayaranController::class);
    Route::post('pembayaran/{pembayaran}/verify', [\App\Http\Controllers\PembayaranController::class, 'verify'])->name('pembayaran.verify');
    Route::resource('users', \App\Http\Controllers\UserController::class);
    
    // Laporan Routes
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [\App\Http\Controllers\LaporanController::class, 'index'])->name('index');
        Route::get('/keuangan/create', [\App\Http\Controllers\LaporanController::class, 'createKeuangan'])->name('keuangan.create');
        Route::post('/keuangan/generate', [\App\Http\Controllers\LaporanController::class, 'generateKeuangan'])->name('keuangan.generate');
        Route::get('/pelanggan/create', [\App\Http\Controllers\LaporanController::class, 'createPelanggan'])->name('pelanggan.create');
        Route::post('/pelanggan/generate', [\App\Http\Controllers\LaporanController::class, 'generatePelanggan'])->name('pelanggan.generate');
        Route::get('/{laporan}', [\App\Http\Controllers\LaporanController::class, 'show'])->name('show');
        Route::delete('/{laporan}', [\App\Http\Controllers\LaporanController::class, 'destroy'])->name('destroy');
    });
});
