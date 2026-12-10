<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pendaftaran</title>
</head>
<body>
    <h2>Edit Pendaftaran: {{ $pendaftaran->kode_reservasi }}</h2>
    <a href="{{ route('pendaftaran.index') }}">&larr; Kembali ke Daftar</a>
    <br><br>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pendaftaran.update', $pendaftaran->id_pendaftaran) }}" method="POST">
        @csrf
        @method('PUT')
        <p>
            <label>Pasien Hewan *:</label><br>
            <select name="id_hewan">
                @foreach($hewan as $h)
                    <option value="{{ $h->id_hewan }}" {{ old('id_hewan', $pendaftaran->id_hewan) == $h->id_hewan ? 'selected' : '' }}>
                        {{ $h->nama_hewan }} ({{ $h->pemilik->nama_pemilik ?? '-' }})
                    </option>
                @endforeach
            </select>
        </p>
        <p>
            <label>Jenis Layanan *:</label><br>
            <select name="id_layanan">
                @foreach($layanan as $l)
                    <option value="{{ $l->id_layanan }}" {{ old('id_layanan', $pendaftaran->id_layanan) == $l->id_layanan ? 'selected' : '' }}>
                        {{ $l->nama_layanan }}
                    </option>
                @endforeach
            </select>
        </p>
        <p>
            <label>Dokter Tujuan *:</label><br>
            <select name="id_dokter">
                @foreach($dokter as $d)
                    <option value="{{ $d->id_dokter }}" {{ old('id_dokter', $pendaftaran->id_dokter) == $d->id_dokter ? 'selected' : '' }}>
                        {{ $d->nama_dokter }}
                    </option>
                @endforeach
            </select>
        </p>
        <p>
            <label>Tanggal Kunjungan *:</label><br>
            <input type="date" name="tgl_kunjungan" value="{{ old('tgl_kunjungan', $pendaftaran->tgl_kunjungan) }}">
        </p>
        <p>
            <label>Jam Kunjungan *:</label><br>
            <input type="time" name="jam_kunjungan" value="{{ old('jam_kunjungan', $pendaftaran->jam_kunjungan) }}">
        </p>
        <p>
            <label>Keluhan:</label><br>
            <textarea name="keluhan" rows="3">{{ old('keluhan', $pendaftaran->keluhan) }}</textarea>
        </p>
        <p>
            <label>Status Pendaftaran *:</label><br>
            <select name="status">
                <option value="Menunggu Verifikasi" {{ old('status', $pendaftaran->status) == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Diterima" {{ old('status', $pendaftaran->status) == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="Ditolak" {{ old('status', $pendaftaran->status) == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="Selesai" {{ old('status', $pendaftaran->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </p>
        <button type="submit">Update Pendaftaran</button>
    </form>
</body>
</html>