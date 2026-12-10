<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Hewan</title>
</head>
<body>
    <hr>
    <p>
        Navigasi Modul 2:
        <a href="{{ route('pemilik.index') }}">Data Pemilik</a> |
        <strong>Data Hewan</strong> |
        <a href="{{ route('pendaftaran.index') }}">Pendaftaran</a> |
        <a href="{{ route('antrian.index') }}">Antrean Hari Ini</a>
    </p>
    <hr>

    <h2>Daftar Hewan (Pasien)</h2>
    <a href="{{ route('hewan.create') }}">+ Tambah Hewan Baru</a>
    <br><br>

    @if(session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>No. Rekam Medis</th>
                <th>Nama Hewan</th>
                <th>Jenis & Ras</th>
                <th>Jenis Kelamin</th>
                <th>Tgl Lahir</th>
                <th>Pemilik</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hewan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $item->no_rekam_medis }}</strong></td>
                    <td>{{ $item->nama_hewan }}</td>
                    <td>{{ $item->jenis }} {{ $item->ras ? '(' . $item->ras . ')' : '' }}</td>
                    <td>{{ $item->jenis_kelamin }}</td>
                    <td>{{ $item->tgl_lahir ?? '-' }}</td>
                    <td>{{ $item->pemilik->nama_pemilik ?? '-' }} ({{ $item->pemilik->no_hp ?? '' }})</td>
                    <td>
                        <a href="{{ route('hewan.edit', $item->id_hewan) }}">Edit</a> |
                        <form action="{{ route('hewan.destroy', $item->id_hewan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data hewan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" align="center">Belum ada data hewan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>