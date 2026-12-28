@extends('layouts.admin')

@section('judul', ($isLunas ?? false ? 'Pembayaran Berhasil ' : 'Detail Tagihan ') . $tagihan->kode_pembayaran . ' - Cherry Pet Clinic')

@section('isi')
@php
    $pendaftaran = $tagihan->pemeriksaan?->antrian?->pendaftaran;
    $hewan = $pendaftaran?->hewan;
    $pemilik = $hewan?->pemilik;
    $dokter = $pendaftaran?->dokter;

   $totalBayar = (float) $tagihan->pembayaran
        ->filter(function ($p) {
            $st = strtolower((string) ($p->status_pembayaran ?? $p->status ?? ''));
            return str_contains($st, 'lunas') || str_contains($st, 'berhasil') || str_contains($st, 'paid');
        })
        ->sum('nominal');

    $sisa = max(0, (float) $tagihan->total_tagihan - $totalBayar);
    $statusRaw = strtolower((string) $tagihan->status_tagihan);
    $isLunas = str_contains($statusRaw, 'lunas');
    $statusLabel = $isLunas ? 'Lunas' : 'Menunggu bayar';
    $nominalKonfirmasi = $sisa > 0 ? $sisa : (float) $tagihan->total_tagihan;

    $tglDibuat = $tagihan->tgl_dibuat
        ? \Carbon\Carbon::parse($tagihan->tgl_dibuat)->locale('id')->translatedFormat('D, d M Y') . ($tagihan->created_at ? ' · ' . \Carbon\Carbon::parse($tagihan->created_at)->format('H.i') : '')
        : '-';

    $pembayaranTerakhir = $tagihan->pembayaran->sortByDesc('id_pembayaran')->first() ?? $tagihan->pembayaran->last();
    $metodeBayar = strtoupper((string) ($pembayaranTerakhir?->metode ?? 'QRIS'));
    $totalDibayarTampil = $totalBayar > 0 ? $totalBayar : (float) $tagihan->total_tagihan;
    $tglLunas = $pembayaranTerakhir?->created_at
        ? \Carbon\Carbon::parse($pembayaranTerakhir->created_at)->locale('id')->translatedFormat('D, d M Y') . ' · ' . \Carbon\Carbon::parse($pembayaranTerakhir->created_at)->format('H.i')
        : $tglDibuat;

    $strukList = $tagihan->pengirimanStruk ?? collect();
    $strukWa = $strukList->first(fn($s) => str_contains(strtolower((string) ($s->saluran ?? '')), 'wa'));
    $strukEmail = $strukList->first(fn($s) => str_contains(strtolower((string) ($s->saluran ?? '')), 'email'));

    $noWaPemilik = $pemilik->no_hp ?? $pemilik->no_telp ?? $pemilik->telepon ?? null;
    $emailPemilik = $pemilik->email ?? null;
@endphp

