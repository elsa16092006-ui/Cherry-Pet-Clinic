<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>E-Receipt #{{ $tagihan->kode_pembayaran ?: $tagihan->id_tagihan }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 32px auto; padding: 24px; border: 1px solid #e5e7eb; border-radius: 12px; color: #2E2A33; }
        .row { display: flex; justify-content: space-between; margin: 10px 0; font-size: 14px; }
        .btn { margin-top: 20px; width: 100%; padding: 11px; background: #B8475A; color: #fff; border: 0; border-radius: 10px; font-weight: 600; cursor: pointer; }
        @media print { .btn { display: none; } }
    </style>
</head>
<body>
    <h2 style="margin:0 0 4px;">Cherry Pet Clinic</h2>
    <p style="margin:0 0 16px;color:#6E6670;font-size:13px;">E-Receipt Pembayaran</p>
    <hr>
    <div class="row"><span>Invoice</span><strong>#{{ $tagihan->kode_pembayaran ?: $tagihan->id_tagihan }}</strong></div>
    <div class="row"><span>Metode</span><strong>{{ strtoupper(str_replace('_', ' ', $pembayaran->metode_pembayaran ?? $pembayaran->metode ?? 'qris')) }}</strong></div>
    <div class="row"><span>Total</span><strong>Rp {{ number_format((float) ($pembayaran->jumlah_bayar ?? $pembayaran->total_bayar ?? $tagihan->total_tagihan ?? 0), 0, ',', '.') }}</strong></div>
    <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
</body>
</html>