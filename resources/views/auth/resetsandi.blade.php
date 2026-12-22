@extends('layouts.auth')

@section('judul', 'Reset Kata Sandi - Cherry Pet Clinic')

@section('isi')
<div class="auth-card">
    <h1 class="auth-judul">Reset kata sandi</h1>
    <p class="auth-subjudul">Buat kata sandi baru untuk akun Anda.</p>

    @if ($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('reset.sandi.proses') }}">
        @csrf

        <!-- Kata sandi baru -->
        <div class="form-grup">
            <label class="form-label" for="password">Kata sandi baru</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input has-left has-right"
                    placeholder="Masukkan Kata Sandi"
                    required
                >
                <button type="button" class="password-toggle" onclick="togglePassword('password', 'ikon-mata-1', 'ikon-mata-coret-1')" aria-label="Tampilkan kata sandi">
                    <svg id="ikon-mata-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg id="ikon-mata-coret-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                </button>
            </div>
        </div>

        <!-- Ulangi kata sandi baru -->
        <div class="form-grup">
            <label class="form-label" for="password_confirmation">Ulangi kata sandi baru</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-input has-left has-right"
                    placeholder="Masukkan Kata Sandi"
                    required
                >
                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', 'ikon-mata-2', 'ikon-mata-coret-2')" aria-label="Tampilkan kata sandi">
                    <svg id="ikon-mata-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg id="ikon-mata-coret-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                </button>
            </div>
        </div>

        <button type="submit" class="tombol-masuk">Simpan Kata Sandi</button>
    </form>
</div>

<style>
    input::-ms-reveal,
    input::-ms-clear {
        display: none;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('ikon-mata-coret-1').style.setProperty('display', 'none', 'important');
        document.getElementById('ikon-mata-coret-2').style.setProperty('display', 'none', 'important');
    });

    function togglePassword(inputId, ikonMataId, ikonMataCoretId) {
        const input = document.getElementById(inputId);
        const mata = document.getElementById(ikonMataId);
        const mataCoret = document.getElementById(ikonMataCoretId);
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        mata.style.setProperty('display', tampil ? 'none' : 'block', 'important');
        mataCoret.style.setProperty('display', tampil ? 'block' : 'none', 'important');
    }
</script>
@endsection