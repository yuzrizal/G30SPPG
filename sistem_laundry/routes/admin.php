<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('pelanggan', PelangganController::class)
        ->parameters(['pelanggan' => 'pelanggan']);

    Route::resource('layanan', LayananController::class)
        ->parameters(['layanan' => 'layanan'])->except('show');

    Route::resource('transaksi', TransaksiController::class)
        ->parameters(['transaksi' => 'transaksi']);
    Route::patch('transaksi/{transaksi}/status', [TransaksiController::class, 'status'])->name('transaksi.status');
    Route::patch('transaksi/{transaksi}/bayar', [TransaksiController::class, 'bayar'])->name('transaksi.bayar');
});