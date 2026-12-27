<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

// ===== Route Beranda =====
Route::get('/', [BerandaController::class, 'index'])->name('home');

// ===== Halaman auth =====
Route::get('/login', [AuthController::class, 'tampilkanLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::get('/daftar', [AuthController::class, 'tampilkanDaftar'])->name('daftar');
Route::post('/daftar', [AuthController::class, 'prosesDaftar'])->name('daftar.proses');
Route::get('/lupa-sandi', [AuthController::class, 'tampilkanLupaSandi'])->name('lupa.sandi');
Route::post('/lupa-sandi', [AuthController::class, 'prosesLupaSandi'])->name('lupa.sandi.proses');
Route::get('/verifikasi-otp', [AuthController::class, 'tampilkanVerifikasi'])->name('verifikasi.otp');
Route::post('/verifikasi-otp', [AuthController::class, 'prosesVerifikasiOtp'])->name('verifikasi.otp.proses');
Route::post('/verifikasi-otp/kirim-ulang', [AuthController::class, 'kirimUlangOtp'])->name('verifikasi.otp.kirim-ulang');
Route::get('/reset-sandi', [AuthController::class, 'tampilkanReset'])->name('reset.sandi');
Route::post('/reset-sandi', [AuthController::class, 'prosesResetSandi'])->name('reset.sandi.proses');
Route::get('/sukses', [AuthController::class, 'tampilkanSukses'])->name('sukses');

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
// ===== Modul 2: Pemilik, Hewan, Pendaftaran, Antrian =====
Route::get('beranda-klinik', [PendaftaranController::class, 'index'])->name('modul2.beranda');

Route::resource('pemilik', PemilikController::class);
Route::resource('hewan', HewanController::class);

Route::get('pendaftaran/{pendaftaran}/periksa', [PendaftaranController::class, 'periksa'])->name('pendaftaran.periksa');
Route::post('pendaftaran/{pendaftaran}/terima', [PendaftaranController::class, 'terima'])->name('pendaftaran.terima');
Route::post('pendaftaran/{pendaftaran}/tolak', [PendaftaranController::class, 'tolak'])->name('pendaftaran.tolak');
Route::resource('pendaftaran', PendaftaranController::class);

Route::get('/reservasi', [PendaftaranController::class, 'formReservasi'])->name('reservasi.create');
Route::post('/reservasi', [PendaftaranController::class, 'simpanReservasi'])->name('reservasi.store');
Route::get('/reservasi/cek-data', [PendaftaranController::class, 'cekDataPasien'])->name('reservasi.cekData');


Route::patch('antrian/{antrian}/status', [AntrianController::class, 'updateStatus'])->name('antrian.updateStatus');
Route::resource('antrian', AntrianController::class)->only(['index', 'destroy']);
Route::patch('/antrian/{antrian}/lanjutkan', [AntrianController::class, 'lanjutkan'])
    ->name('antrian.lanjutkan');


