<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pendaftaran</title>
</head>
<body>
    <h2>Formulir Pendaftaran Kunjungan</h2>
    <a href="{{ route('pendaftaran.index') }}">&larr; Kembali ke Daftar Pendaftaran</a>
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

    <form action="{{ route('pendaftaran.store') }}" method="POST">
        @csrf
        <p>
            <label>Jalur Pendaftaran *:</label><br>
            <select name="sumber">
                <option value="online" {{ old('sumber') == 'online' ? 'selected' : '' }}>Online (Perlu Verifikasi Admin)</option>
                <option value="langsung" {{ old('sumber') == 'langsung' ? 'selected' : '' }}>Langsung / Walk-In (Otomatis Dapat Nomor Antrean)</option>
            </select>
        </p>
        <p>
            <label>Pasien Hewan *:</label><br>
            <select name="id_hewan">
                <option value="">-- Pilih Hewan & Pemilik --</option>
                @foreach($hewan as $h)
                    <option value="{{ $h->id_hewan }}" {{ old('id_hewan') == $h->id_hewan ? 'selected' : '' }}>
                        [{{ $h->no_rekam_medis }}] {{ $h->nama_hewan }} - Pemilik: {{ $h->pemilik->nama_pemilik ?? '-' }}
                    </option>
                @endforeach
            </select>
        </p>
        <p>
            <label>Jenis Layanan *:</label><br>
            <select name="id_layanan">
                <option value="">-- Pilih Layanan --</option>
                @foreach($layanan as $l)
                    <option value="{{ $l->id_layanan }}" {{ old('id_layanan') == $l->id_layanan ? 'selected' : '' }}>
                        {{ $l->nama_layanan }} (Rp {{ number_format($l->harga, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </p>
        <p>
            <label>Dokter Tujuan *:</label><br>
            <select name="id_dokter">
                <option value="">-- Pilih Dokter --</option>
                @foreach($dokter as $d)
                    <option value="{{ $d->id_dokter }}" {{ old('id_dokter') == $d->id_dokter ? 'selected' : '' }}>
                        {{ $d->nama_dokter }} ({{ $d->spesialisasi }})
                    </option>
                @endforeach
            </select>
        </p>
        <p>
            <label>Tanggal Kunjungan *:</label><br>
            <input type="date" name="tgl_kunjungan" value="{{ old('tgl_kunjungan', date('Y-m-d')) }}">
        </p>
        <p>
            <label>Jam Kunjungan *:</label><br>
            <input type="time" name="jam_kunjungan" value="{{ old('jam_kunjungan', '09:00') }}">
        </p>
        <p>
            <label>Keluhan Singkat (Opsional):</label><br>
            <textarea name="keluhan" rows="3" placeholder="Contoh: Tidak mau makan sejak 2 hari">{{ old('keluhan') }}</textarea>
        </p>
        <button type="submit">Simpan Pendaftaran</button>
    </form>
</body>
</html>