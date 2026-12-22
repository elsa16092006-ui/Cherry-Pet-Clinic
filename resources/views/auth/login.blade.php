@extends('layouts.auth')

@section('judul', 'Login - Cherry Pet Clinic')

@section('isi')
<div class="auth-card">
    <h1 class="auth-judul">Selamat Datang</h1>
    <p class="auth-subjudul">Isi informasi Anda di bawah ini</p>

    <p class="auth-info">Gunakan akun admin klinik.</p>
    @if ($errors->any())
    <div style="background: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
        {{ $errors->first('email') }}
    </div>
@endif

    <form method="POST" action="{{ route('login.proses') }}">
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

        <div class="form-grup">
            <label class="form-label" for="password">Kata Sandi</label>
            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input"
                    placeholder="Masukkan Kata Sandi"
                    required
                >
                <button type="button" class="password-toggle" onclick="togglePassword()" aria-label="Tampilkan kata sandi">
                    <!-- ikon mata (pas password tersembunyi) -->
                    <svg id="ikon-mata" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <!-- ikon mata dicoret (pas password keliatan) -->
                    <svg id="ikon-mata-coret" class="tersembunyi" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                        <line x1="2" x2="22" y1="2" y2="22"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="lupa-sandi">
            <a href="{{ route('lupa.sandi') }}">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="tombol-masuk">Masuk</button>

        <div class="link-daftar">
            Belum Punya Akun? <a href="{{ route('daftar') }}">Daftar</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const mata = document.getElementById('ikon-mata');
        const mataCoret = document.getElementById('ikon-mata-coret');
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';

        mata.classList.toggle('tersembunyi', tampil);
        mataCoret.classList.toggle('tersembunyi', !tampil);
    }
</script>
@endpush
@endsection