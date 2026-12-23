<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;

// ===== Route Beranda =====
Route::get('/', [BerandaController::class, 'index'])->name('home');

// ===== Halaman auth (GET) =====
Route::get('/login',            [AuthController::class, 'tampilkanLogin'])->name('login');
Route::post('/login',           [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::get('/daftar',           [AuthController::class, 'tampilkanDaftar'])->name('daftar');
Route::post('/daftar',          [AuthController::class, 'prosesDaftar'])->name('daftar.proses'); 
Route::get('/lupa-sandi',       [AuthController::class, 'tampilkanLupaSandi'])->name('lupa.sandi');
Route::post('/lupa-sandi',      [AuthController::class, 'prosesLupaSandi'])->name('lupa.sandi.proses');
Route::get('/verifikasi-otp',   [AuthController::class, 'tampilkanVerifikasi'])->name('verifikasi.otp');
Route::post('/verifikasi-otp',  [AuthController::class, 'prosesVerifikasiOtp'])->name('verifikasi.otp.proses');
Route::post('/verifikasi-otp/kirim-ulang', [AuthController::class, 'kirimUlangOtp'])->name('verifikasi.otp.kirim-ulang');
Route::get('/reset-sandi',      [AuthController::class, 'tampilkanReset'])->name('reset.sandi');
Route::post('/reset-sandi',     [AuthController::class, 'prosesResetSandi'])->name('reset.sandi.proses');
Route::get('/sukses',           [AuthController::class, 'tampilkanSukses'])->name('sukses');

// ===== Halaman admin (proteksi middleware auth) =====
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ===== CRUD LAYANAN =====
 Route::prefix('admin/layanan')->name('admin.layanan.')->group(function () {
    Route::get('/', [LayananController::class, 'index'])->name('index');
    Route::post('/', [LayananController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [LayananController::class, 'edit'])->name('edit');
    Route::put('/{id}', [LayananController::class, 'update'])->name('update');
    Route::delete('/{id}', [LayananController::class, 'destroy'])->name('destroy');
});