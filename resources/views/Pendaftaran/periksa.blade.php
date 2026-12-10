<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Periksa Pendaftaran</title>
</head>
<body>
    <h2>Periksa Pendaftaran: {{ $pendaftaran->kode_reservasi }}</h2>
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

    <fieldset>
        <legend><strong>Informasi Pemilik & Hewan</strong></legend>
        <p>Pemilik: <strong>{{ $pendaftaran->hewan->pemilik->nama_pemilik ?? '-' }}</strong> ({{ $pendaftaran->hewan->pemilik->no_hp ?? '-' }})</p>
        <p>Alamat: {{ $pendaftaran->hewan->pemilik->alamat ?? '-' }}</p>
        <p>Hewan: <strong>{{ $pendaftaran->hewan->nama_hewan ?? '-' }}</strong> ({{ $pendaftaran->hewan->jenis ?? '' }} - {{ $pendaftaran->hewan->ras ?? '-' }}, {{ $pendaftaran->hewan->jenis_kelamin ?? '' }})</p>
    </fieldset>
    <br>

    <form action="{{ route('pendaftaran.terima', $pendaftaran->id_pendaftaran) }}" method="POST">
        @csrf
        <fieldset>
            <legend><strong>Koreksi & Terima Pendaftaran</strong></legend>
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
            <button type="submit" style="background: green; color: white; padding: 8px 14px;">Terima &amp; Beri Nomor Antrean</button>
        </fieldset>
    </form>
    <br>

    <form action="{{ route('pendaftaran.tolak', $pendaftaran->id_pendaftaran) }}" method="POST">
        @csrf
        <fieldset>
            <legend><strong>Tolak Pendaftaran</strong></legend>
            <p>
                <label>Alasan Penolakan *:</label><br>
                <select name="alasan_tolak">
                    <option value="">-- Pilih Alasan Penolakan --</option>
                    <option value="Dokter tidak praktik pada tanggal ini">Dokter tidak praktik pada tanggal ini</option>
                    <option value="Jadwal hari itu sudah penuh">Jadwal hari itu sudah penuh</option>
                    <option value="Data tidak lengkap atau tidak sesuai">Data tidak lengkap atau tidak sesuai</option>
                </select>
            </p>
            <button type="submit" style="background: red; color: white; padding: 8px 14px;">Tolak Pendaftaran</button>
        </fieldset>
    </form>
</body>
</html>