<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Cherry Pet Clinic Karang Kobar')</title>

    {{-- Font Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* ===== Variabel desain ===== */
        :root {
            --merah: #B8475A;
            --merah-tua: #A63A47;
            --merah-muda: #FBE8EB;
            --biru-muda: #D8E8F6;
            --teks: #2E2A33;
            --abu: #6E6670;
            --garis: #F0DCE0;
            --putih: #FFFFFF;
            --radius: 20px;
        }

        /* ===== Dasar ===== */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: 88px; }
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--teks);
            background: var(--putih);
            line-height: 1.6;
        }
        img { max-width: 100%; display: block; }
        a { color: inherit; text-decoration: none; }
        ul { list-style: none; }
        .container { width: min(1120px, 92%); margin-inline: auto; }
        section { padding: 72px 0; }
    </style>

    @stack('styles')
</head>
<body>

    @include('partials.navbar')

    <main>
        @yield('isi')
    </main>

    @include('partials.footer')

    {{-- Render ikon Lucide --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>

    @stack('scripts')
</body>
</html>