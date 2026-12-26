@extends('layouts.publik')

@section('judul', 'Hasil Cek Jadwal Kontrol')

@section('isi')
<div class="cek-wrapper">

    <!-- Banner Verifikasi -->
    <div class="cek-banner">
        <div class="cek-banner-icon">
            <i data-lucide="check"></i>
        </div>
        <div class="cek-banner-text">
            <strong>Verifikasi berhasil, Ibu Rina.</strong>
            <span>Kode reservasi RES-20261030-004 · Pasien: Molly (Kucing Persia)</span>
        </div>
    </div>

    <!-- Card Maroon Header -->
    <div class="cek-header-card">
        <div class="cek-header-left">
            <span class="cek-label">JADWAL KONTROL MOLLY</span>
            <h1>Senin, 9 November 2026<br>pukul 10.30 WIB</h1>
            <p>Bersama drh. Endah · Cherry Pet Clinic Karang Kobar</p>
        </div>
        <div class="cek-status-card">
            <span class="cek-status-label">STATUS</span>
            <h2>Terjadwal</h2>
            <p>Jadwal ditetapkan klinik</p>
        </div>
    </div>

    <!-- 2 Kolom: Detail + Info -->
    <div class="cek-body">
        
        <!-- Kolom Kiri: Detail Jadwal -->
        <div class="cek-detail">
            <h3>DETAIL JADWAL</h3>
            <table class="cek-table">
                <tr>
                    <td>Pasien</td>
                    <td><strong>Molly (Kucing Persia)</strong></td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td><strong>Senin, 9 November 2026</strong></td>
                </tr>
                <tr>
                    <td>Jam</td>
                    <td><strong>10.30 WIB</strong></td>
                </tr>
                <tr>
                    <td>Dokter</td>
                    <td><strong>drh. Endah</strong></td>
                </tr>
                <tr>
                    <td>Tujuan</td>
                    <td><strong>Evaluasi pascabedah dan lepas jahitan</strong></td>
                </tr>
                <tr>
                    <td>Kode reservasi</td>
                    <td><strong id="kode-reservasi-hasil">RES-20261030-004</strong></td>
                </tr>
            </table>
        </div>

        <!-- Kolom Kanan: Informasi Kunjungan -->
        <div class="cek-info">
            <h3>INFORMASI KUNJUNGAN</h3>
            
            <div class="cek-info-box cek-info-box--warning">
                <div class="cek-info-icon">
                    <i data-lucide="info"></i>
                </div>
                <div>
                    <strong>Datang 15 menit lebih awal</strong>
                    <p>Bawa kode RES-20261030-004 dan tunjukkan ke petugas.</p>
                </div>
            </div>

            <div class="cek-info-box cek-info-box--gray">
                <strong>Pengingat dari klinik</strong>
                <p>Petugas akan menghubungi lewat WhatsApp sebelum jadwal kontrol.</p>
            </div>

            <button class="btn-wa" onclick="hubungiKlinik()">
                <i data-lucide="message-circle"></i>
                Hubungi Klinik via WhatsApp
            </button>
        </div>

    </div>

</div>
@endsection