<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tagihan Kasir</title>
</head>
<body>
    <h1>Daftar Tagihan Kasir</h1>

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

    <h2>Buat Tagihan Baru</h2>
    <form action="{{ route('stok-kasir.tagihan.store') }}" method="POST">
        @csrf
        <input type="text" name="kode_pembayaran" placeholder="Kode pembayaran (misal: INV-001)" value="{{ old('kode_pembayaran') }}" required>

        <select name="id_pemeriksaan" required>
            <option value="">-- Pilih Pemeriksaan --</option>
            @foreach ($pemeriksaans as $pemeriksaan)
                <option value="{{ $pemeriksaan->id_pemeriksaan }}" @selected(old('id_pemeriksaan') == $pemeriksaan->id_pemeriksaan)>
                    #{{ $pemeriksaan->id_pemeriksaan }}
                    @if (!empty($pemeriksaan->nama_hewan))
                        - {{ $pemeriksaan->nama_hewan }}
                    @endif
                    @if (!empty($pemeriksaan->diagnosis))
                        ({{ $pemeriksaan->diagnosis }})
                    @endif
                </option>
            @endforeach
        </select>

        <button type="submit">Buat Tagihan</button>
    </form>

    <h2>Riwayat Tagihan</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Total</th>
                <th>Sisa</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tagihans as $tagihan)
                <tr>
                    <td>{{ $tagihan->kode_pembayaran }}</td>
                    <td>{{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}</td>
                    <td>{{ number_format($service->hitungSisaTagihan($tagihan), 0, ',', '.') }}</td>
                    <td>{{ $tagihan->status_tagihan }}</td>
                    <td>
                        <a href="{{ route('stok-kasir.tagihan.show', $tagihan) }}">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data tagihan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>