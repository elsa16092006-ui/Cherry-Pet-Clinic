<?php

use App\Http\Controllers\Api\AntrianApiController;
use App\Http\Controllers\Api\HewanApiController;
use App\Http\Controllers\Api\PemilikApiController;
use App\Http\Controllers\Api\PendaftaranApiController;
use App\Http\Controllers\Api\StaffApiController;
use App\Http\Controllers\Api\DokterApiController;
use App\Http\Controllers\Api\JadwalPraktikApiController;
use App\Http\Controllers\Api\LayananApiController;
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

// REST API Modul Staff (GET only)
Route::get('/staff', [StaffApiController::class, 'index'])->name('api.staff.index');
Route::get('/staff/{id}', [StaffApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.staff.show');

// REST API Modul Dokter (GET only)
Route::get('/dokter', [DokterApiController::class, 'index'])->name('api.dokter.index');
Route::get('/dokter/{id}', [DokterApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.dokter.show');

// REST API Modul Jadwal Praktik (GET only)
Route::get('/jadwal-praktik', [JadwalPraktikApiController::class, 'index'])->name('api.jadwal.index');
Route::get('/jadwal-praktik/{id}', [JadwalPraktikApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.jadwal.show');

// REST API Modul Layanan (GET only)
Route::get('/layanan', [LayananApiController::class, 'index'])->name('api.layanan.index');
Route::get('/layanan/{id}', [LayananApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.layanan.show');