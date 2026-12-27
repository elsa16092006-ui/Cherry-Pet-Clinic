@php
    $base = request()->routeIs('home') ? '' : url('/') . '/';
@endphp

<header class="navbar">
    <div class="container navbar__in">
        <a href="{{ $base }}#beranda" class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Cherry Pet Clinic">
            <span>Cherry Pet Clinic</span>
        </a>

        <button class="navbar__toggle" id="navToggle" aria-label="Buka menu">
            <i data-lucide="menu"></i>
        </button>

        <nav class="navbar__menu" id="menu">
            <a href="{{ $base }}#beranda">BERANDA</a>
            <a href="{{ $base }}#layanan">LAYANAN</a>
            <a href="{{ $base }}#jadwal-dokter">JADWAL DOKTER</a>
            <a href="{{ $base }}#kontak">KONTAK</a>
            <a href="{{ $base }}#kontrol-ulang">KONTROL ULANG</a>
            <a href="{{ route('login') }}" class="btn-login">
                <i data-lucide="lock"></i> LOGIN ADMIN
            </a>
        </nav>
    </div>
</header>

<style>
    /* ===== Navbar ===== */
    .navbar {
        position: sticky;
        top: 0;
        z-index: 50;
        background: var(--merah);
        color: #fff;
        height: 72px;
    }
    .navbar__in {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 100%;
    }
    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 700;
        font-size: 18px;
    }
    .brand img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        padding: 3px;
    }
    .navbar__menu {
        display: flex;
        align-items: center;
        gap: 28px;
    }
    .navbar__menu a {
        font-size: 13px;
        letter-spacing: .3px;
        padding: 6px 0;
        position: relative;
    }
    .navbar__menu a.aktif {
        font-weight: 600;
    }
    .navbar__menu a.aktif::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: #C7DDF2;
        border-radius: 999px;
    }
    .navbar__menu .btn-login {
        background: #fff;
        color: var(--merah);
        border: 0;
        border-radius: 999px;
        padding: 10px 22px;
        font-weight: 700;
        font-size: 13px;
        letter-spacing: .5px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s;
    }
    .navbar__menu .btn-login:hover {
        background: var(--merah-muda);
    }
    .navbar__menu .btn-login svg {
        width: 16px;
        height: 16px;
    }
    .navbar__toggle {
        display: none;
        background: none;
        border: 0;
        color: #fff;
        cursor: pointer;
        padding: 4px;
    }
    .navbar__toggle svg {
        width: 28px;
        height: 28px;
    }

    /* ===== Navbar responsive ===== */
    @media (max-width: 768px) {
        .navbar__menu {
            display: none;
            position: absolute;
            top: 72px;
            left: 0;
            right: 0;
            background: var(--merah);
            flex-direction: column;
            align-items: flex-start;
            padding: 20px;
            gap: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,.15);
        }
        .navbar__menu.aktif {
            display: flex;
        }
        .navbar__menu .btn-login {
            width: 100%;
            justify-content: center;
        }
        .navbar__toggle {
            display: block;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const toggle = document.getElementById('navToggle');
        const menu = document.getElementById('menu');
        if (toggle && menu) {
            toggle.addEventListener('click', () => {
                menu.classList.toggle('aktif');
            });
        }

        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.navbar__menu a[href^="#"]');

        let isClickScrolling = false;
        let clickTimeout = null;

        const observer = new IntersectionObserver((entries) => {
            if (isClickScrolling) return;

            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.id;
                    navLinks.forEach(link => {
                        link.classList.toggle('aktif', link.getAttribute('href') === '#' + id);
                    });
                }
            });
        }, { rootMargin: '-50% 0px -50% 0px' });

        sections.forEach(sec => observer.observe(sec));

        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                navLinks.forEach(l => l.classList.remove('aktif'));
                this.classList.add('aktif');
                isClickScrolling = true;
                clearTimeout(clickTimeout);
                clickTimeout = setTimeout(() => {
                    isClickScrolling = false;
                }, 800);
            });
        });
    });
</script>