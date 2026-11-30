
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;

Route::get('/', function () {
    return redirect()->route('pesanan.index');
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

Route::patch('/pesanan/{pesanan}/status', [
    PesananController::class,
    'updateStatus'
])->name('pesanan.status');

Route::delete('/pesanan/{pesanan}', [
    PesananController::class,
    'destroy'
])->name('pesanan.destroy');
