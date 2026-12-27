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

        /* =========================================
         CSS KONTROL ULANG - PUBLIC LAYOUT
         ========================================= */
        .cek-wrapper { max-width: 1100px; margin: 0 auto; padding: 40px 20px 60px; }
        .cek-banner { display: flex; align-items: center; gap: 14px; background: #E6F4EA; border: 1px solid #B7DFBF; border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; }
        .cek-banner-icon { width: 28px; height: 28px; background: #1E4620; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .cek-banner-icon svg.lucide { width: 16px; height: 16px; color: white; stroke-width: 3; }
        .cek-banner-text { display: flex; flex-direction: column; gap: 2px; font-size: 14px; color: #1E4620; }
        .cek-banner-text strong { font-weight: 600; }
        .cek-header-card { background: var(--merah); border-radius: 16px; padding: 32px 40px; display: flex; justify-content: space-between; align-items: center; gap: 24px; margin-bottom: 24px; color: white; }
        .cek-header-left { flex: 1; }
        .cek-label { display: block; font-size: 12px; font-weight: 700; letter-spacing: 1px; margin-bottom: 12px; opacity: 0.9; }
        .cek-header-left h1 { margin: 0 0 8px; font-size: 32px; font-weight: 700; line-height: 1.3; }
        .cek-header-left p { margin: 0; font-size: 14px; opacity: 0.9; }
        .cek-status-card { background: var(--biru-muda); border-radius: 12px; padding: 20px 28px; text-align: center; min-width: 180px; color: #1A202C; }
        .cek-status-label { display: block; font-size: 11px; font-weight: 700; letter-spacing: 1px; margin-bottom: 8px; color: #4A6FA5; }
        .cek-status-card h2 { margin: 0 0 4px; font-size: 22px; font-weight: 700; color: #1A202C; }
        .cek-status-card p { margin: 0; font-size: 12px; color: var(--abu); }
        .cek-body { display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px; }
        .cek-detail, .cek-info { background: white; border-radius: 16px; padding: 28px 32px; border: 1px solid var(--garis); }
        .cek-detail h3, .cek-info h3 { margin: 0 0 20px; font-size: 13px; font-weight: 700; letter-spacing: 0.5px; color: #1A202C; }
        .cek-table { width: 100%; border-collapse: collapse; }
        .cek-table tr { border-bottom: 1px solid var(--garis); }
        .cek-table tr:last-child { border-bottom: none; }
        .cek-table td { padding: 14px 0; font-size: 14px; color: #4A5568; }
        .cek-table td:first-child { color: var(--abu); width: 40%; }
        .cek-table td:last-child { text-align: right; color: #1A202C; }
        .cek-info-box { display: flex; gap: 14px; padding: 16px; border-radius: 10px; margin-bottom: 14px; font-size: 14px; line-height: 1.5; }
        .cek-info-box strong { display: block; margin-bottom: 4px; font-size: 14px; }
        .cek-info-box p { margin: 0; font-size: 13px; color: #4A5568; }
        .cek-info-box--warning { background: var(--merah-muda); align-items: flex-start; }
        .cek-info-box--warning strong { color: var(--merah-tua); }
        .cek-info-icon { width: 32px; height: 32px; background: var(--merah); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .cek-info-icon svg.lucide { width: 16px; height: 16px; color: white; stroke-width: 2.5; }
        .cek-info-box--gray { background: #F8FAFC; border: 1px solid var(--garis); flex-direction: column; }
        .cek-info-box--gray strong { color: #1A202C; }
        .btn-wa { width: 100%; background: var(--merah); color: white; border: none; padding: 16px 24px; border-radius: 30px; font-size: 15px; font-weight: 600; font-family: 'Poppins'; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 8px; transition: 0.2s; }
        .btn-wa:hover { background: var(--merah-tua); }
        .btn-wa svg.lucide { width: 18px; height: 18px; }

        @media (max-width: 768px) {
            .cek-header-card { flex-direction: column; padding: 24px; }
            .cek-header-left h1 { font-size: 24px; }
            .cek-body { grid-template-columns: 1fr; }
        }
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
         function hubungiKlinik() {
            const nomorKlinik = '081234567891';
            const bannerText = document.querySelector('.cek-banner-text span');
            const match = bannerText ? bannerText.innerText.match(/RES-\d{8}-\d{3}/) : null;
            const kode = match ? match[0] : 'RES-20261030-004';
            const pesan = `Halo Cherry Pet Clinic, saya ingin konfirmasi jadwal kontrol. Kode reservasi saya: ${kode}.`;
            const nomorFormat = nomorKlinik.replace(/[\s-]/g, '').replace(/^0/, '62');
            window.open(`https://wa.me/${nomorFormat}?text=${encodeURIComponent(pesan)}`, '_blank');
        }
        
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>

    @stack('scripts')
</body>
</html>