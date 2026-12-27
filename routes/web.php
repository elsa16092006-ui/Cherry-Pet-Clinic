<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\MutasiStokController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengirimanStrukController;
use App\Http\Controllers\TagihanController;
use Illuminate\Support\Facades\Route;

Route::prefix('stok-kasir')->name('stok-kasir.')->group(function () {
    Route::resource('barang', BarangController::class)->except(['create', 'show', 'edit']);

    Route::get('mutasi', [MutasiStokController::class, 'index'])->name('mutasi.index');
    Route::post('mutasi', [MutasiStokController::class, 'store'])->name('mutasi.store');

    Route::resource('tagihan', TagihanController::class)->only(['index', 'show', 'store']);
    Route::post('tagihan/{tagihan}/tindakan', [TagihanController::class, 'storeTindakan'])->name('tagihan.tindakan.store');
    Route::post('tagihan/{tagihan}/obat', [TagihanController::class, 'storeObat'])->name('tagihan.obat.store');
    Route::patch('tagihan/{tagihan}/cancel', [TagihanController::class, 'cancel'])->name('tagihan.cancel');

    Route::post('tagihan/{tagihan}/pembayaran', [PembayaranController::class, 'store'])->name('tagihan.pembayaran.store');
    Route::post('tagihan/{tagihan}/struk', [PengirimanStrukController::class, 'store'])->name('tagihan.struk.store');
});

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
Route::get('/reset-sandi',      [AuthController::class, 'tampilkanResetSandi'])->name('reset.sandi');
Route::post('/reset-sandi',     [AuthController::class, 'prosesResetSandi'])->name('reset.sandi.proses');
Route::get('/sukses',           [AuthController::class, 'tampilkanSukses'])->name('sukses');

// ===== Halaman admin (proteksi middleware auth) =====
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::name('stok-kasir.')->group(function () {
    // Stok Obat & Alkes -> /stok-obat-alkes
    Route::resource('stok-obat-alkes', BarangController::class)
        ->except(['create', 'show', 'edit'])
        ->names('barang')
        ->parameters(['stok-obat-alkes' => 'barang']);

    // Mutasi Stok -> /stok-obat-alkes/mutasi
    Route::get('stok-obat-alkes/mutasi', [MutasiStokController::class, 'index'])->name('mutasi.index');
    Route::post('stok-obat-alkes/mutasi', [MutasiStokController::class, 'store'])->name('mutasi.store');

    // Pembayaran (Tagihan) -> /pembayaran
    Route::resource('pembayaran', TagihanController::class)
        ->only(['index', 'show', 'store'])
        ->names('tagihan')
        ->parameters(['pembayaran' => 'tagihan']);

    Route::post('pembayaran/{tagihan}/tindakan', [TagihanController::class, 'storeTindakan'])->name('tagihan.tindakan.store');
    Route::post('pembayaran/{tagihan}/obat', [TagihanController::class, 'storeObat'])->name('tagihan.obat.store');
    Route::patch('pembayaran/{tagihan}/cancel', [TagihanController::class, 'cancel'])->name('tagihan.cancel');

    Route::post('pembayaran/{tagihan}/pembayaran', [PembayaranController::class, 'store'])->name('tagihan.pembayaran.store');
    Route::post('pembayaran/{tagihan}/struk', [PengirimanStrukController::class, 'store'])->name('tagihan.struk.store');
});