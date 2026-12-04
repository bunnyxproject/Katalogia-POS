<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KasirController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/barang');

Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('barang/{barang}/quick-stock', [BarangController::class, 'quickStock'])->name('barang.quick-stock');
    Route::resource('barang', BarangController::class)->except('show');

    Route::prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/', [KasirController::class, 'index'])->name('index');
        Route::get('/search', [KasirController::class, 'search'])->name('search');
        Route::get('/barcode/{kode}', [KasirController::class, 'barcode'])->name('barcode');
        Route::post('/proses', [KasirController::class, 'proses'])->name('proses');
        Route::get('/riwayat', [KasirController::class, 'riwayat'])->name('riwayat');
        Route::get('/struk/{transaksi}', [KasirController::class, 'struk'])->name('struk');
        Route::delete('/transaksi/{transaksi}', [KasirController::class, 'destroy'])->name('destroy');

        Route::post('/buka-shift', [KasirController::class, 'bukaShift'])->name('buka-shift');
        Route::post('/tutup-shift/{shift}', [KasirController::class, 'tutupShift'])->name('tutup-shift');

        Route::post('/hold-cart', [KasirController::class, 'holdCart'])->name('hold-cart');
        Route::post('/resume-cart/{holdCart}', [KasirController::class, 'resumeCart'])->name('resume-cart');
        Route::delete('/hold-cart/{holdCart}', [KasirController::class, 'hapusHoldCart'])->name('hapus-hold-cart');
    });
});
