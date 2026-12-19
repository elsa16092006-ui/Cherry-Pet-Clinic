<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Cherry Pet Clinic')</title>
    
    <!-- Font Poppins, CSS Lokal, & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/cherry.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <i class="fa-solid fa-paw"></i> Cherry Pet Clinic
            </div>
            <nav class="sidebar-menu">
                <a href="#"><i class="fa-solid fa-table-cells-large"></i> Beranda</a>
                <a href="#"><i class="fa-solid fa-file-lines"></i> Pendaftaran</a>
                <a href="#"><i class="fa-solid fa-credit-card"></i> Pembayaran</a>
                <a href="#"><i class="fa-solid fa-circle-plus"></i> Stok Obat & Alat</a>
                <a href="#" class="active"><i class="fa-solid fa-calendar-days"></i> Kontrol Ulang</a>
            </nav>
            <a href="#" class="sidebar-logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </aside>

        <!-- Main Content -->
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
</body>
</html>