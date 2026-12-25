<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/pemilik', [PemilikController::class, 'apiIndex']);
Route::get('/pemilik/{id}', [PemilikController::class, 'apiShow']);

Route::get('/hewan', [HewanController::class, 'apiIndex']);
Route::get('/hewan/{id}', [HewanController::class, 'apiShow']);

Route::get('/pendaftaran', [PendaftaranController::class, 'apiIndex']);
Route::get('/pendaftaran/{id}', [PendaftaranController::class, 'apiShow']);

Route::get('/antrian', [AntrianController::class, 'apiIndex']);
Route::get('/antrian/{id}', [AntrianController::class, 'apiShow']);