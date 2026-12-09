<?php

use App\Http\Controllers\PemilikController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('pemilik', PemilikController::class);