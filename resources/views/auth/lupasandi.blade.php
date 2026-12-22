@extends('layouts.auth')

@section('judul', 'Lupa Kata Sandi - Cherry Pet Clinic')

@section('isi')
<div class="auth-card">
    <h1 class="auth-judul">Lupa Kata Sandi?</h1>
    <p class="auth-subjudul">Masukkan email admin klinik Anda untuk mereset kata sandi.</p>

    <form method="POST" action="{{ route('lupa.sandi.proses') }}">
        @csrf

        <div class="form-grup">
            <label class="form-label" for="email">Email Admin Klinik</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input"
                placeholder="email@cherrypetclinic.com"
                value="{{ old('email') }}"
                required
            >
        </div>

        <button type="submit" class="tombol-masuk">Kirim Kode Verifikasi</button>

        <div class="link-daftar">
            Ingat Kata Sandi? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </form>
</div>
@endsection