<style>
    .main .topbar { padding: 10px 22px !important; min-height: auto !important; }
    .main .topbar h1, .main .topbar h2, .topbar-title { font-size: 15px !important; }
    .main .content { padding: 16px 24px !important; background: #F8FAFC; }

    .fg-back { display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; color: #64748B; text-decoration: none; margin-bottom: 6px; }
    .fg-back:hover { color: #1E293B; }

    .fg-title { font-size: 28px; font-weight: 700; color: #1E293B; letter-spacing: -0.02em; margin: 0; line-height: 1.2; }
    .fg-subtitle { font-size: 13px; color: #64748B; margin: 4px 0 18px; }

    .fg-top-grid {
        display: grid;
        grid-template-columns: 1.15fr 1fr 1fr;
        gap: 18px;
        align-items: start;
        margin-bottom: 18px;
    }
    .fg-right-stack { display: flex; flex-direction: column; gap: 18px; }
    @media (max-width: 1080px) {
        .fg-top-grid { grid-template-columns: 1fr; }
    }

    /* Layout Lunas (Pembayaran Berhasil) */
    .lunas-grid {
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        gap: 20px;
        align-items: start;
    }
    .lunas-right { display: flex; flex-direction: column; gap: 16px; }
    @media (max-width: 980px) {
        .lunas-grid { grid-template-columns: 1fr; }
    }

    .lunas-badge-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding-bottom: 18px;
        margin-bottom: 16px;
        border-bottom: 1px solid #F1F5F9;
    }
    .lunas-check-circle {
        width: 56px;
        height: 56px;
        border-radius: 999px;
        background: #DCFCE7;
        color: #15803D;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .lunas-heading { font-size: 18px; font-weight: 700; color: #0F172A; margin: 0 0 3px; }
    .lunas-date { font-size: 12px; color: #64748B; }

    .lunas-meta-top {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 14px;
    }
    .lunas-meta-top span { color: #64748B; }
    .lunas-meta-top strong { color: #0F172A; font-weight: 600; }

    .lunas-method-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        margin-top: 8px;
    }
    .lunas-method-row span { color: #64748B; }
    .lunas-method-row strong { color: #0F172A; font-weight: 700; }

    .lunas-thanks {
        text-align: center;
        font-size: 12px;
        color: #94A3B8;
        margin-top: 22px;
    }

    .struk-box {
        background: #FDF2F4;
        border-radius: 12px;
        padding: 13px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }
    .struk-box:last-child { margin-bottom: 0; }
    .struk-left { display: flex; align-items: center; gap: 11px; }
    .struk-icon { font-size: 16px; color: #A64B59; flex-shrink: 0; }
    .struk-title { font-size: 13px; font-weight: 700; color: #0F172A; }
    .struk-sub { font-size: 12px; color: #64748B; }
    .struk-pill {
        background: #DCFCE7;
        color: #15803D;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .lunas-actions-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    @media (max-width: 520px) { .lunas-actions-2 { grid-template-columns: 1fr; } }

    .followup-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #FDF2F4;
        color: #A64B59;
        border: none;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        margin-top: 10px;
    }
    .followup-btn:hover { background: #FAE3E8; }

    .fg-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .fg-card-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }
    .fg-card-head h2 { font-size: 16px; font-weight: 700; color: #0F172A; margin: 0; }

    .fg-pill-warn { background: #FEF3C7; color: #B45309; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .fg-pill-ok { background: #DCFCE7; color: #15803D; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .fg-pill-tag { background: #EEF2F7; color: #475569; padding: 4px 10px; border-radius: 8px; font-size: 11.5px; font-weight: 600; }

    .fg-items { display: flex; flex-direction: column; gap: 10px; }
    .fg-item-row { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; font-size: 13.5px; color: #334155; }
    .fg-item-val { font-weight: 500; color: #0F172A; white-space: nowrap; }

    .fg-divider { border: 0; border-top: 1px dashed #CBD5E1; margin: 16px 0; }

    .fg-total-row { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 14px; }
    .fg-total-label { font-size: 15px; font-weight: 700; color: #0F172A; }
    .fg-total-val { font-size: 22px; font-weight: 700; color: #A64B59; }

    .fg-code-box {
        background: #FDF2F4;
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 16px;
    }
    .fg-code-label { font-size: 11.5px; color: #64748B; margin-bottom: 3px; }
    .fg-code-val { font-size: 18px; font-weight: 700; color: #A64B59; letter-spacing: 0.02em; }

    .fg-meta-list { display: flex; flex-direction: column; gap: 8px; font-size: 13px; }
    .fg-meta-row { display: flex; justify-content: space-between; gap: 12px; }
    .fg-meta-k { color: #64748B; }
    .fg-meta-v { color: #0F172A; font-weight: 500; text-align: right; }

    .fg-qr-wrap { display: flex; flex-direction: column; align-items: center; text-align: center; }
    .fg-qr-frame {
        width: 192px;
        height: 192px;
        padding: 12px;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        background: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }
    .fg-qr-amount { font-size: 20px; font-weight: 700; color: #0F172A; margin-bottom: 4px; }
    .fg-qr-sub { font-size: 12px; color: #64748B; line-height: 1.45; }

    .fg-bank-label { font-size: 12px; color: #64748B; margin-bottom: 4px; }
    .fg-bank-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px; }
    .fg-bank-num { font-size: 19px; font-weight: 700; color: #0F172A; letter-spacing: 0.02em; }
    .fg-btn-copy {
        background: #FDF2F4;
        color: #A64B59;
        border: none;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
    }
    .fg-btn-copy:hover { background: #FAE3E8; }

    .fg-confirm-title { font-size: 15px; font-weight: 700; color: #0F172A; margin: 0 0 3px; }
    .fg-confirm-sub { font-size: 12.5px; color: #64748B; margin: 0 0 14px; }
    .fg-confirm-actions { display: grid; grid-template-columns: 0.9fr 1.35fr; gap: 10px; }
    @media (max-width: 520px) { .fg-confirm-actions { grid-template-columns: 1fr; } }

    .fg-btn-outline {
        background: #FFFFFF;
        color: #1E293B;
        border: 1px solid #CBD5E1;
        border-radius: 10px;
        padding: 11px 14px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
    }
    .fg-btn-outline:hover { background: #F8FAFC; }

    .fg-btn-maroon {
        background: #A64B59;
        color: #FFFFFF;
        border: none;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
    }
    .fg-btn-maroon:hover { background: #923E4B; }

    .fg-stack { display: flex; flex-direction: column; gap: 9px; }

    .fg-alert-ok { background: #ECFDF3; border: 1px solid #ABEFC6; color: #067647; padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 13px; }
    .fg-alert-err { background: #FEF3F2; border: 1px solid #FECDCA; color: #B42318; padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 13px; }
    .fg-alert-err ul { margin: 0; padding-left: 18px; }

    .fg-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .fg-modal.buka { display: flex; }
    .fg-modal-card { background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 470px; padding: 22px 24px; }
    .fg-modal-sub { font-size: 12.5px; color: #64748B; margin: -8px 0 14px; }

    .fg-modal-summary {
        background: #FDF2F4;
        border-radius: 12px;
        padding: 13px 15px;
        margin-bottom: 14px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .fg-modal-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
    }
    .fg-modal-summary-row span { color: #64748B; }
    .fg-modal-summary-row strong { color: #A64B59; font-weight: 700; }
    .fg-modal-summary-row strong.dark { color: #0F172A; font-size: 15px; }

    .fg-pay-label { font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 8px; }
    .fg-pay-methods {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-bottom: 14px;
    }
    .fg-pay-option { position: relative; cursor: pointer; margin: 0; }
    .fg-pay-option input { position: absolute; opacity: 0; pointer-events: none; }
    .fg-pay-pill {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 10px 12px;
        border: 1.5px solid #CBD5E1;
        border-radius: 10px;
        background: #FFFFFF;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.15s ease;
    }
    .fg-pay-dot {
        width: 14px;
        height: 14px;
        border-radius: 999px;
        border: 1.5px solid #94A3B8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .fg-pay-option input:checked + .fg-pay-pill {
        border-color: #A64B59;
        background: #FDF2F4;
        color: #A64B59;
    }
    .fg-pay-option input:checked + .fg-pay-pill .fg-pay-dot { border-color: #A64B59; }
    .fg-pay-option input:checked + .fg-pay-pill .fg-pay-dot::after {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 999px;
        background: #A64B59;
    }

    .fg-check-row {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 12.5px;
        color: #334155;
        margin-bottom: 12px;
        cursor: pointer;
    }
    .fg-check-row input { width: 15px; height: 15px; accent-color: #A64B59; cursor: pointer; }

    .fg-modal-note {
        background: #FDF2F4;
        color: #A64B59;
        border-radius: 10px;
        padding: 11px 13px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }

    @media print {
        .sidebar, .topbar, .fg-back, .fg-confirm-actions, .fg-btn-copy, .lunas-right { display: none !important; }
        .main .content { padding: 0 !important; background: #FFFFFF !important; }
        .fg-card { box-shadow: none !important; border-color: #CBD5E1 !important; }
        .lunas-grid { grid-template-columns: 1fr !important; }
    }
</style>

<a href="{{ route('stok-kasir.tagihan.index', ['tab' => $isLunas ? 'lunas' : 'menunggu_bayar']) }}" class="fg-back">&lsaquo; Kembali ke daftar</a>

@if ($isLunas)
    <h1 class="fg-title">Pembayaran Berhasil</h1>
    <p class="fg-subtitle">Struk sudah dikirim ke pemilik</p>
@else
    <h1 class="fg-title">Tagihan {{ $hewan->nama_hewan ?? $tagihan->kode_pembayaran }}</h1>
    <p class="fg-subtitle">
        @if (session('success') || session('sukses'))
            {{ session('success') ?? session('sukses') }}. Tunjukkan QR atau nomor rekening kepada pemilik.
        @else
            Tagihan berhasil dibuat. Tunjukkan QR atau nomor rekening kepada pemilik.
        @endif
    </p>
@endif

@if (session('success') || session('sukses'))
    <div class="fg-alert-ok">{{ session('success') ?? session('sukses') }}</div>
@endif

@if ($errors->any())
    <div class="fg-alert-err">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($isLunas)
    <div class="lunas-grid">
        <div class="fg-card">
            <div class="lunas-badge-wrap">
                <div class="lunas-check-circle">&#10003;</div>
                <div class="lunas-heading">Pembayaran Lunas</div>
                <div class="lunas-date">{{ $tglLunas }}</div>
            </div>

            <div class="lunas-meta-top">
                <span>Pasien</span>
                <strong>{{ $hewan->nama_hewan ?? '-' }} · {{ $pemilik->nama_pemilik ?? '-' }}</strong>
            </div>

            <div class="fg-items">
                @forelse ($tagihan->detailTindakan as $item)
                    <div class="fg-item-row">
                        <span>{{ $item->layanan->nama_layanan ?? ('Tindakan #' . $item->id_layanan) }}{{ (int) $item->jumlah > 1 ? ' × ' . $item->jumlah : '' }}</span>
                        <span class="fg-item-val">Rp{{ number_format((float) $item->harga * max(1, (int) $item->jumlah), 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="fg-item-row" style="color:#94A3B8;">
                        <span>Belum ada tindakan.</span>
                        <span>Rp0</span>
                    </div>
                @endforelse

                @foreach ($tagihan->detailObat as $item)
                    <div class="fg-item-row">
                        <span>{{ $item->barang->nama_barang ?? ('Obat #' . $item->id_barang) }} × {{ $item->jumlah }}</span>
                        <span class="fg-item-val">Rp{{ number_format((float) $item->harga_satuan * (int) $item->jumlah, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <hr class="fg-divider">

            <div class="fg-total-row" style="margin-bottom:8px;">
                <span class="fg-total-label">Total dibayar</span>
                <span class="fg-total-val">Rp{{ number_format($totalDibayarTampil, 0, ',', '.') }}</span>
            </div>

            <div class="lunas-method-row">
                <span>Metode</span>
                <strong>{{ $metodeBayar }}</strong>
            </div>

            <div class="lunas-thanks">Terima kasih sudah berkunjung</div>
        </div>

        <div class="lunas-right">
            <div class="fg-card">
                <div class="fg-card-head">
                    <h2>Struk terkirim otomatis</h2>
                </div>

                <div class="struk-box">
                    <div class="struk-left">
                        <span class="struk-icon">&#9742;</span>
                        <div>
                            <div class="struk-title">WhatsApp</div>
                            <div class="struk-sub">{{ $strukWa->tujuan ?? ($noWaPemilik ?? 'Belum terdaftar') }}</div>
                        </div>
                    </div>
                    <span class="struk-pill">{{ ucfirst($strukWa->status_kirim ?? 'Terkirim') }}</span>
                </div>

                <div class="struk-box">
                    <div class="struk-left">
                        <span class="struk-icon">&#9993;</span>
                        <div>
                            <div class="struk-title">Email</div>
                            <div class="struk-sub">{{ $strukEmail->tujuan ?? ($emailPemilik ?? 'Belum terdaftar') }}</div>
                        </div>
                    </div>
                    <span class="struk-pill">{{ ucfirst($strukEmail->status_kirim ?? 'Terkirim') }}</span>
                </div>
            </div>

            <div class="lunas-actions-2">
                <button type="button" class="fg-btn-outline" onclick="window.print()">&#128438; Cetak Struk</button>
                <button type="button" class="fg-btn-outline" onclick="kirimUlangStruk()">Kirim Ulang</button>
            </div>

            <div class="fg-card">
                <div class="fg-confirm-title">Jadwalkan kontrol ulang?</div>
                <p class="fg-confirm-sub" style="margin-bottom:4px;">Atur sekarang supaya pemilik diingatkan.</p>
                <a href="{{ url('/kontrol-ulang') }}" class="followup-btn">&#128197; Atur Jadwal</a>
            </div>

            <a href="{{ route('stok-kasir.tagihan.index', ['tab' => 'lunas']) }}" class="fg-btn-maroon" style="padding:13px 18px;font-size:14px;">Selesai</a>
        </div>
    </div>
@else
    <div class="fg-top-grid">
        {{-- Kolom 1: Rincian tagihan --}}
        <div class="fg-card">
            <div class="fg-card-head">
                <h2>Rincian tagihan</h2>
                <span class="fg-pill-warn">{{ $statusLabel }}</span>
            </div>

            <div class="fg-items">
                @forelse ($tagihan->detailTindakan as $item)
                    <div class="fg-item-row">
                        <span>{{ $item->layanan->nama_layanan ?? ('Tindakan #' . $item->id_layanan) }}{{ (int) $item->jumlah > 1 ? ' × ' . $item->jumlah : '' }}</span>
                        <span class="fg-item-val">Rp{{ number_format((float) $item->harga * max(1, (int) $item->jumlah), 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="fg-item-row" style="color:#94A3B8;">
                        <span>Belum ada tindakan.</span>
                        <span>Rp0</span>
                    </div>
                @endforelse

                @foreach ($tagihan->detailObat as $item)
                    <div class="fg-item-row">
                        <span>{{ $item->barang->nama_barang ?? ('Obat #' . $item->id_barang) }} × {{ $item->jumlah }}</span>
                        <span class="fg-item-val">Rp{{ number_format((float) $item->harga_satuan * (int) $item->jumlah, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <hr class="fg-divider">

            <div class="fg-total-row">
                <span class="fg-total-label">Total tagihan</span>
                <span class="fg-total-val">Rp{{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}</span>
            </div>

            <div class="fg-code-box">
                <div class="fg-code-label">Kode pembayaran</div>
                <div class="fg-code-val">{{ $tagihan->kode_pembayaran }}</div>
            </div>

            <div class="fg-meta-list">
                <div class="fg-meta-row">
                    <span class="fg-meta-k">Pasien</span>
                    <span class="fg-meta-v">{{ $hewan->nama_hewan ?? '-' }} · {{ $pemilik->nama_pemilik ?? '-' }}</span>
                </div>
                <div class="fg-meta-row">
                    <span class="fg-meta-k">Dibuat</span>
                    <span class="fg-meta-v">{{ $tglDibuat }}</span>
                </div>
                <div class="fg-meta-row">
                    <span class="fg-meta-k">Dokter</span>
                    <span class="fg-meta-v">{{ $dokter->nama_dokter ?? '-' }}</span>
                </div>
                @if ($totalBayar > 0)
                    <div class="fg-meta-row">
                        <span class="fg-meta-k">Sisa tagihan</span>
                        <span class="fg-meta-v">Rp{{ number_format($sisa, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom 2: Bayar dengan QRIS --}}
        <div class="fg-card">
            <div class="fg-card-head">
                <h2>Bayar dengan QRIS</h2>
                <span class="fg-pill-tag">QRIS</span>
            </div>

            <div class="fg-qr-wrap">
                <div class="fg-qr-frame">
                    <svg id="qris-svg" viewBox="0 0 21 21" width="164" height="164" shape-rendering="crispEdges" aria-label="QRIS {{ $tagihan->kode_pembayaran }}"></svg>
                </div>
                <div class="fg-qr-amount">Rp{{ number_format($nominalKonfirmasi, 0, ',', '.') }}</div>
                <div class="fg-qr-sub">
                    Scan dengan e-wallet atau m-banking<br>
                    a.n. Cherry Pet Clinic Karang Kobar
                </div>
            </div>
        </div>

        {{-- Kolom 3: Transfer Bank + Konfirmasi Pembayaran --}}
        <div class="fg-right-stack">
            <div class="fg-card">
                <div class="fg-card-head">
                    <h2>Transfer Bank</h2>
                    <span class="fg-pill-tag">BCA</span>
                </div>

                <div class="fg-bank-label">Nomor rekening</div>
                <div class="fg-bank-row">
                    <span class="fg-bank-num" id="fg-norek">1234 5678 90</span>
                    <button type="button" class="fg-btn-copy" onclick="salinRek()">Salin</button>
                </div>

                <div class="fg-bank-label">Atas nama</div>
                <div style="font-size:13.5px;font-weight:600;color:#0F172A;margin-bottom:12px;">Cherry Pet Clinic Karang Kobar</div>

                <div class="fg-bank-label">Jumlah transfer</div>
                <div style="font-size:14px;font-weight:700;color:#0F172A;">Rp{{ number_format($nominalKonfirmasi, 0, ',', '.') }}</div>
            </div>

            <div class="fg-card">
                <div class="fg-confirm-title">Sudah ada pembayaran masuk?</div>
                <p class="fg-confirm-sub">Cocokkan nominal dan kode, lalu konfirmasi.</p>

                <div class="fg-confirm-actions">
                    <button type="button" class="fg-btn-outline" onclick="window.print()">Cetak Tagihan</button>
                    <button type="button" class="fg-btn-maroon" onclick="bukaModalBayar()">&#10003; Pembayaran Sudah Diterima</button>
                </div>

                <form action="{{ route('stok-kasir.tagihan.cancel', $tagihan) }}" method="POST" style="margin-top:10px;" onsubmit="return confirm('Batalkan tagihan ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" style="background:none;border:none;color:#BE123C;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Batalkan tagihan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="fg-modal" id="modal-konfirmasi-bayar">
        <div class="fg-modal-card">
            <div class="fg-card-head" style="margin-bottom:4px;">
                <h2 style="font-size:18px;">Konfirmasi Pembayaran</h2>
                <button type="button" onclick="tutupModalBayar()" style="background:none;border:none;font-size:22px;line-height:1;cursor:pointer;color:#64748B;">&times;</button>
            </div>
            <div class="fg-modal-sub">{{ $hewan->nama_hewan ?? '-' }} · {{ $pemilik->nama_pemilik ?? '-' }}</div>

            <form action="{{ route('stok-kasir.tagihan.pembayaran.store', $tagihan) }}" method="POST" class="fg-stack" onsubmit="return validasiKonfirmasiBayar()">
                @csrf
                <input type="hidden" name="nominal" value="{{ $nominalKonfirmasi }}">

                <div class="fg-modal-summary">
                    <div class="fg-modal-summary-row">
                        <span>Kode pembayaran</span>
                        <strong>{{ $tagihan->kode_pembayaran }}</strong>
                    </div>
                    <div class="fg-modal-summary-row">
                        <span>Jumlah dibayar</span>
                        <strong class="dark">Rp{{ number_format($nominalKonfirmasi, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="fg-pay-label">Dibayar dengan</div>
                <div class="fg-pay-methods">
                    <label class="fg-pay-option">
                        <input type="radio" name="metode_bayar" value="qris" checked>
                        <span class="fg-pay-pill"><span class="fg-pay-dot"></span>QRIS</span>
                    </label>
                    <label class="fg-pay-option">
                        <input type="radio" name="metode_bayar" value="transfer">
                        <span class="fg-pay-pill"><span class="fg-pay-dot"></span>Transfer</span>
                    </label>
                    <label class="fg-pay-option">
                        <input type="radio" name="metode_bayar" value="tunai">
                        <span class="fg-pay-pill"><span class="fg-pay-dot"></span>Tunai</span>
                    </label>
                </div>

                <label class="fg-check-row">
                    <input type="checkbox" id="fg-cek-sesuai" checked>
                    <span>Nominal dan kode pembayaran sudah sesuai</span>
                </label>

                <div class="fg-modal-note">
                    <span style="font-weight:700;">&#9432;</span>
                    <span>Setelah ini struk bisa dicetak atau dikirim ke pemilik.</span>
                </div>

                <div class="fg-confirm-actions" style="margin-top:2px;">
                    <button type="button" class="fg-btn-outline" onclick="tutupModalBayar()">Batal</button>
                    <button type="submit" class="fg-btn-maroon">Ya, Tandai Lunas</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    (function renderQrMatrix() {
        const svg = document.getElementById('qris-svg');
        if (!svg) return;
        const size = 21;
        const seedStr = @json($tagihan->kode_pembayaran . '|' . $nominalKonfirmasi);
        let hash = 2166136261;
        for (let i = 0; i < seedStr.length; i++) {
            hash ^= seedStr.charCodeAt(i);
            hash = Math.imul(hash, 16777619);
        }

        const isFinder = (r, c) =>
            (r < 7 && c < 7) ||
            (r < 7 && c >= size - 7) ||
            (r >= size - 7 && c < 7);

        const finderBit = (r, c) => {
            const br = r < 7 ? r : r - (size - 7);
            const bc = c < 7 ? c : c - (size - 7);
            if (br === 0 || br === 6 || bc === 0 || bc === 6) return 1;
            if (br >= 2 && br <= 4 && bc >= 2 && bc <= 4) return 1;
            return 0;
        };

        let rects = '';
        for (let r = 0; r < size; r++) {
            for (let c = 0; c < size; c++) {
                let dark = 0;
                if (isFinder(r, c)) {
                    dark = finderBit(r, c);
                } else if (r === 6 || c === 6) {
                    dark = (r + c) % 2 === 0 ? 1 : 0;
                } else {
                    hash ^= (r * 31 + c * 17);
                    hash = Math.imul(hash, 16777619);
                    dark = ((hash >>> 0) % 100) < 46 ? 1 : 0;
                }
                if (dark) {
                    rects += `<rect x="${c}" y="${r}" width="1" height="1" fill="#0F172A"/>`;
                }
            }
        }
        svg.innerHTML = rects;
    })();

    function salinRek() {
        const text = document.getElementById('fg-norek')?.textContent?.trim() || '1234 5678 90';
        navigator.clipboard?.writeText(text);
    }
    function bukaModalBayar() {
        document.getElementById('modal-konfirmasi-bayar')?.classList.add('buka');
    }
    function tutupModalBayar() {
        document.getElementById('modal-konfirmasi-bayar')?.classList.remove('buka');
    }
    function validasiKonfirmasiBayar() {
        const cek = document.getElementById('fg-cek-sesuai');
        if (cek && !cek.checked) {
            alert('Centang dulu bahwa nominal dan kode pembayaran sudah sesuai.');
            return false;
        }
        return true;
    }
    function kirimUlangStruk() {
        alert('Struk untuk kode {{ $tagihan->kode_pembayaran }} dijadwalkan kirim ulang.');
    }
    document.getElementById('modal-konfirmasi-bayar')?.addEventListener('click', function(e) {
        if (e.target === this) tutupModalBayar();
    });
</script>
@endpush