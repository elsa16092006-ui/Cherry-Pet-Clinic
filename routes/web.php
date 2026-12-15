<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\MutasiStokController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengirimanStrukController;
use App\Http\Controllers\TagihanController;
use Illuminate\Support\Facades\Route;

Route::prefix('stok-kasir')->name('stok-kasir.')->group(function () {
    Route::resource('barang', BarangController::class)->except(['create', 'show', 'edit']);

    Route::get('mutasi', [MutasiStokController::class, 'index'])->name('mutasi.index');
    Route::post('mutasi', [MutasiStokController::class, 'store'])->name('mutasi.store');

    Route::resource('tagihan', TagihanController::class)->only(['index', 'show', 'store']);
    Route::post('tagihan/{tagihan}/tindakan', [TagihanController::class, 'storeTindakan'])->name('tagihan.tindakan.store');
    Route::post('tagihan/{tagihan}/obat', [TagihanController::class, 'storeObat'])->name('tagihan.obat.store');
    Route::patch('tagihan/{tagihan}/cancel', [TagihanController::class, 'cancel'])->name('tagihan.cancel');

    Route::post('tagihan/{tagihan}/pembayaran', [PembayaranController::class, 'store'])->name('tagihan.pembayaran.store');
    Route::post('tagihan/{tagihan}/struk', [PengirimanStrukController::class, 'store'])->name('tagihan.struk.store');
});