<?php

use App\Http\Controllers\Api\AntrianApiController;
use App\Http\Controllers\Api\HewanApiController;
use App\Http\Controllers\Api\PemilikApiController;
use App\Http\Controllers\Api\PendaftaranApiController;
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
