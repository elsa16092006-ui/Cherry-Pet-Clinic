<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pemilik Hewan</title>
</head>
<body>
    <p>
        Navigasi Modul 2:
        <strong>Data Pemilik</strong> |
        <a href="{{ route('hewan.index') }}">Data Hewan</a> |
        <a href="{{ route('pendaftaran.index') }}">Pendaftaran</a> |
        <a href="{{ route('antrian.index') }}">Antrean Hari Ini</a>
    </p>
    <hr>
    <h2>Daftar Pemilik Hewan</h2>
    <a href="{{ route('pemilik.create') }}">+ Tambah Pemilik Baru</a>
    <br><br>

    @if(session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pemilik</th>
                <th>No. HP</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pemilik as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama_pemilik }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>{{ $item->email ?? '-' }}</td>
                    <td>{{ $item->alamat ?? '-' }}</td>
                    <td>
                        <a href="{{ route('pemilik.edit', $item->id_pemilik) }}">Edit</a> |
                        <form action="{{ route('pemilik.destroy', $item->id_pemilik) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pemilik ini? Semua data hewan miliknya juga akan terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" align="center">Belum ada data pemilik.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>