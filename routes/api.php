<?php

use App\Http\Controllers\Api\AntrianApiController;
use App\Http\Controllers\Api\HewanApiController;
use App\Http\Controllers\Api\PemilikApiController;
use App\Http\Controllers\Api\PendaftaranApiController;
use App\Http\Controllers\Api\PemeriksaanApiController;
use App\Http\Controllers\Api\KontrolUlangApiController;
use App\Http\Controllers\Api\PermintaanJadwalApiController;
use Illuminate\Support\Facades\Route;

// REST API Modul Pemilik (GET only)
Route::get('/pemilik', [PemilikApiController::class, 'index'])->name('api.pemilik.index');
Route::get('/pemilik/{id}', [PemilikApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.pemilik.show');

// REST API Modul Hewan (GET only)
Route::get('/hewan', [HewanApiController::class, 'index'])->name('api.hewan.index');
Route::get('/hewan/{id}', [HewanApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.hewan.show');

// REST API Modul Pendaftaran (GET only)
Route::get('/pendaftaran', [PendaftaranApiController::class, 'index'])->name('api.pendaftaran.index');
Route::get('/pendaftaran/{id}', [PendaftaranApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.pendaftaran.show');

// REST API Modul Antrian (GET only)
Route::get('/antrian', [AntrianApiController::class, 'index'])->name('api.antrian.index');
Route::get('/antrian/{id}', [AntrianApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.antrian.show');

// REST API Modul Pemeriksaan (GET only)
Route::get('/pemeriksaan', [PemeriksaanApiController::class, 'index'])->name('api.pemeriksaan.index');
Route::get('/pemeriksaan/{id}', [PemeriksaanApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.pemeriksaan.show');

// REST API Modul Kontrol Ulang (GET only)
Route::get('/kontrol-ulang', [KontrolUlangApiController::class, 'index'])->name('api.kontrol-ulang.index');
Route::get('/kontrol-ulang/{id}', [KontrolUlangApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.kontrol-ulang.show');

// REST API Modul Permintaan Jadwal Ulang (GET only)
Route::get('/permintaan-jadwal', [PermintaanJadwalApiController::class, 'index'])->name('api.permintaan-jadwal.index');
Route::get('/permintaan-jadwal/{id}', [PermintaanJadwalApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.permintaan-jadwal.show');
use App\Http\Controllers\Api\StokKasirApiController;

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
