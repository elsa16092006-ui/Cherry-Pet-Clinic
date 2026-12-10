<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('pemilik', PemilikController::class);
Route::resource('hewan', HewanController::class);

Route::get('pendaftaran/{pendaftaran}/periksa', [PendaftaranController::class, 'periksa'])->name('pendaftaran.periksa');
Route::post('pendaftaran/{pendaftaran}/terima', [PendaftaranController::class, 'terima'])->name('pendaftaran.terima');
Route::post('pendaftaran/{pendaftaran}/tolak', [PendaftaranController::class, 'tolak'])->name('pendaftaran.tolak');
Route::resource('pendaftaran', PendaftaranController::class);

Route::patch('antrian/{antrian}/status', [AntrianController::class, 'updateStatus'])->name('antrian.updateStatus');
Route::resource('antrian', AntrianController::class)->only(['index', 'destroy']);