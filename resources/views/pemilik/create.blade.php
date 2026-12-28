<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pemilik</title>
</head>
<body>
    <h2>Tambah Pemilik Baru</h2>
    <a href="{{ route('pemilik.index') }}">&larr; Kembali ke Daftar</a>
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

    <form action="{{ route('pemilik.store') }}" method="POST">
        @csrf
        <p>
            <label>Nama Pemilik *:</label><br>
            <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik') }}">
        </p>
        <p>
            <label>No. HP *:</label><br>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08123456789">
        </p>
        <p>
            <label>Email (Opsional):</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
        </p>
        <p>
            <label>Alamat (Opsional):</label><br>
            <textarea name="alamat" rows="3">{{ old('alamat') }}</textarea>
        </p>
        <button type="submit">Simpan Pemilik</button>
    </form>
</body>
</html>