<section id="kontak" class="seksi-kontak">
    <div class="container">
        <div class="judul-seksi">
            <span class="lencana lencana--kecil">KONTAK</span>
            <h2>Kunjungi Cherry Pet Clinic</h2>
            <p>Dapatkan konsultasi profesional gratis dan cepat.</p>
        </div>
        <div class="kontak-grid">
            <div class="kontak-info">
                <div class="item-kontak">
                    <div class="ikon-bulat-kontak"><i data-lucide="clock"></i></div>
                    <div>
                        <h4>Jam Operasional</h4>
                        <p>{{ $klinik->jam_operasional }}</p>
                    </div>
                </div>
                <div class="item-kontak">
                    <div class="ikon-bulat-kontak"><i data-lucide="phone"></i></div>
                    <div>
                        <h4>Telepon &amp; Email</h4>
                        <p>{{ $klinik->telepon }}</p>
                        <p>{{ $klinik->email }}</p>
                    </div>
                </div>
                <div class="item-kontak">
                    <div class="ikon-bulat-kontak"><i data-lucide="map-pin"></i></div>
                    <div>
                        <h4>Alamat</h4>
                        <p>{{ $klinik->alamat }}</p>
                    </div>
                </div>
                <a href="https://wa.me/{{ $klinik->whatsapp }}" target="_blank" class="btn-wa">
                    <i data-lucide="message-square"></i> Chat WhatsApp
                </a>
            </div>
            <div class="kontak-map">
                <iframe src="{{ $klinik->peta_embed }}" width="100%" height="100%" style="border:0;"
                    allowfullscreen="" loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin">
                </iframe>
            </div>
        </div>
    </div>
</section>

<style>
    /* ===== Kontak ===== */
    .seksi-kontak { padding: 60px 0; background: #fff; }
    .kontak-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 48px; align-items: stretch; }
    .item-kontak { display: flex; gap: 16px; margin-bottom: 28px; }
    .ikon-bulat-kontak {
        flex: 0 0 48px; width: 48px; height: 48px; border-radius: 50%;
        background: var(--merah-muda); color: var(--merah); display: grid; place-items: center;
    }
    .ikon-bulat-kontak svg { width: 22px; height: 22px; stroke-width: 2; }
    .item-kontak h4 { font-size: 16px; font-weight: 700; margin: 0 0 4px; color: #1e293b; }
    .item-kontak p { font-size: 14px; color: #64748b; margin: 0; line-height: 1.6; }
    .btn-wa {
        display: inline-flex; align-items: center; justify-content: center; gap: 10px;
        width: 100%; padding: 16px 24px; background: var(--merah); color: #fff;
        border-radius: 14px; font-size: 15px; font-weight: 600; margin-top: 28px; transition: opacity .2s;
    }
    .btn-wa svg { width: 20px; height: 20px; }
    .btn-wa:hover { opacity: .9; }
    .kontak-map { min-height: 380px; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,.06); }
    .kontak-map iframe { width: 100%; height: 100%; border: 0; }

    /* ===== Responsif Kontak ===== */
    @media (max-width: 992px) {
        .kontak-grid { grid-template-columns: 1fr; }
        .kontak-map { min-height: 320px; }
    }
    @media (max-width: 768px) {
        .kontak-map { height: 300px; }
    }
</style>