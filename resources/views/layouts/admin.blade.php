<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Cherry Pet Clinic')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/cherry.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <!-- Info User yang Login (Sesuai Design Figma) -->
            <div class="sidebar-user">
                <div class="user-avatar">
                    <i data-lucide="user"></i>
                </div>
                <div class="user-info">
                    <span class="user-role">Staff / Admin</span>
                    <span class="user-name">Admin Karang kobar</span>
                </div>
            </div>

            <!-- Garis Pemisah -->
            <div class="sidebar-divider"></div>

            <!-- Menu -->
            <nav class="sidebar-menu">
                <a href="#"><i data-lucide="layout-dashboard"></i> Beranda</a>
                <a href="#"><i data-lucide="file-text"></i> Pendaftaran</a>
                <a href="#"><i data-lucide="credit-card"></i> Pembayaran</a>
                <a href="#"><i data-lucide="circle-plus"></i> Stok Obat & Alkes</a>
                <a href="#" class="active"><i data-lucide="calendar-days"></i> Kontrol Ulang</a>
            </nav>
            <a href="#" class="sidebar-logout"><i data-lucide="log-out"></i> Keluar</a>
        </aside>
        <main class="main-content">
            <header class="top-header">
                <h1>CHERRY PET CLINIC KARANG KOBAR</h1>
                <p>Jl. Karang Kobar, Glempang, Bancarkembar, Kec. Purwokerto Utara, Kabupaten Banyumas</p>
            </header>
            <div class="content-body">
                @yield('content')
            </div>
        </main>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>