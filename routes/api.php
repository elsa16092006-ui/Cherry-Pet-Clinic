<?php

use App\Http\Controllers\PemilikController;
use Illuminate\Support\Facades\Route;

Route::get('/pemilik', [PemilikController::class, 'apiIndex']);
Route::get('/pemilik/{id}', [PemilikController::class, 'apiShow']);