<?php

use App\Http\Controllers\Customer\LayananController as CustomerLayananController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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
        Route::get('layanan', CustomerLayananController::class)->name('layanan');
        Route::get('riwayat', [OrderController::class, 'riwayat'])->name('riwayat');
        Route::resource('orders', OrderController::class)
            ->parameters(['orders' => 'transaksi']);
        Route::patch('orders/{transaksi}/bayar', [OrderController::class, 'bayar'])->name('orders.bayar');
        Route::get('orders/{transaksi}/nota', [OrderController::class, 'nota'])->name('orders.nota');
    });

    // Kelola akun, profil & kata sandi
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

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