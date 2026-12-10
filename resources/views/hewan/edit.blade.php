<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Hewan</title>
</head>
<body>
    <h2>Edit Hewan: {{ $hewan->nama_hewan }}</h2>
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

    <form action="{{ route('hewan.update', $hewan->id_hewan) }}" method="POST">
        @csrf
        @method('PUT')
        <p>
            <label>Pemilik Hewan *:</label><br>
            <select name="id_pemilik">
                <option value="">-- Pilih Pemilik --</option>
                @foreach($pemilik as $p)
                    <option value="{{ $p->id_pemilik }}" {{ old('id_pemilik', $hewan->id_pemilik) == $p->id_pemilik ? 'selected' : '' }}>
                        {{ $p->nama_pemilik }} ({{ $p->no_hp }})
                    </option>
                @endforeach
            </select>
        </p>
        <p>
            <label>No. Rekam Medis *:</label><br>
            <input type="text" name="no_rekam_medis" value="{{ old('no_rekam_medis', $hewan->no_rekam_medis) }}">
        </p>
        <p>
            <label>Nama Hewan *:</label><br>
            <input type="text" name="nama_hewan" value="{{ old('nama_hewan', $hewan->nama_hewan) }}">
        </p>
        <p>
            <label>Jenis / Spesies *:</label><br>
            <select name="jenis">
                <option value="Kucing" {{ old('jenis', $hewan->jenis) == 'Kucing' ? 'selected' : '' }}>Kucing</option>
                <option value="Anjing" {{ old('jenis', $hewan->jenis) == 'Anjing' ? 'selected' : '' }}>Anjing</option>
                <option value="Kelinci" {{ old('jenis', $hewan->jenis) == 'Kelinci' ? 'selected' : '' }}>Kelinci</option>
                <option value="Burung" {{ old('jenis', $hewan->jenis) == 'Burung' ? 'selected' : '' }}>Burung</option>
                <option value="Lainnya" {{ old('jenis', $hewan->jenis) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </p>
        <p>
            <label>Ras (Opsional):</label><br>
            <input type="text" name="ras" value="{{ old('ras', $hewan->ras) }}">
        </p>
        <p>
            <label>Jenis Kelamin *:</label><br>
            <select name="jenis_kelamin">
                <option value="Jantan" {{ old('jenis_kelamin', $hewan->jenis_kelamin) == 'Jantan' ? 'selected' : '' }}>Jantan</option>
                <option value="Betina" {{ old('jenis_kelamin', $hewan->jenis_kelamin) == 'Betina' ? 'selected' : '' }}>Betina</option>
            </select>
        </p>
        <p>
            <label>Tanggal Lahir (Opsional):</label><br>
            <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir', $hewan->tgl_lahir) }}">
        </p>
        <button type="submit">Update Data Hewan</button>
    </form>
</body>
</html>