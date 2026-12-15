<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tagihan {{ $tagihan->kode_tagihan }}</title>
</head>
<body>
    <h1>Detail Tagihan: {{ $tagihan->kode_tagihan }}</h1>
    <p><a href="{{ route('stok-kasir.tagihan.index') }}">Kembali ke Daftar Tagihan</a></p>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <p>
        <strong>Status:</strong> {{ $tagihan->status_tagihan }} |
        <strong>Total:</strong> {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }} |
        <strong>Sisa:</strong> {{ number_format($service->hitungSisaTagihan($tagihan), 0, ',', '.') }}
    </p>

    <form action="{{ route('stok-kasir.tagihan.cancel', $tagihan) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit">Batalkan Tagihan</button>
    </form>

    <h2>Tambah Tindakan</h2>
    <form action="{{ route('stok-kasir.tagihan.tindakan.store', $tagihan) }}" method="POST">
        @csrf
        <input type="number" name="id_layanan" min="1" placeholder="ID layanan" value="{{ old('id_layanan') }}" required>
        <input type="number" name="jumlah" min="1" placeholder="Jumlah" value="{{ old('jumlah', 1) }}" required>
        <input type="number" name="harga" step="0.01" min="0" placeholder="Harga" value="{{ old('harga') }}" required>
        <button type="submit">Tambah Tindakan</button>
    </form>

    <h2>Tambah Obat</h2>
    <form action="{{ route('stok-kasir.tagihan.obat.store', $tagihan) }}" method="POST">
        @csrf
        <select name="id_barang" required>
            <option value="">-- Pilih Obat / Barang --</option>
            @foreach ($barangs as $barang)
                <option value="{{ $barang->id_barang }}">{{ $barang->nama_barang }}</option>
            @endforeach
        </select>
        <input type="number" name="jumlah" min="1" placeholder="Jumlah" value="{{ old('jumlah', 1) }}" required>
        <input type="number" name="harga_satuan" step="0.01" min="0" placeholder="Harga satuan" value="{{ old('harga_satuan') }}" required>
        <button type="submit">Tambah Obat</button>
    </form>

    <h2>Input Pembayaran</h2>
    <form action="{{ route('stok-kasir.tagihan.pembayaran.store', $tagihan) }}" method="POST">
        @csrf
        <input type="text" name="metode_bayar" placeholder="Metode (tunai, transfer, qris)" value="{{ old('metode_bayar') }}" required>
        <input type="number" name="nominal" step="0.01" min="0.01" placeholder="Nominal" value="{{ old('nominal') }}" required>
        <input type="text" name="referensi" placeholder="No. referensi (opsional)" value="{{ old('referensi') }}">
        <button type="submit">Catat Pembayaran</button>
    </form>

    <h2>Kirim Struk</h2>
    <form action="{{ route('stok-kasir.tagihan.struk.store', $tagihan) }}" method="POST">
        @csrf
        <input type="text" name="kanal" placeholder="Kanal (whatsapp, email, cetak)" value="{{ old('kanal') }}" required>
        <input type="text" name="tujuan" placeholder="Tujuan (no. WA / email / kasir)" value="{{ old('tujuan') }}" required>
        <button type="submit">Kirim Struk</button>
    </form>

    <h2>Rincian Tindakan & Obat</h2>
    <ul>
        @foreach ($tagihan->detailTindakan as $item)
            <li>Tindakan #{{ $item->id_layanan }} — {{ $item->jumlah }} x {{ number_format((float) $item->harga, 0, ',', '.') }}</li>
        @endforeach
        @foreach ($tagihan->detailObat as $item)
            <li>Obat {{ $item->barang->nama_barang ?? ('#' . $item->id_barang) }} — {{ $item->jumlah }} x {{ number_format((float) $item->harga_satuan, 0, ',', '.') }}</li>
        @endforeach
    </ul>

    <h2>Riwayat Pembayaran & Struk</h2>
    <ul>
        @foreach ($tagihan->pembayaran as $bayar)
            <li>Bayar {{ $bayar->metode_bayar }}: {{ number_format((float) $bayar->nominal, 0, ',', '.') }}</li>
        @endforeach
        @foreach ($tagihan->pengirimanStruk as $struk)
            <li>Struk via {{ $struk->kanal }} ke {{ $struk->tujuan }} ({{ $struk->status_kirim }})</li>
        @endforeach
    </ul>
</body>
</html>