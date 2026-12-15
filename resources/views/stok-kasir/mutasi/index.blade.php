<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mutasi Stok Barang</title>
</head>
<body>
    <h1>Mutasi Stok Barang</h1>

    @include('stok-kasir.partials.nav')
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

    <h2>Catat Mutasi Stok</h2>
    <form action="{{ route('stok-kasir.mutasi.store') }}" method="POST">
        @csrf
        <select name="id_barang" required>
            <option value="">-- Pilih Barang --</option>
            @foreach ($barangs as $barang)
                <option value="{{ $barang->id_barang }}" @selected(old('id_barang') == $barang->id_barang)>
                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok_saat_ini }})
                </option>
            @endforeach
        </select>

        <select name="tipe" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="masuk" @selected(old('tipe') === 'masuk')>Masuk</option>
            <option value="keluar" @selected(old('tipe') === 'keluar')>Keluar</option>
            <option value="penyesuaian" @selected(old('tipe') === 'penyesuaian')>Penyesuaian</option>
        </select>

        <input type="number" name="jumlah" min="1" placeholder="Jumlah" value="{{ old('jumlah') }}" required>
        <input type="text" name="ref_tipe" placeholder="Tipe ref (opsional, misal: manual)" value="{{ old('ref_tipe') }}">
        <input type="text" name="ref_id" placeholder="ID ref (opsional)" value="{{ old('ref_id') }}">
        <button type="submit">Simpan Mutasi</button>
    </form>

    <h2>Riwayat Mutasi</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Saldo Sesudah</th>
                <th>Referensi</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mutasis as $mutasi)
                <tr>
                    <td>{{ $mutasi->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $mutasi->tipe }}</td>
                    <td>{{ $mutasi->jumlah }}</td>
                    <td>{{ $mutasi->saldo_akhir }}</td>
                    <td>
                        {{ $mutasi->ref_tipe ?? '-' }}
                        @if (!empty($mutasi->ref_id))
                            (#{{ $mutasi->ref_id }})
                        @endif
                    </td>
                    <td>{{ $mutasi->waktu ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada riwayat mutasi stok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>