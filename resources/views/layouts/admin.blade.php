<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Dashboard - Cherry Pet Clinic')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #F6F7F9; color: #2F3B52; }
        .admin-wrapper { display: flex; min-height: 100vh; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px; background: #A64B59; color: #fff;
            display: flex; flex-direction: column; padding: 24px 0; flex-shrink: 0;
        }
        .sidebar-profil { display: flex; align-items: center; gap: 12px; padding: 0 24px 20px; border-bottom: 1px solid rgba(255,255,255,.2); }
        .sidebar-avatar { width: 44px; height: 44px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #A64B59; flex-shrink: 0; }
        .sidebar-profil .role { font-size: 12px; opacity: .85; }
        .sidebar-profil .nama { font-size: 14px; font-weight: 600; }
        .sidebar-menu { list-style: none; padding: 16px 12px; flex: 1; }
        .sidebar-menu li { margin-bottom: 4px; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 12px; padding: 12px 16px;
            color: #fff; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 500;
            transition: background .2s;
        }
        .sidebar-menu a:hover { background: rgba(255,255,255,.12); }
        .sidebar-menu a.aktif { background: #fff; color: #A64B59; font-weight: 600; }
        .sidebar-menu svg { width: 20px; height: 20px; flex-shrink: 0; }
        .sidebar-keluar { padding: 16px 24px; border-top: 1px solid rgba(255,255,255,.2); }
        .btn-keluar {
            background: none; border: none; color: #fff; font-size: 14px; font-weight: 500;
            cursor: pointer; display: flex; align-items: center; gap: 12px;
            font-family: 'Poppins', sans-serif; padding: 0; transition: opacity .2s;
        }
        .btn-keluar:hover { opacity: .85; }
        .btn-keluar svg { width: 20px; height: 20px; }

        /* ===== MAIN ===== */
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: #fff; padding: 18px 32px; border-bottom: 1px solid #CBD6EA; flex-shrink: 0; }
        .topbar h2 { font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #2F3B52; }
        .topbar p { font-size: 13px; color: #667388; margin-top: 2px; }
        .content { padding: 28px 32px; flex: 1; }

        /* ===== MODAL LOGOUT ===== */
        .modal-overlay {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45);
            z-index: 999; align-items: center; justify-content: center;
        }
        .modal-overlay.aktif { display: flex; }
        .modal-box {
            background: #fff; border-radius: 14px; padding: 28px 32px;
            width: 100%; max-width: 420px; box-shadow: 0 10px 40px rgba(0,0,0,.2);
        }
        .modal-box h3 { font-size: 18px; font-weight: 700; color: #2F3B52; margin-bottom: 10px; }
        .modal-box p { font-size: 14px; color: #667388; margin-bottom: 24px; line-height: 1.5; }
        .modal-aksi { display: flex; gap: 12px; }
        .modal-aksi button, .modal-aksi form { flex: 1; }
        .modal-aksi button, .modal-aksi form button {
            width: 100%; padding: 12px; border-radius: 10px; font-size: 14px; font-weight: 600;
            cursor: pointer; font-family: 'Poppins', sans-serif; transition: all .2s;
        }
        .btn-batal {
            background: #fff; border: 1px solid #A64B59; color: #A64B59;
        }
        .btn-batal:hover { background: #FAEEF0; }
        .btn-logout {
            background: #A64B59; border: 1px solid #A64B59; color: #fff;
        }
        .btn-logout:hover { background: #9E2A3B; }

        /* =========================================
   CSS KONTROL ULANG - ADMIN LAYOUT
   (Ditambahkan oleh tim backend)
   ========================================= */

:root {
    --primary: #B04A5E;
    --primary-dark: #8a3b4a;
    --tab-active: #4A6FA5;
    --success-bg: #E6F4EA;
    --success-text: #1E4620;
    --danger-bg: #FCE4EC;
    --danger-text: #C62828;
    --text-muted-ctrl: #718096;
    --border-ctrl: #E2E8F0;
}

.page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
.page-header h2 { margin: 12px 0 0; font-size: 28px; font-weight: 700; color: #2F3B52; }
.page-header p { margin: 8px 0 0; font-size: 14px; color: #667388; }

.back-link { display: inline-flex; align-items: center; gap: 6px; color: #667388; text-decoration: none; font-size: 14px; margin-bottom: 12px; }
.back-link:hover { color: var(--primary); }
.back-link svg.lucide { width: 16px; height: 16px; }

.btn-primary { background: var(--primary); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-family: 'Poppins'; font-size: 14px; transition: 0.2s; white-space: nowrap; }
.btn-primary:hover { background: var(--primary-dark); }

.btn-outline { background: white; color: var(--primary); border: 1px solid var(--border-ctrl); padding: 10px 16px; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 600; font-family: 'Poppins'; font-size: 14px; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; }
.btn-outline:hover { border-color: var(--primary); }

.form-input { width: 100%; padding: 12px 16px; border: 1px solid var(--border-ctrl); border-radius: 8px; font-family: 'Poppins'; font-size: 14px; color: #2F3B52; background: white; box-sizing: border-box; transition: 0.2s; }
.form-input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(176, 74, 94, 0.1); }

.badge { padding: 4px 12px; border-radius: 16px; font-size: 12px; font-weight: 500; display: inline-block; white-space: nowrap; line-height: 1.4; }
.badge-success { background: var(--success-bg); color: var(--success-text); }
.badge-gray { background: #F1F5F9; color: #64748B; }
.badge-danger { background: var(--danger-bg); color: var(--danger-text); }

svg.lucide { width: 18px; height: 18px; stroke-width: 2; }
.btn-primary svg.lucide, .btn-hubungi svg.lucide { width: 16px; height: 16px; }
.brand-logo { height: 36px; width: auto; object-fit: contain; border-radius: 8px; flex-shrink: 0; }

.tabs-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
.tabs-row .tabs { margin-bottom: 0; }
.tabs { display: flex; gap: 12px; margin-bottom: 24px; }
.tab-btn { padding: 10px 24px; border: 1px solid var(--border-ctrl); background: white; border-radius: 24px; cursor: pointer; font-weight: 500; color: #667388; font-family: 'Poppins'; font-size: 14px; transition: 0.2s; }
.tab-btn:hover { background: #f8f9fa; }
.tab-btn.active { background: var(--tab-active); color: white; border-color: var(--tab-active); }

.data-table { width: 100%; border-collapse: separate; border-spacing: 0; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid var(--border-ctrl); }
.data-table th { text-align: left; padding: 16px 20px; background: #F8FAFC; color: #667388; font-size: 13px; font-weight: 600; border-bottom: 1px solid var(--border-ctrl); }
.data-table td { padding: 16px 20px; border-bottom: 1px solid var(--border-ctrl); vertical-align: middle; font-size: 14px; }
.data-table tr:last-child td { border-bottom: none; }
.data-table th:nth-child(1), .data-table td:nth-child(1) { width: 220px; }
.data-table th:last-child, .data-table td:last-child { width: 180px; }

.pet-info { display: flex; align-items: center; gap: 12px; }
.pet-avatar { width: 40px; height: 40px; background: #D6E4F0; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #4A6FA5; flex-shrink: 0; }
.pet-avatar svg.lucide { width: 18px; height: 18px; stroke-width: 1.5; }
.pet-info > div:last-child { display: flex; flex-direction: column; gap: 2px; }
.pet-name { font-weight: 600; color: #2F3B52; white-space: nowrap; }
.pet-owner { font-size: 12px; color: #667388; font-weight: 400; white-space: nowrap; }

.btn-hubungi { background: var(--primary); color: white; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; font-family: 'Poppins'; display: inline-flex; align-items: center; gap: 6px; transition: 0.2s; white-space: nowrap; }
.btn-hubungi:hover { background: var(--primary-dark); }
.aksi-group { display: inline-flex; align-items: center; gap: 10px; }
.btn-ubah { background: white; color: #2F3B52; border: 1px solid var(--border-ctrl); padding: 10px 20px; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 600; font-family: 'Poppins'; font-size: 14px; transition: 0.2s; display: inline-block; white-space: nowrap; }
.btn-ubah:hover { border-color: var(--primary); color: var(--primary); }

#tab-hari_ini .data-table td:nth-child(3), #tab-hari_ini .data-table th:nth-child(3) { white-space: nowrap; width: 240px; }
#tab-terlambat .data-table td:nth-child(2), #tab-terlambat .data-table th:nth-child(2) { white-space: nowrap; width: 150px; }
#tab-terlambat .data-table td:nth-child(4), #tab-terlambat .data-table th:nth-child(4) { white-space: nowrap; width: 200px; }
#tab-mendatang .data-table td:nth-child(2), #tab-mendatang .data-table th:nth-child(2) { white-space: nowrap; width: 175px; }
#tab-mendatang .data-table td:nth-child(4), #tab-mendatang .data-table th:nth-child(4) { white-space: nowrap; width: 210px; }

.pengingat-item { display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; background: #F8FAFC; border-radius: 8px; margin-bottom: 12px; font-size: 14px; color: #2F3B52; }
.pengingat-item span { flex: 1; }
.toggle-switch { position: relative; display: inline-block; width: 48px; height: 26px; flex-shrink: 0; }
.toggle-switch input { opacity: 0; width: 0; height: 0; }
.toggle-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #CBD5E1; transition: 0.3s; border-radius: 26px; }
.toggle-slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: 0.3s; border-radius: 50%; box-shadow: 0 1px 3px rgba(0,0,0,0.2); }
.toggle-switch input:checked + .toggle-slider { background-color: var(--tab-active); }
.toggle-switch input:checked + .toggle-slider:before { transform: translateX(22px); }
.toggle-switch:hover .toggle-slider { opacity: 0.9; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="sidebar-profil">
                <div class="sidebar-avatar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <div>
                    <div class="role">Staff / Admin</div>
                    <div class="nama">Admin Karang Kobar</div>
                </div>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ route('dashboard') }}" class="aktif">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                    Beranda</a></li>
                <li><a href="{{ url('/pendaftaran') }}" class="{{ request()->is('pendaftaran*') ? 'aktif' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                    Pendaftaran</a></li>
                <li><a href="{{ url('/pembayaran') }}" class="{{ request()->is('pembayaran*') ? 'aktif' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    Pembayaran</a></li>
                <li><a href="{{ url('/stok-obat-alkes') }}" class="{{ request()->is('stok-obat-alkes*') ? 'aktif' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                    Stok Obat &amp; Alkes</a></li>
                <li><a href="{{ url('/kontrol-ulang') }}" class="{{ request()->is('kontrol-ulang*') ? 'aktif' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    Kontrol Ulang</a></li>
            </ul>
            <div class="sidebar-keluar">
                <button type="button" class="btn-keluar" onclick="bukaModalLogout()">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                    Keluar
                </button>
            </div>
        </aside>

        <div class="main">
            <header class="topbar">
                <h2>Cherry Pet Clinic Karang Kobar</h2>
                <p>Jl. Karang Kobar, Glempang, Bancarkembar, Kec. Purwokerto Utara, Kabupaten Banyumas</p>
            </header>
            <main class="content">
                @yield('isi')
            </main>
        </div>
    </div>

    <!-- ===== Modal Konfirmasi Logout ===== -->
    <div class="modal-overlay" id="modal-logout">
        <div class="modal-box">
            <h3>Keluar dari akun?</h3>
            <p>Anda akan keluar dari Panel Admin Cherry Pet Clinic. Perubahan yang belum disimpan akan hilang.</p>
            <div class="modal-aksi">
                <button type="button" class="btn-batal" onclick="tutupModalLogout()">Batal</button>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function bukaModalLogout() {
            document.getElementById('modal-logout').classList.add('aktif');
        }
        function tutupModalLogout() {
            document.getElementById('modal-logout').classList.remove('aktif');
        }
        document.getElementById('modal-logout').addEventListener('click', function(e) {
            if (e.target === this) tutupModalLogout();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') tutupModalLogout();
        });
    </script>
    @stack('scripts')
</body>
</html>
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