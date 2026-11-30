<?php

use App\Http\Controllers\Admin\AntreanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\StokController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('antrean', AntreanController::class)->name('antrean');

    Route::resource('pelanggan', PelangganController::class)
        ->parameters(['pelanggan' => 'pelanggan']);

    Route::resource('layanan', LayananController::class)
        ->parameters(['layanan' => 'layanan'])->except('show');

    Route::resource('transaksi', TransaksiController::class)
        ->parameters(['transaksi' => 'transaksi']);
    Route::patch('transaksi/{transaksi}/status', [TransaksiController::class, 'status'])->name('transaksi.status');

    Route::resource('stok', StokController::class)
        ->parameters(['stok' => 'stok'])->except('show');
    Route::patch('stok/{stok}/sesuaikan', [StokController::class, 'sesuaikan'])->name('stok.sesuaikan');

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    Route::get('laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
});