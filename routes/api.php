<?php

use App\Http\Controllers\Api\StokKasirApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('stok-obat-alkes')->group(function () {
    Route::get('barang', [StokKasirApiController::class, 'barangIndex']);
    Route::get('barang/{barang}', [StokKasirApiController::class, 'barangShow']);

    Route::get('mutasi', [StokKasirApiController::class, 'mutasiIndex']);
    Route::get('mutasi/{mutasi}', [StokKasirApiController::class, 'mutasiShow']);
});

Route::prefix('pembayaran')->group(function () {
    Route::get('/', [StokKasirApiController::class, 'tagihanIndex']);
    Route::get('/{tagihan}', [StokKasirApiController::class, 'tagihanShow']);
});