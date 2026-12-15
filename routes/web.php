<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;

Route::get('/', [BerandaController::class, 'index'])->name('home');

// Route login (nanti diisi di Milestone 3)
Route::view('/login', 'auth.login')->name('login');