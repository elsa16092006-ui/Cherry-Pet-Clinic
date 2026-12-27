@extends('layouts.admin')

@section('judul', 'Detail Tagihan ' . $tagihan->kode_pembayaran . ' - Cherry Pet Clinic')

@section('isi')
@php
    $sisa = (float) $service->hitungSisaTagihan($tagihan);
    $statusRaw = strtolower((string) $tagihan->status_tagihan);
    $isLunas = str_contains($statusRaw, 'lunas') || $sisa <= 0;
@endphp

<style>
    .main .topbar { padding: 10px 22px !important; min-height: auto !important; }
    .main .topbar h1, .main .topbar h2, .topbar-title { font-size: 15px !important; }
    .main .content { padding: 14px 22px !important; font-size: 12.5px !important; }

    .td-back { display: inline-flex; align-items: center; gap: 4px; font-size: 11.5px; color: #64748B; text-decoration: none; margin-bottom: 4px; }
    .td-back:hover { color: #1E293B; }

    .td-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 12px; }
    .td-head h1 { font-size: 20px; font-weight: 700; color: #1E293B; line-height: 1.2; }

    .td-summary {
        display: flex; flex-wrap: wrap; gap: 14px; align-items: center; justify-content: space-between;
        background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px 16px; margin-bottom: 12px;
    }
    .td-metrics { display: flex; flex-wrap: wrap; gap: 18px; font-size: 12.5px; }
    .td-metrics strong { color: #0F172A; }

    .td-grid-3 { display: grid; grid-template-columns: 1.15fr 1fr 1fr; gap: 12px; margin-bottom: 12px; align-items: start; }
    .td-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; align-items: start; }
    @media (max-width: 980px) { .td-grid-3, .td-grid-2 { grid-template-columns: 1fr; } }

    .td-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; }
    .td-card-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
    .td-card-head h2 { font-size: 13.5px; font-weight: 700; color: #0F172A; }

    .td-pill { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; text-transform: capitalize; }
    .td-pill-ok { background: #DCFCE7; color: #15803D; }
    .td-pill-warn { background: #FEF3C7; color: #B45309; }
    .td-pill-tag { background: #E8EFF8; color: #3B5980; }

    .td-form-stack { display: flex; flex-direction: column; gap: 8px; }
    .td-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    @media (max-width: 600px) { .td-form-row { grid-template-columns: 1fr; } }

    .td-input, .td-select {
        width: 100%; padding: 7.5px 10px; border: 1px solid #CBD5E1; border-radius: 8px;
        font-size: 12px; font-family: 'Poppins', sans-serif; color: #1E293B; background: #fff;
    }

    .td-btn-marun {
        background: #A64B59; color: #fff; border: none; border-radius: 8px;
        padding: 8px 13px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;
    }
    .td-btn-marun:hover { background: #923E4B; }

    .td-btn-outline {
        background: #fff; color: #1E293B; border: 1px solid #CBD5E1; border-radius: 8px;
        padding: 7.5px 12px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;
    }
    .td-btn-danger {
        background: #FFF1F2; color: #BE123C; border: 1px solid #FECDD3; border-radius: 8px;
        padding: 7.5px 12px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;
    }

    .td-qr-box {
        width: 126px; height: 126px; margin: 0 auto 8px; border: 1px solid #E2E8F0; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; text-align: center;
        background: #F8FAFC; font-size: 11px; color: #475569; padding: 8px;
    }
    .td-list { margin-left: 16px; font-size: 12px; color: #334155; }
    .td-list li { margin-bottom: 5px; }

    .td-alert-ok { background: #ECFDF3; border: 1px solid #ABEFC6; color: #067647; padding: 8px 12px; border-radius: 8px; margin-bottom: 10px; font-size: 12px; }
    .td-alert-err { background: #FEF3F2; border: 1px solid #FECDCA; color: #B42318; padding: 8px 12px; border-radius: 8px; margin-bottom: 10px; font-size: 12px; }
    .td-alert-err ul { margin-left: 16px; }

    .td-modal {
        display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, .5);
        z-index: 1000; align-items: center; justify-content: center; padding: 14px;
    }
    .td-modal.buka { display: flex; }
    .td-modal-card { background: #fff; border-radius: 14px; width: 100%; max-width: 420px; padding: 18px 20px; box-shadow: 0 20px 50px rgba(0,0,0,.22); }
    .td-modal-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
    .td-modal-head h3 { font-size: 15px; font-weight: 700; color: #0F172A; }
    .td-modal-close { background: none; border: none; font-size: 20px; cursor: pointer; color: #64748B; }
</style>

<a href="{{ route('stok-kasir.tagihan.index') }}" class="td-back">&lsaquo; Kembali ke Daftar Tagihan</a>

<div class="td-head">
    <h1>Detail Tagihan: {{ $tagihan->kode_pembayaran }}</h1>
    <div style="display:flex;gap:8px;align-items:center;">
        <button type="button" class="td-btn-outline" onclick="window.print()">Cetak</button>
        @if (!$isLunas)
            <button type="button" class="td-btn-marun" onclick="bukaModalBayar()">Konfirmasi Pembayaran</button>
        @endif
        <form action="{{ route('stok-kasir.tagihan.cancel', $tagihan) }}" method="POST" style="display:inline;">
            @csrf
            @method('PATCH')
            <button type="submit" class="td-btn-danger">Batalkan Tagihan</button>
        </form>
    </div>
</div>

@if (session('success'))
    <div class="td-alert-ok">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="td-alert-err">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="td-summary">
    <div class="td-metrics">
        <div><span>Status:</span> <span class="td-pill {{ $isLunas ? 'td-pill-ok' : 'td-pill-warn' }}">{{ $tagihan->status_tagihan }}</span></div>
        <div><span>Total:</span> <strong>Rp {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}</strong></div>
        <div><span>Sisa:</span> <strong>Rp {{ number_format($sisa, 0, ',', '.') }}</strong></div>
    </div>
</div>

<div class="td-grid-3">
    <div class="td-card">
        <div class="td-card-head">
            <h2>Rincian Tindakan &amp; Obat</h2>
            <span class="td-pill td-pill-tag">{{ $tagihan->kode_pembayaran }}</span>
        </div>
        <ul class="td-list">
            @forelse ($tagihan->detailTindakan as $item)
                <li>Tindakan #{{ $item->id_layanan }} — {{ $item->jumlah }} x Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</li>
            @empty
                <li style="color:#94A3B8;list-style:none;margin-left:-16px;">Belum ada tindakan.</li>
            @endforelse
            @foreach ($tagihan->detailObat as $item)
                <li>Obat {{ $item->barang->nama_barang ?? ('#' . $item->id_barang) }} — {{ $item->jumlah }} x Rp {{ number_format((float) $item->harga_satuan, 0, ',', '.') }}</li>
            @endforeach
        </ul>
    </div>

    <div class="td-card">
        <div class="td-card-head">
            <h2>QRIS</h2>
            <span class="td-pill td-pill-tag">QRIS</span>
        </div>
        <div style="text-align:center;">
            <div class="td-qr-box">QRIS<br>{{ $tagihan->kode_pembayaran }}</div>
            <div style="font-weight:700;font-size:14px;">Rp {{ number_format($sisa > 0 ? $sisa : (float) $tagihan->total_tagihan, 0, ',', '.') }}</div>
            <div style="font-size:11px;color:#64748B;">a.n. Cherry Pet Clinic Karang Kobar</div>
        </div>
    </div>

    <div class="td-card">
        <div class="td-card-head">
            <h2>Transfer Bank</h2>
            <span class="td-pill td-pill-tag">BCA</span>
        </div>
        <div style="font-size:11px;color:#64748B;">Nomor rekening</div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin:4px 0 8px;">
            <strong id="td-norek" style="font-size:14px;">1234 5678 90</strong>
            <button type="button" class="td-btn-outline" style="padding:4px 9px;font-size:11px;" onclick="salinRek()">Salin</button>
        </div>
        <div style="font-size:11px;color:#64748B;">Atas nama</div>
        <div style="font-weight:600;margin-bottom:6px;">Cherry Pet Clinic Karang Kobar</div>
        <div style="font-size:11px;color:#64748B;">Nominal tagihan</div>
        <div style="font-weight:700;">Rp {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}</div>
    </div>
</div>

<div class="td-grid-2">
    <div class="td-card">
        <div class="td-card-head"><h2>Tambah Tindakan</h2></div>
        <form action="{{ route('stok-kasir.tagihan.tindakan.store', $tagihan) }}" method="POST" class="td-form-stack">
            @csrf
            <div class="td-form-row">
                <input type="number" name="id_layanan" class="td-input" min="1" placeholder="ID layanan" value="{{ old('id_layanan') }}" required>
                <input type="number" name="jumlah" class="td-input" min="1" placeholder="Jumlah" value="{{ old('jumlah', 1) }}" required>
            </div>
            <div class="td-form-row">
                <input type="number" name="harga" class="td-input" step="0.01" min="0" placeholder="Harga" value="{{ old('harga') }}" required>
                <button type="submit" class="td-btn-marun">Tambah Tindakan</button>
            </div>
        </form>
    </div>

    <div class="td-card">
        <div class="td-card-head"><h2>Tambah Obat</h2></div>
        <form action="{{ route('stok-kasir.tagihan.obat.store', $tagihan) }}" method="POST" class="td-form-stack">
            @csrf
            <select name="id_barang" class="td-select" required>
                <option value="">-- Pilih Obat / Barang --</option>
                @foreach ($barangs as $barang)
                    <option value="{{ $barang->id_barang }}">{{ $barang->nama_barang }}</option>
                @endforeach
            </select>
            <div class="td-form-row">
                <input type="number" name="jumlah" class="td-input" min="1" placeholder="Jumlah" value="{{ old('jumlah', 1) }}" required>
                <input type="number" name="harga_satuan" class="td-input" step="0.01" min="0" placeholder="Harga satuan" value="{{ old('harga_satuan') }}" required>
            </div>
            <button type="submit" class="td-btn-marun">Tambah Obat</button>
        </form>
    </div>
</div>

<div class="td-grid-2">
    <div class="td-card">
        <div class="td-card-head"><h2>Input Pembayaran</h2></div>
        <form action="{{ route('stok-kasir.tagihan.pembayaran.store', $tagihan) }}" method="POST" class="td-form-stack">
            @csrf
            <div class="td-form-row">
                <input type="text" name="metode_bayar" class="td-input" placeholder="Metode (tunai, transfer, qris)" value="{{ old('metode_bayar') }}" required>
                <input type="number" name="nominal" class="td-input" step="0.01" min="0.01" placeholder="Nominal" value="{{ old('nominal', $sisa > 0 ? $sisa : '') }}" required>
            </div>
            <button type="submit" class="td-btn-marun">Catat Pembayaran</button>
        </form>
    </div>

    <div class="td-card">
        <div class="td-card-head"><h2>Kirim Struk</h2></div>
        <form action="{{ route('stok-kasir.tagihan.struk.store', $tagihan) }}" method="POST" class="td-form-stack">
            @csrf
            <div class="td-form-row">
                <input type="text" name="kanal" class="td-input" placeholder="Kanal (whatsapp, email, cetak)" value="{{ old('kanal') }}" required>
                <input type="text" name="tujuan" class="td-input" placeholder="Tujuan (no. WA / email / kasir)" value="{{ old('tujuan') }}" required>
            </div>
            <button type="submit" class="td-btn-outline">Kirim Struk</button>
        </form>
    </div>
</div>

<div class="td-card">
    <div class="td-card-head"><h2>Riwayat Pembayaran &amp; Struk</h2></div>
    <ul class="td-list">
        @forelse ($tagihan->pembayaran as $bayar)
            <li>Bayar {{ $bayar->metode }} ({{ $bayar->no_transaksi }}): Rp {{ number_format((float) $bayar->nominal, 0, ',', '.') }}</li>
        @empty
            <li style="color:#94A3B8;list-style:none;margin-left:-16px;">Belum ada pembayaran tercatat.</li>
        @endforelse
        @foreach ($tagihan->pengirimanStruk as $struk)
            <li>Struk via {{ $struk->saluran }} ({{ $struk->status_kirim }})</li>
        @endforeach
    </ul>
</div>

<!-- Modal Konfirmasi Pembayaran (submit ke route pembayaran.store asli) -->
<div class="td-modal" id="modal-konfirmasi-bayar">
    <div class="td-modal-card">
        <div class="td-modal-head">
            <h3>Konfirmasi Pembayaran</h3>
            <button type="button" class="td-modal-close" onclick="tutupModalBayar()">&times;</button>
        </div>
        <form action="{{ route('stok-kasir.tagihan.pembayaran.store', $tagihan) }}" method="POST" class="td-form-stack">
            @csrf
            <div style="font-size:12px;color:#475569;">Kode: <strong>{{ $tagihan->kode_pembayaran }}</strong></div>
            <input type="text" name="metode_bayar" class="td-input" value="qris" required>
            <input type="number" name="nominal" class="td-input" step="0.01" min="0.01" value="{{ $sisa > 0 ? $sisa : (float) $tagihan->total_tagihan }}" required>
            <div style="display:grid;grid-template-columns:1fr 1.3fr;gap:8px;margin-top:4px;">
                <button type="button" class="td-btn-outline" onclick="tutupModalBayar()">Batal</button>
                <button type="submit" class="td-btn-marun">Ya, Tandai Lunas</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function salinRek() {
        const text = document.getElementById('td-norek')?.textContent?.trim() || '1234 5678 90';
        navigator.clipboard?.writeText(text);
    }
    function bukaModalBayar() {
        document.getElementById('modal-konfirmasi-bayar')?.classList.add('buka');
    }
    function tutupModalBayar() {
        document.getElementById('modal-konfirmasi-bayar')?.classList.remove('buka');
    }
    document.getElementById('modal-konfirmasi-bayar')?.addEventListener('click', function(e) {
        if (e.target === this) tutupModalBayar();
    });
</script>
@endpush