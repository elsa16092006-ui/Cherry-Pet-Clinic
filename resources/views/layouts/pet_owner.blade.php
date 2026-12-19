<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cherry Pet Clinic')</title>
    
    <!-- Font Poppins, CSS Lokal, & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/cherry.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <nav class="po-navbar">
        <a href="/" class="po-brand">
            <i class="fa-solid fa-paw"></i> Cherry Pet Clinic
        </a>
        <div class="po-nav-links">
            <a href="/">BERANDA</a>
            <a href="#">LAYANAN</a>
            <a href="#">JADWAL DOKTER</a>
            <a href="#">KONTAK</a>
            <a href="/kontrol-ulang/cek" class="active">KONTROL ULANG</a>
            <a href="#" class="btn-login"><i class="fa-solid fa-lock"></i> LOGIN ADMIN</a>
        </div>
    </nav>
    <div style="padding: 40px;">
        @yield('content')
    </div>
</body>
</html>