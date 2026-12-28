@extends('layouts.publik')

@section('judul', 'Informasi Pembayaran - Cherry Pet Clinic')

@php
    $key = $tagihan->kode_pembayaran ?: $tagihan->id_tagihan;
    $total = (float) ($tagihan->total_tagihan ?? 0);
    $qrPayload = "CHERRYPETCLINIC|{$key}|{$total}|{$metode}";
    $hash = hash('sha256', $qrPayload);
    $size = 21; // grid 21x21 ala QR v1
@endphp

@push('styles')
<style>
    .po-wrap { padding: 40px 0 72px; }
    .po-bc { font-size: 13px; color: var(--abu); margin-bottom: 10px; }
    .po-bc strong { color: var(--teks); font-weight: 600; }
    .po-title { font-size: 32px; font-weight: 700; }
    .po-sub { color: var(--abu); margin: 4px 0 28px; }
    .po-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: start; }
    .po-card { border: 1.5px solid var(--garis); border-radius: 18px; overflow: hidden; background: #fff; }
    .po-card-head { background: var(--merah); color: #fff; padding: 14px 22px; display: flex; justify-content: space-between; font-weight: 600; font-size: 14px; }
    .po-qr-box { padding: 32px 24px; text-align: center; }
    .po-qr-wrap {
        width: 214px;
        margin: 0 auto 14px;
        padding: 12px;
        border: 2px solid #E5E7EB;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 6px 20px rgba(46, 42, 51, 0.06);
    }
    .po-qr-svg { width: 100%; height: auto; display: block; border-radius: 6px; }
    .po-qr-caption { font-size: 11px; color: var(--abu); margin-bottom: 18px; font-weight: 600; letter-spacing: .3px; }
    .po-total-label { font-size: 12px; color: var(--abu); }
    .po-total-val { font-size: 30px; font-weight: 800; color: var(--merah); }
    .po-steps { padding: 22px; display: flex; flex-direction: column; gap: 16px; }
    .po-step { display: flex; gap: 14px; align-items: flex-start; }
    .po-step-num { width: 28px; height: 28px; border-radius: 999px; background: var(--biru-muda); color: #1D4ED8; font-weight: 700; font-size: 13px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .po-step-title { font-weight: 700; font-size: 14px; }
    .po-step-desc { font-size: 12px; color: var(--abu); }
    .po-note { margin-top: 16px; background: var(--merah-muda); color: var(--merah); font-weight: 600; font-size: 13px; padding: 16px 18px; border-radius: 14px; }
    .po-actions { margin-top: 16px; display: flex; gap: 12px; flex-wrap: wrap; }
    @media (max-width: 860px) { .po-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('isi')
<div class="container po-wrap">
    <div class="po-bc">
        Beranda &rsaquo; Periksa Sekarang &rsaquo; Tiket Antrean Digital &rsaquo; Pembayaran &rsaquo; <strong>Informasi Pembayaran</strong>
    </div>
    <h1 class="po-title">Scan untuk Membayar</h1>
    <p class="po-sub">Metode: {{ strtoupper(str_replace('_', ' ', $metode)) }} &middot; Selesaikan pembayaran sekarang.</p>

    <div class="po-grid">
        <div class="po-card">
            <div class="po-card-head">
                <span>Kode {{ $metode === 'transfer_bca' ? 'Virtual Account' : 'QRIS' }}</span>
                <span>Invoice #{{ $key }}</span>
            </div>
            <div class="po-qr-box">
                @if ($metode === 'transfer_bca')
                    <p class="po-total-label">Nomor Virtual Account BCA</p>
                    <p style="font-size:24px;font-weight:800;margin:10px 0 22px;letter-spacing:1px;">
                        8801 0812 {{ str_pad((string) $tagihan->id_tagihan, 6, '0', STR_PAD_LEFT) }}
                    </p>
                @elseif ($metode === 'cash')
                    <p style="font-weight:700;margin-bottom:20px;">Silakan bayar tunai di kasir Cherry Pet Clinic</p>
                @else
                    <div class="po-qr-wrap">
                        <svg class="po-qr-svg" viewBox="0 0 {{ $size }} {{ $size }}" shape-rendering="crispEdges" role="img" aria-label="QRIS {{ $key }}">
                            <rect width="{{ $size }}" height="{{ $size }}" fill="#FFFFFF" />
                            @php
                                $isFinder = function (int $r, int $c) use ($size): bool {
                                    $boxes = [[0, 0], [0, $size - 7], [$size - 7, 0]];
                                    foreach ($boxes as [$br, $bc]) {
                                        if ($r >= $br && $r < $br + 7 && $c >= $bc && $c < $bc + 7) {
                                            return true;
                                        }
                                    }
                                    return false;
                                };
                            @endphp

                            {{-- 3 Finder Pattern (pojok kiri atas, kanan atas, kiri bawah) --}}
                            @foreach ([[0, 0], [0, $size - 7], [$size - 7, 0]] as [$br, $bc])
                                <rect x="{{ $bc }}" y="{{ $br }}" width="7" height="7" fill="#111827" />
                                <rect x="{{ $bc + 1 }}" y="{{ $br + 1 }}" width="5" height="5" fill="#FFFFFF" />
                                <rect x="{{ $bc + 2 }}" y="{{ $br + 2 }}" width="3" height="3" fill="#111827" />
                            @endforeach

                            {{-- Timing pattern --}}
                            @for ($i = 8; $i < $size - 8; $i++)
                                @if ($i % 2 === 0)
                                    <rect x="{{ $i }}" y="6" width="1" height="1" fill="#111827" />
                                    <rect x="6" y="{{ $i }}" width="1" height="1" fill="#111827" />
                                @endif
                            @endfor

                            {{-- Data modules deterministik dari hash invoice --}}
                            @php $bitIndex = 0; @endphp
                            @for ($r = 0; $r < $size; $r++)
                                @for ($c = 0; $c < $size; $c++)
                                    @if (! $isFinder($r, $c) && ! ($r === 6 || $c === 6))
                                        @php
                                            $hexChar = $hash[($bitIndex + $r * 3 + $c) % strlen($hash)];
                                            $isDark = (hexdec($hexChar) % 2) === 0;
                                            $bitIndex++;
                                        @endphp
                                        @if ($isDark)
                                            <rect x="{{ $c }}" y="{{ $r }}" width="1" height="1" fill="#111827" />
                                        @endif
                                    @endif
                                @endfor
                            @endfor
                        </svg>
                    </div>
                    <div class="po-qr-caption">NMID: ID1026CHERRYPET &middot; {{ $key }}</div>
                @endif

                <div class="po-total-label">Total Tagihan</div>
                <div class="po-total-val">Rp {{ number_format($total, 0, ',', '.') }}</div>
            </div>
        </div>

        <div>
            <div class="po-card">
                <div class="po-card-head"><span>Cara membayar</span></div>
                <div class="po-steps">
                    <div class="po-step">
                        <div class="po-step-num">1</div>
                        <div><div class="po-step-title">Buka aplikasi e-wallet atau m-banking</div><div class="po-step-desc">Contoh: GoPay, OVO, DANA, BCA mobile.</div></div>
                    </div>
                    <div class="po-step">
                        <div class="po-step-num">2</div>
                        <div><div class="po-step-title">Pilih menu Scan / QRIS</div><div class="po-step-desc">Arahkan kamera ke kode QR di sebelah kiri.</div></div>
                    </div>
                    <div class="po-step">
                        <div class="po-step-num">3</div>
                        <div><div class="po-step-title">Periksa nominal Rp {{ number_format($total, 0, ',', '.') }}</div><div class="po-step-desc">Pastikan nama merchant Cherry Pet Clinic.</div></div>
                    </div>
                    <div class="po-step">
                        <div class="po-step-num">4</div>
                        <div><div class="po-step-title">Konfirmasi pembayaran</div><div class="po-step-desc">Masukkan PIN lalu tunggu notifikasi berhasil.</div></div>
                    </div>
                </div>
            </div>

            <div class="po-note">
                Setelah pembayaran berhasil, status akan otomatis diperbaharui di halaman ini.
            </div>

            <div class="po-actions">
                <a href="{{ route('owner.pembayaran.berhasil', ['tagihan' => $key]) }}" class="tombol">
                    Cek Status / Lanjut Sukses
                </a>
            </div>
        </div>
    </div>
</div>
@endsection