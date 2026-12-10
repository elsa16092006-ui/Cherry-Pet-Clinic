<?php

use App\Http\Controllers\HewanController;
use App\Http\Controllers\PemilikController;
use Illuminate\Support\Facades\Route;

Route::get('/pemilik', [PemilikController::class, 'apiIndex']);
Route::get('/pemilik/{id}', [PemilikController::class, 'apiShow']);
Route::get('/hewan', [HewanController::class, 'apiIndex']);
Route::get('/hewan/{id}', [HewanController::class, 'apiShow']);