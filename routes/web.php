<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\KontrolUlangController; 
use App\Http\Controllers\CekJadwalController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MutasiStokController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengirimanStrukController;
use App\Http\Controllers\PetOwnerPembayaranController;
use App\Http\Controllers\TagihanController;
use Illuminate\Support\Facades\Route;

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
    Route::get('/tiket-antrean/{kode}', [PendaftaranController::class, 'tiketAntrean'])
    ->name('reservasi.tiket');

 // ===== KONTROL ULANG - ADMIN =====
    Route::get('/kontrol-ulang', [KontrolUlangController::class, 'index'])->name('kontrol.index');
    Route::get('/kontrol-ulang/create', [KontrolUlangController::class, 'create'])->name('kontrol.create');
    Route::post('/kontrol-ulang', [KontrolUlangController::class, 'store'])->name('kontrol.store');
    Route::get('/kontrol-ulang/{kontrolUlang}/edit', [KontrolUlangController::class, 'edit'])->name('kontrol.edit');
    Route::put('/kontrol-ulang/{kontrolUlang}', [KontrolUlangController::class, 'update'])->name('kontrol.update');
    Route::delete('/kontrol-ulang/{kontrolUlang}', [KontrolUlangController::class, 'destroy'])->name('kontrol.destroy');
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


// ===== KONTROL ULANG - PET OWNER (publik, tidak perlu login) =====
Route::get('/kontrol-ulang/cek', [CekJadwalController::class, 'cek'])
    ->middleware('throttle:10,1')->name('kontrol.cek');
Route::get('/kontrol-ulang/hasil', [CekJadwalController::class, 'hasil'])->name('kontrol.hasil');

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

// ===== Pembayaran (POV Pet Owner - Publik) =====
Route::prefix('pembayaran-owner')->name('owner.pembayaran.')->group(function () {
    Route::get('/{tagihan}', [PetOwnerPembayaranController::class, 'show'])->name('show');
    Route::post('/{tagihan}/bayar', [PetOwnerPembayaranController::class, 'bayar'])->name('bayar');
    Route::get('/{tagihan}/instruksi', [PetOwnerPembayaranController::class, 'instruksi'])->name('instruksi');
    Route::get('/{tagihan}/berhasil', [PetOwnerPembayaranController::class, 'berhasil'])->name('berhasil');
    Route::get('/{tagihan}/e-receipt', [PetOwnerPembayaranController::class, 'eReceipt'])->name('e-receipt');
});
