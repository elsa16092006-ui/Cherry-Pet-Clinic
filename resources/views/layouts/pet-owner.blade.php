<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cherry Pet Clinic')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/cherry.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <nav class="po-navbar">
        <a href="/" class="po-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Cherry Pet Clinic" class="brand-logo">
            <span>Cherry Pet Clinic</span>
        </a>
        <div class="po-nav-links">
            <a href="/">BERANDA</a>
            <a href="#">LAYANAN</a>
            <a href="#">JADWAL DOKTER</a>
            <a href="#">KONTAK</a>
            <a href="/kontrol-ulang/cek" class="active">KONTROL ULANG</a>
            <a href="#" class="btn-login"><i data-lucide="lock"></i> LOGIN ADMIN</a>
        </div>
    </nav>
    <div style="padding: 40px;">
        @yield('content')
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>