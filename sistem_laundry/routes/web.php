<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\Customer\OrderController;

// Halaman awal: arahkan sesuai status login
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('customer.dashboard');
});

// Semua route di bawah ini wajib login
Route::middleware('auth')->group(function () {

    // Dashboard pelanggan
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])
        ->name('customer.dashboard');

    // Pesanan pelanggan (CRUD): customer.orders.*
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::resource('orders', OrderController::class)
            ->parameters(['orders' => 'transaksi']);
        Route::patch('orders/{transaksi}/bayar', [OrderController::class, 'bayar'])->name('orders.bayar');
        Route::get('orders/{transaksi}/nota', [OrderController::class, 'nota'])->name('orders.nota');
    });

    // CRUD Pelanggan
    Route::resource('pelanggan', PelangganController::class);

    // CRUD Pesanan
    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');

    Route::get('/pesanan/create', [PesananController::class, 'create'])
        ->name('pesanan.create');

    Route::post('/pesanan', [PesananController::class, 'store'])
        ->name('pesanan.store');

    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])
        ->name('pesanan.show');

    Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])
        ->name('pesanan.status');

    Route::delete('/pesanan/{pesanan}', [PesananController::class, 'destroy'])
        ->name('pesanan.destroy');
});

// Route auth bawaan Breeze (login, register, dll.)
require __DIR__ . '/auth.php';

// Route khusus admin
require __DIR__ . '/admin.php';