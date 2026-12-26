@extends('layouts.publik')

@section('judul', 'Hasil Cek Jadwal Kontrol')

@section('isi')
<div class="cek-wrapper">

@if (! $jadwal)
    <div class="cek-body">
        <div class="cek-detail">
            <h3>JADWAL TIDAK DITEMUKAN</h3>
            <p>Periksa lagi kode reservasi dan nomor HP yang terdaftar di klinik.</p>
            <a href="{{ url('/') }}#kontrol-ulang">Coba lagi</a>
        </div>
    </div>
@else
    @php
        $tanggal = $jadwal->tanggal_kontrol->locale('id')->isoFormat('dddd, D MMMM YYYY');
        $jam = \Carbon\Carbon::parse($jadwal->jam_kontrol)->format('H.i');
        $pasien = $jadwal->hewan->nama_lengkap;
        $dokter = $jadwal->dokter->nama_dokter;
        $status = ucfirst(str_replace('_', ' ', $jadwal->status));
    @endphp

    <!-- Banner Verifikasi -->
    <div class="cek-banner">
        <div class="cek-banner-icon">
            <i data-lucide="check"></i>
        </div>
        <div class="cek-banner-text">
            <strong>Verifikasi berhasil, {{ $jadwal->pemilik->nama_pemilik }}.</strong>
            <span>Kode reservasi {{ $jadwal->kode_reservasi }} · Pasien: {{ $pasien }}</span>
        </div>
    </div>

    <!-- Card Maroon Header -->
    <div class="cek-header-card">
        <div class="cek-header-left">
            <span class="cek-label">JADWAL KONTROL {{ strtoupper($jadwal->hewan->nama_hewan) }}</span>
            <h1>{{ $tanggal }}<br>pukul {{ $jam }} WIB</h1>
            <p>Bersama {{ $dokter }} · Cherry Pet Clinic Karang Kobar</p>
        </div>
        <div class="cek-status-card">
            <span class="cek-status-label">STATUS</span>
            <h2>{{ $status }}</h2>
            <p>Sesuai data klinik</p>
        </div>
    </div>

    <!-- 2 Kolom: Detail + Info -->
    <div class="cek-body">

        <!-- Kolom Kiri: Detail Jadwal -->
        <div class="cek-detail">
            <h3>DETAIL JADWAL</h3>
            <table class="cek-table">
                <tr><td>Pasien</td><td><strong>{{ $pasien }}</strong></td></tr>
                <tr><td>Tanggal</td><td><strong>{{ $tanggal }}</strong></td></tr>
                <tr><td>Jam</td><td><strong>{{ $jam }} WIB</strong></td></tr>
                <tr><td>Dokter</td><td><strong>{{ $dokter }}</strong></td></tr>
                <tr><td>Tujuan</td><td><strong>{{ $jadwal->alasan_kontrol }}</strong></td></tr>
                <tr>
                    <td>Kode reservasi</td>
                    <td><strong id="kode-reservasi-hasil">{{ $jadwal->kode_reservasi }}</strong></td>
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
                    <p>Bawa kode {{ $jadwal->kode_reservasi }} dan tunjukkan ke petugas.</p>
                </div>
            </div>

            <div class="cek-info-box cek-info-box--gray">
                <strong>Pengingat dari klinik</strong>
                <p>Petugas akan menghubungi lewat WhatsApp sebelum jadwal kontrol.</p>
            </div>

            @php
                // Ganti dengan nomor WhatsApp admin klinik (awali 62)
                $nomorKlinik = '6281234567891';
                $pesanWa = "Halo Cherry Pet Clinic, saya {$jadwal->pemilik->nama_pemilik}. "
                    . "Saya ingin konfirmasi jadwal kontrol {$jadwal->hewan->nama_hewan} pada {$tanggal} pukul {$jam} WIB. "
                    . "Kode reservasi: {$jadwal->kode_reservasi}.";
            @endphp
            <a class="btn-wa" style="display: block; box-sizing: border-box; text-align: center; text-decoration: none;"
               href="https://wa.me/{{ $nomorKlinik }}?text={{ rawurlencode($pesanWa) }}" target="_blank" rel="noopener">
                <i data-lucide="message-circle"></i>
                Hubungi Klinik via WhatsApp
            </a>
        </div>

    </div>
@endif

</div>
@endsection