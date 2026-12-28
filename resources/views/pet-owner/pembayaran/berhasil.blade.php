@extends('layouts.publik')

@section('judul', 'Pembayaran Berhasil - Cherry Pet Clinic')

@php
    $key = $tagihan->kode_pembayaran ?: $tagihan->id_tagihan;
    $total = (float) ($pembayaran->nominal ?? $pembayaran->jumlah_bayar ?? $pembayaran->total_bayar ?? $tagihan->total_tagihan ?? 0);
    $metode = $pembayaran->metode_pembayaran ?? $pembayaran->metode ?? 'qris';
@endphp

@push('styles')
<style>
    .po-wrap { padding: 48px 0 72px; }
    .po-bc { font-size: 13px; color: var(--abu); margin-bottom: 18px; }
    .po-bc strong { color: var(--teks); font-weight: 600; }
    .po-box {
        max-width: 540px;
        margin: 0 auto;
        border: 1.5px solid var(--garis);
        border-radius: 18px;
        padding: 24px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(46, 42, 51, 0.05);
    }
    .po-banner { display: flex; align-items: center; gap: 14px; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 12px; padding: 14px 16px; margin-bottom: 20px; }
    .po-check { width: 32px; height: 32px; border-radius: 999px; background: #15803D; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
    .po-banner-title { font-weight: 700; color: #14532D; font-size: 15px; }
    .po-banner-sub { font-size: 12px; color: #166534; }
    .po-table { border: 1px solid #E5E7EB; border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
    .po-row { display: flex; justify-content: space-between; padding: 13px 16px; font-size: 14px; border-bottom: 1px solid #F3F4F6; }
    .po-row:last-child { border-bottom: 0; }
    .po-row span { color: var(--abu); }
    .po-row strong { color: var(--teks); }
    .po-btn-block { width: 100%; margin-bottom: 10px; }
    .po-btn-outline { width: 100%; background: #fff; color: var(--merah); }
    .po-btn-outline:hover { background: var(--merah-muda); color: var(--merah); }
</style>
@endpush

@section('isi')
<div class="container po-wrap">
    <div class="po-bc">
        Beranda &rsaquo; Periksa Sekarang &rsaquo; Tiket Antrean Digital &rsaquo; Pembayaran &rsaquo; <strong>Pembayaran Berhasil</strong>
    </div>

    <div class="po-box">
        <div class="po-banner">
            <div class="po-check">&#10003;</div>
            <div>
                <div class="po-banner-title">Pembayaran Berhasil!</div>
                <div class="po-banner-sub">Terima kasih! Pembayaran Anda telah berhasil diproses.</div>
            </div>
        </div>

        <div class="po-table">
            <div class="po-row"><span>No. Transaksi</span><strong>#{{ $key }}</strong></div>
            <div class="po-row"><span>Metode Pembayaran</span><strong>{{ strtoupper(str_replace('_', ' ', $metode)) }}</strong></div>
            <div class="po-row"><span>Tanggal &amp; Waktu</span><strong>{{ optional($pembayaran?->waktu_bayar ?? $pembayaran?->tgl_bayar ?? $pembayaran?->dibayar_pada ?? $pembayaran?->updated_at ?? now())->translatedFormat('d F Y, H.i') }}</strong></div>
            <div class="po-row"><span>Total Pembayaran</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
        </div>

        <a href="{{ route('owner.pembayaran.e-receipt', ['tagihan' => $key]) }}" target="_blank" class="tombol po-btn-block">
            Lihat E-Receipt
        </a>
        <a href="{{ route('home') }}" class="tombol po-btn-outline">
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection