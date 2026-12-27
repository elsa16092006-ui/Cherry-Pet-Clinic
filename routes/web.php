<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KontrolUlangController; 
use App\Http\Controllers\CekJadwalController;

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


 // ===== KONTROL ULANG - ADMIN =====
    Route::get('/kontrol-ulang', [KontrolUlangController::class, 'index'])->name('kontrol.index');
    Route::get('/kontrol-ulang/create', [KontrolUlangController::class, 'create'])->name('kontrol.create');
    Route::post('/kontrol-ulang', [KontrolUlangController::class, 'store'])->name('kontrol.store');
    Route::get('/kontrol-ulang/{kontrolUlang}/edit', [KontrolUlangController::class, 'edit'])->name('kontrol.edit');
    Route::put('/kontrol-ulang/{kontrolUlang}', [KontrolUlangController::class, 'update'])->name('kontrol.update');
    Route::delete('/kontrol-ulang/{kontrolUlang}', [KontrolUlangController::class, 'destroy'])->name('kontrol.destroy');
});

// ===== KONTROL ULANG - PET OWNER (publik, tidak perlu login) =====
Route::get('/kontrol-ulang/cek', [CekJadwalController::class, 'cek'])
    ->middleware('throttle:10,1')->name('kontrol.cek');
Route::get('/kontrol-ulang/hasil', [CekJadwalController::class, 'hasil'])->name('kontrol.hasil');