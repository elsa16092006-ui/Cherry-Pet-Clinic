<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Stok Barang</title>
</head>
<body>
    <h1>Manajemen Stok Barang</h1>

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

    <h2>Tambah Barang</h2>
    <form action="{{ route('stok-kasir.barang.store') }}" method="POST">
        @csrf
        <input type="text" name="kode_barang" placeholder="Kode barang" value="{{ old('kode_barang') }}" required>
        <input type="text" name="nama_barang" placeholder="Nama barang" value="{{ old('nama_barang') }}" required>
        <input type="text" name="satuan" placeholder="Satuan (pcs, botol, box)" value="{{ old('satuan') }}" required>
        <input type="number" name="harga_jual" step="0.01" min="0" placeholder="Harga jual" value="{{ old('harga_jual') }}" required>
        <input type="number" name="stok_saat_ini" min="0" placeholder="Stok awal" value="{{ old('stok_saat_ini', 0) }}" required>
        <input type="number" name="batas_minimum" min="0" placeholder="Batas minimum" value="{{ old('batas_minimum', 5) }}" required>
        <button type="submit">Simpan</button>
    </form>

    <h2>Daftar Barang</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Satuan</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Status Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barangs as $barang)
                <tr>
                    <td>{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->satuan }}</td>
                    <td>{{ number_format((float) $barang->harga_jual, 0, ',', '.') }}</td>
                    <td>{{ $barang->stok_saat_ini }}</td>
                    <td>{{ $service->isStokMenipis($barang) ? 'Stok Menipis' : 'Aman' }}</td>
                    <td>
                        <form action="{{ route('stok-kasir.barang.destroy', $barang) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>