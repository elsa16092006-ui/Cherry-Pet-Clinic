<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Antrean</title>
</head>
<body>
    <p>
        Navigasi Modul 2:
        <a href="{{ route('pemilik.index') }}">Data Pemilik</a> |
        <a href="{{ route('hewan.index') }}">Data Hewan</a> |
        <a href="{{ route('pendaftaran.index') }}">Pendaftaran</a> |
        <strong>Antrean Hari Ini</strong>
    </p>
    <hr>

    <h2>Daftar Antrean Klinik</h2>

    @if(session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No. Antrean</th>
                <th>Tanggal</th>
                <th>Hewan</th>
                <th>Pemilik</th>
                <th>Layanan</th>
                <th>Dokter</th>
                <th>Status Antrean</th>
                <th>Ubah Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($antrian as $item)
                <tr>
                    <td><strong>{{ $item->nomor_antrean }}</strong></td>
                    <td>{{ $item->pendaftaran->tgl_kunjungan ?? '-' }}</td>
                    <td>{{ $item->pendaftaran->hewan->nama_hewan ?? '-' }} ({{ $item->pendaftaran->hewan->jenis ?? '' }})</td>
                    <td>{{ $item->pendaftaran->hewan->pemilik->nama_pemilik ?? '-' }}</td>
                    <td>{{ $item->pendaftaran->layanan->nama_layanan ?? '-' }}</td>
                    <td>{{ $item->pendaftaran->dokter->nama_dokter ?? '-' }}</td>
                    <td><strong>{{ $item->status_antrean }}</strong></td>
                    <td>
                        <form action="{{ route('antrian.updateStatus', $item->id_antrean) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <select name="status_antrean" onchange="this.form.submit()">
                                <option value="Menunggu" {{ $item->status_antrean == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="Dalam pemeriksaan" {{ $item->status_antrean == 'Dalam pemeriksaan' ? 'selected' : '' }}>Dalam pemeriksaan</option>
                                <option value="Selesai" {{ $item->status_antrean == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" align="center">Belum ada antrean aktif.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>