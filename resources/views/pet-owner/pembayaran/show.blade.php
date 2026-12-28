@extends('layouts.publik')

@section('judul', 'Pembayaran - Cherry Pet Clinic')

@php
    $key = $tagihan->kode_pembayaran ?: $tagihan->id_tagihan;
    $total = (float) ($tagihan->total_tagihan ?? 0);

    $detailTindakan = $tagihan->detailTindakan ?? collect();
    $detailObat = $tagihan->detailObat ?? collect();

    $statusRaw = strtolower((string) ($tagihan->status_tagihan ?? ''));
    $statusLabel = str_contains($statusRaw, 'lunas')
        ? 'Lunas'
        : (str_contains($statusRaw, 'batal') ? 'Dibatalkan' : 'Menunggu bayar');

    $tglTampil = $tagihan->tgl_dibuat
        ? \Carbon\Carbon::parse($tagihan->tgl_dibuat)->locale('id')->translatedFormat('d F Y')
            . ($tagihan->created_at ? ', ' . \Carbon\Carbon::parse($tagihan->created_at)->format('H.i') . ' WIB' : '')
        : now()->locale('id')->translatedFormat('d F Y, H.i') . ' WIB';

    $methods = [
        ['value' => 'qris', 'title' => 'QRIS', 'desc' => 'Scan dengan e-wallet atau m-banking'],
        ['value' => 'transfer_bca', 'title' => 'Transfer Bank (BCA)', 'desc' => 'Virtual Account, dicek otomatis'],
        ['value' => 'cash', 'title' => 'Cash', 'desc' => 'Bayar langsung di kasir klinik'],
    ];
    $selected = old('metode_pembayaran', 'qris');
@endphp

