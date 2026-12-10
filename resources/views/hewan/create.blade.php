<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Hewan Baru</title>
</head>
<body>
    <h2>Tambah Hewan Baru</h2>
    <a href="{{ route('hewan.index') }}">&larr; Kembali ke Daftar Hewan</a>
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

    @if($pemilik->isEmpty())
        <p style="color: orange;">
            Belum ada data pemilik. <a href="{{ route('pemilik.create') }}">Tambah data pemilik dulu di sini</a> sebelum menambahkan hewan.
        </p>
    @endif

    <form action="{{ route('hewan.store') }}" method="POST">
        @csrf
        <p>
            <label>Pemilik Hewan *:</label><br>
            <select name="id_pemilik">
                <option value="">-- Pilih Pemilik --</option>
                @foreach($pemilik as $p)
                    <option value="{{ $p->id_pemilik }}" {{ old('id_pemilik') == $p->id_pemilik ? 'selected' : '' }}>
                        {{ $p->nama_pemilik }} ({{ $p->no_hp }})
                    </option>
                @endforeach
            </select>
        </p>
        <p>
            <label>No. Rekam Medis *:</label><br>
            <input type="text" name="no_rekam_medis" value="{{ old('no_rekam_medis') }}" placeholder="Contoh: RM-2026-001">
        </p>
        <p>
            <label>Nama Hewan *:</label><br>
            <input type="text" name="nama_hewan" value="{{ old('nama_hewan') }}" placeholder="Contoh: Mochi">
        </p>
        <p>
            <label>Jenis / Spesies *:</label><br>
            <select name="jenis">
                <option value="">-- Pilih Spesies --</option>
                <option value="Kucing" {{ old('jenis') == 'Kucing' ? 'selected' : '' }}>Kucing</option>
                <option value="Anjing" {{ old('jenis') == 'Anjing' ? 'selected' : '' }}>Anjing</option>
                <option value="Kelinci" {{ old('jenis') == 'Kelinci' ? 'selected' : '' }}>Kelinci</option>
                <option value="Burung" {{ old('jenis') == 'Burung' ? 'selected' : '' }}>Burung</option>
                <option value="Lainnya" {{ old('jenis') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </p>
        <p>
            <label>Ras (Opsional):</label><br>
            <input type="text" name="ras" value="{{ old('ras') }}" placeholder="Contoh: Persia">
        </p>
        <p>
            <label>Jenis Kelamin *:</label><br>
            <select name="jenis_kelamin">
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Jantan" {{ old('jenis_kelamin') == 'Jantan' ? 'selected' : '' }}>Jantan</option>
                <option value="Betina" {{ old('jenis_kelamin') == 'Betina' ? 'selected' : '' }}>Betina</option>
            </select>
        </p>
        <p>
            <label>Tanggal Lahir (Opsional):</label><br>
            <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}">
        </p>
        <button type="submit">Simpan Data Hewan</button>
    </form>
</body>
</html>