<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Cherry Pet Clinic Karang Kobar')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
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

        /* ===== Komponen umum ===== */
        .merah { color: var(--merah); }
        .lencana {
            display: inline-block; background: var(--merah-muda); color: var(--merah);
            border: 0; padding: 6px 18px; border-radius: 999px;
            font-size: 12px; font-weight: 700;
        }
        .tombol {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            background: var(--merah); color: #fff; font-family: inherit;
            font-weight: 600; font-size: 14px; padding: 14px 30px;
            border-radius: 12px; border: 2px solid var(--merah); cursor: pointer; transition: .2s;
        }
        .tombol:hover { background: var(--merah-tua); border-color: var(--merah-tua); }
        .tombol svg { width: 18px; height: 18px; }

        /* ===== Judul seksi & grid ===== */
        .judul-seksi { text-align: center; margin-bottom: 40px; }
        .judul-seksi h2 { font-size: 34px; font-weight: 700; margin: 14px 0 8px; }
        .judul-seksi p { color: var(--abu); }
        .lencana--kecil { font-size: 11px; padding: 5px 16px; border: 0; letter-spacing: .5px; }
        .grid { display: grid; gap: 20px; }
        .grid--4 { grid-template-columns: repeat(4, 1fr); }
        .grid--3 { grid-template-columns: repeat(3, 1fr); }
        .grid--5 { grid-template-columns: repeat(5, 1fr); }
    </style>

    @stack('styles')
</head>
<body>

    @include('partials.navbar')

    <main>
        @yield('isi')
    </main>

    @include('partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>

    @stack('scripts')
</body>
</html>