@push('styles')
<style>
    .po-wrap { padding: 40px 0 72px; }
    .po-bc { font-size: 13px; color: var(--abu); margin-bottom: 10px; }
    .po-bc strong { color: var(--teks); font-weight: 600; }
    .po-title { font-size: 32px; font-weight: 700; color: var(--teks); }
    .po-sub { color: var(--abu); margin: 4px 0 28px; }
    .po-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 28px; align-items: start; }
    .po-card { border: 1.5px solid var(--garis); border-radius: 18px; overflow: hidden; background: var(--putih); }
    .po-card-head { background: var(--merah); color: #fff; padding: 14px 22px; display: flex; justify-content: space-between; align-items: center; font-weight: 600; font-size: 14px; }
    .po-card-body { padding: 22px; }
    .po-date { font-size: 13px; color: var(--abu); margin-bottom: 16px; }
    .po-item { display: flex; justify-content: space-between; gap: 16px; margin-bottom: 14px; }
    .po-item-title { font-weight: 600; font-size: 14px; }
    .po-item-sub { font-size: 12px; color: var(--abu); }
    .po-item-price { font-weight: 600; font-size: 14px; white-space: nowrap; }
    .po-hr { border: 0; border-top: 1.5px dashed #E5D4D8; margin: 18px 0; }
    .po-total-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
    .po-total-label { font-size: 12px; color: var(--abu); }
    .po-total-val { font-size: 28px; font-weight: 800; color: var(--merah); line-height: 1.15; }
    .po-badge { background: var(--merah-muda); color: var(--merah); font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 999px; white-space: nowrap; }
    .po-method-title { font-size: 16px; font-weight: 700; margin-bottom: 12px; }
    .po-methods { display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px; }
    .po-method { display: flex; align-items: center; gap: 14px; padding: 16px 18px; border: 1.5px solid #E5E7EB; border-radius: 14px; cursor: pointer; background: #fff; }
    .po-method.is-active { border-color: var(--merah); background: #EEF5FC; }
    .po-method input { accent-color: var(--merah); width: 18px; height: 18px; }
    .po-method-name { font-weight: 700; font-size: 14px; }
    .po-method-desc { font-size: 12px; color: var(--abu); }
    .po-submit { width: 100%; }
    .po-err { color: #B91C1C; font-size: 13px; margin-bottom: 12px; }
    @media (max-width: 860px) { .po-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('isi')
<div class="container po-wrap">
    <div class="po-bc">
        Beranda &rsaquo; Periksa Sekarang &rsaquo; Tiket Antrean Digital &rsaquo; <strong>Pembayaran</strong>
    </div>
    <h1 class="po-title">Pembayaran</h1>
    <p class="po-sub">Periksa rincian tagihan, pilih metode, lalu bayar.</p>

    <form action="{{ route('owner.pembayaran.bayar', ['tagihan' => $key]) }}" method="POST" class="po-grid">
        @csrf

        <div class="po-card">
            <div class="po-card-head">
                <span>Rincian Tagihan</span>
                <span>#{{ $key }}</span>
            </div>
            <div class="po-card-body">
                <p class="po-date">{{ $tglTampil }}</p>

                @foreach ($detailTindakan as $item)
                    @php
                        $qtyTindakan = max(1, (int) data_get($item, 'jumlah', 1));
                        $hargaTindakan = (float) data_get($item, 'harga', 0);
                        $namaTindakan = data_get($item, 'layanan.nama_layanan') ?? ('Tindakan #' . data_get($item, 'id_layanan'));
                    @endphp
                    <div class="po-item">
                        <div>
                            <div class="po-item-title">{{ $namaTindakan }}</div>
                            <div class="po-item-sub">{{ $qtyTindakan > 1 ? $qtyTindakan . 'x tindakan' : 'Tindakan medis' }}</div>
                        </div>
                        <div class="po-item-price">Rp{{ number_format($hargaTindakan * $qtyTindakan, 0, ',', '.') }}</div>
                    </div>
                @endforeach

                @foreach ($detailObat as $item)
                    @php
                        $qtyObat = max(1, (int) data_get($item, 'jumlah', 1));
                        $hargaSatuan = (float) (data_get($item, 'harga_satuan') ?? data_get($item, 'barang.harga_jual') ?? 0);
                        $namaObat = data_get($item, 'barang.nama_barang') ?? ('Obat #' . data_get($item, 'id_barang'));
                    @endphp
                    <div class="po-item">
                        <div>
                            <div class="po-item-title">{{ $namaObat }}</div>
                            <div class="po-item-sub">{{ $qtyObat }} item</div>
                        </div>
                        <div class="po-item-price">Rp{{ number_format($hargaSatuan * $qtyObat, 0, ',', '.') }}</div>
                    </div>
                @endforeach

                <hr class="po-hr">

                <div class="po-total-row">
                    <div>
                        <div class="po-total-label">Total Pembayaran</div>
                        <div class="po-total-val">Rp {{ number_format($total, 0, ',', '.') }}</div>
                    </div>
                    <span class="po-badge">{{ $statusLabel }}</span>
                </div>
            </div>
        </div>

        <div>
            <div class="po-method-title">Pilih metode pembayaran</div>
            <div class="po-methods">
                @foreach ($methods as $m)
                    <label class="po-method {{ $selected === $m['value'] ? 'is-active' : '' }}">
                        <input type="radio" name="metode_pembayaran" value="{{ $m['value'] }}" {{ $selected === $m['value'] ? 'checked' : '' }}>
                        <div>
                            <div class="po-method-name">{{ $m['title'] }}</div>
                            <div class="po-method-desc">{{ $m['desc'] }}</div>
                        </div>
                    </label>
                @endforeach
            </div>

            @error('metode_pembayaran')
                <div class="po-err">{{ $message }}</div>
            @enderror

            <button type="submit" class="tombol po-submit">
                Bayar Rp {{ number_format($total, 0, ',', '.') }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.po-method input[type="radio"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.po-method').forEach(function (el) {
                el.classList.remove('is-active');
            });
            radio.closest('.po-method').classList.add('is-active');
        });
    });
</script>
@endpush