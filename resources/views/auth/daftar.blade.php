@extends('layouts.auth')

@section('judul', 'Daftar Akun - Cherry Pet Clinic')

@section('isi')
<div class="auth-card">
    <h1 class="auth-judul">Daftar Akun Baru</h1>
    <p class="auth-subjudul">Isi informasi Anda di bawah ini</p>

    <form method="POST" action="{{ route('daftar.proses') }}">
        @csrf

        <div class="form-grup">
            <label class="form-label" for="nama_klinik">Nama Klinik</label>
            <input
                type="text"
                id="nama_klinik"
                name="nama_klinik"
                class="form-input"
                placeholder="Contoh: Cherry Pet Clinic Karang Kobar"
                value="{{ old('nama_klinik') }}"
                required
            >
        </div>

        <div class="form-grup">
            <label class="form-label" for="nama_staff">Nama Lengkap</label>
            <input
                type="text"
                id="nama_staff"
                name="nama_staff"
                class="form-input"
                placeholder="Contoh: Abigail"
                value="{{ old('nama_staff') }}"
                required
            >
        </div>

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
            <label class="form-label" for="no_hp">Nomor Handphone</label>
            <input
                type="tel"
                id="no_hp"
                name="no_hp"
                class="form-input"
                placeholder="Contoh: 08XXXXXXXXXX"
                value="{{ old('no_hp') }}"
                required
            >
        </div>

        <div class="form-grup">
            <label class="form-label" for="password">Password</label>
            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input"
                    placeholder="Masukkan Password"
                    required
                >
                <button type="button" class="password-toggle" onclick="togglePassword('password', 'ikon-mata-1', 'ikon-mata-coret-1')" aria-label="Tampilkan password">
                    <svg id="ikon-mata-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg id="ikon-mata-coret-1" class="tersembunyi" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                        <line x1="2" x2="22" y1="2" y2="22"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="form-grup">
            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
            <div class="password-wrapper">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-input"
                    placeholder="Masukkan Ulang Password"
                    required
                >
                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', 'ikon-mata-2', 'ikon-mata-coret-2')" aria-label="Tampilkan konfirmasi password">
                    <svg id="ikon-mata-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg id="ikon-mata-coret-2" class="tersembunyi" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                        <line x1="2" x2="22" y1="2" y2="22"/>
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" class="tombol-masuk">Daftar Sekarang</button>

        <div class="link-daftar">
            Sudah Punya Akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function togglePassword(inputId, ikonMataId, ikonMataCoretId) {
        const input = document.getElementById(inputId);
        const mata = document.getElementById(ikonMataId);
        const mataCoret = document.getElementById(ikonMataCoretId);
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        mata.classList.toggle('tersembunyi', tampil);
        mataCoret.classList.toggle('tersembunyi', !tampil);
    }
</script>
@endpush
@endsection