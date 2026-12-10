<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pendaftaran</title>
</head>
<body>
    <p>
        Navigasi Modul 2:
        <a href="{{ route('pemilik.index') }}">Data Pemilik</a> |
        <a href="{{ route('hewan.index') }}">Data Hewan</a> |
        <strong>Pendaftaran</strong> |
        <a href="{{ route('antrian.index') }}">Antrean Hari Ini</a>
    </p>
    <hr>

    <h2>Manajemen Pendaftaran Pasien</h2>
    <a href="{{ route('pendaftaran.create') }}">+ Daftarkan Pasien (Online / Langsung)</a>
    <br><br>

    <div>
        Filter Tab:
        <a href="{{ route('pendaftaran.index', ['tab' => 'semua']) }}">Semua</a> |
        <a href="{{ route('pendaftaran.index', ['tab' => 'perlu_diterima']) }}">Perlu Diterima</a> |
        <a href="{{ route('pendaftaran.index', ['tab' => 'antrean']) }}">Diterima (Antrean)</a> |
        <a href="{{ route('pendaftaran.index', ['tab' => 'selesai']) }}">Selesai / Ditolak</a>
    </div>
    <br>

    <form method="GET" action="{{ route('pendaftaran.index') }}">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama hewan, pemilik, atau kode...">
        <button type="submit">Cari</button>
        @if($search)
            <a href="{{ route('pendaftaran.index', ['tab' => $tab]) }}">Reset</a>
        @endif
    </form>
    <br>

    @if(session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Kode Reservasi</th>
                <th>Hewan</th>
                <th>Pemilik</th>
                <th>Layanan & Dokter</th>
                <th>Jadwal Kunjungan</th>
                <th>Sumber</th>
                <th>Status & No. Antrean</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftaran as $item)
                <tr>
                    <td><strong>{{ $item->kode_reservasi }}</strong></td>
                    <td>{{ $item->hewan->nama_hewan ?? '-' }} ({{ $item->hewan->jenis ?? '' }})</td>
                    <td>{{ $item->hewan->pemilik->nama_pemilik ?? '-' }}</td>
                    <td>
                        {{ $item->layanan->nama_layanan ?? '-' }}<br>
                        <small>{{ $item->dokter->nama_dokter ?? '-' }}</small>
                    </td>
                    <td>{{ $item->tgl_kunjungan }} ({{ $item->jam_kunjungan }})</td>
                    <td>{{ ucfirst($item->sumber) }}</td>
                    <td>
                        <strong>{{ $item->status }}</strong>
                        @if($item->antrian)
                            <br><span style="color: blue;">No: {{ $item->antrian->nomor_antrean }}</span>
                        @endif
                        @if($item->status === 'Ditolak' && $item->alasan_tolak)
                            <br><small style="color: red;">Alasan: {{ $item->alasan_tolak }}</small>
                        @endif
                    </td>
                    <td>
                        @if($item->status === 'Menunggu Verifikasi')
                            <a href="{{ route('pendaftaran.periksa', $item->id_pendaftaran) }}"><strong>Periksa (Terima/Tolak)</strong></a> |
                        @endif
                        <a href="{{ route('pendaftaran.edit', $item->id_pendaftaran) }}">Edit</a> |
                        <form action="{{ route('pendaftaran.destroy', $item->id_pendaftaran) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus pendaftaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" align="center">Belum ada data pendaftaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>