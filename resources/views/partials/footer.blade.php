<footer class="footer">
    <div class="container footer__grid">
        <div>
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
                <span>Cherry Pet Clinic</span>
            </div>
            <p class="footer__teks">One Stop Pet Care, One Stop Pet Service. Klinik hewan di Karang Kobar.</p>
        </div>
        <div>
            <h4>Menu</h4>
            <div class="footer__menu-2kolom">
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="#jadwal-dokter">Jadwal Dokter</a></li>
                </ul>
                <ul>
                    <li><a href="#kontak">Kontak</a></li>
                    <li><a href="#kontrol-ulang">Kontrol Ulang</a></li>
                </ul>
            </div>
        </div>
        <div>
            <h4>Kontak</h4>
            <ul>
                <li>{{ $klinik->telepon ?? '081234567891' }}</li>
                <li>{{ $klinik->email ?? 'cherrypetclinickarangkobar@gmail.com' }}</li>
            </ul>
        </div>
        <div>
            <h4>Jam buka</h4>
            <ul>
                <li>Senin – Minggu</li>
                <li>08.00 – 21.00 WIB</li>
            </ul>
        </div>
    </div>
    <div class="container footer__bawah">
        © {{ date('Y') }} Cherry Pet Clinic Karang Kobar
    </div>
</footer>

<style>
    /* ===== Footer ===== */
    .footer { background: var(--merah); color: #fff; padding: 48px 0 20px; }
    .footer__grid { display: grid; grid-template-columns: 1.6fr 1fr 1.3fr 1fr; gap: 32px; }
    .footer h4 { font-size: 14px; margin-bottom: 10px; }
    .footer li { font-size: 13px; margin-bottom: 4px; opacity: .92; }
    .footer__teks { font-size: 13px; margin-top: 12px; opacity: .92; max-width: 300px; }
    .footer__bawah {
        margin-top: 28px;
        padding-top: 16px;
        border-top: 1px solid rgba(255,255,255,.25);
        font-size: 12px;
        opacity: .85;
    }
    .footer__menu-2kolom { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .footer__menu-2kolom ul { list-style: none; }
    .footer__menu-2kolom li { margin-bottom: 4px; }
    .footer__menu-2kolom a { color: #fff; text-decoration: none; font-size: 13px; }
    @media (max-width: 992px) {
        .footer__grid { grid-template-columns: 1fr 1fr; gap: 24px; }
    }
    @media (max-width: 768px) {
        .footer__grid { grid-template-columns: 1fr; }
    }
</style>