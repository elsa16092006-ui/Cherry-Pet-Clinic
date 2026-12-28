<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pemilik</title>
</head>
<body>
    <h2>Edit Pemilik: {{ $pemilik->nama_pemilik }}</h2>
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

    <form action="{{ route('pemilik.update', $pemilik->id_pemilik) }}" method="POST">
        @csrf
        @method('PUT')
        <p>
            <label>Nama Pemilik *:</label><br>
            <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $pemilik->nama_pemilik) }}">
        </p>
        <p>
            <label>No. HP *:</label><br>
            <input type="text" name="no_hp" value="{{ old('no_hp', $pemilik->no_hp) }}">
        </p>
        <p>
            <label>Email (Opsional):</label><br>
            <input type="email" name="email" value="{{ old('email', $pemilik->email) }}">
        </p>
        <p>
            <label>Alamat (Opsional):</label><br>
            <textarea name="alamat" rows="3">{{ old('alamat', $pemilik->alamat) }}</textarea>
        </p>
        <button type="submit">Update Pemilik</button>
    </form>
</body>
</html>