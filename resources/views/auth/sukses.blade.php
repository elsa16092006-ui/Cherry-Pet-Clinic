@extends('layouts.auth')

@section('judul', 'Berhasil - Cherry Pet Clinic')

@section('isi')
<div class="auth-card" style="text-align: center;">
    <!-- Ikon centang dengan lingkaran background -->
    <div style="width: 80px; height: 80px; background: #E8F5E9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2E7D32" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
    </div>

    <h1 class="auth-judul">Kata sandi berhasil diubah</h1>
    <p class="auth-subjudul">Silakan masuk dengan kata sandi baru Anda.</p>

    <a href="{{ route('login') }}" class="tombol-masuk" style="display: block; text-align: center; text-decoration: none; margin-top: 10px;">Masuk Sekarang</a>
</div>
@endsection