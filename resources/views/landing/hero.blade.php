@php
    // Tombol ini diarahkan ke modul pendaftaran (Anggota 2) begitu route-nya ada
    $urlDaftar = Route::has('pendaftaran.create') ? route('pendaftaran.create') : '#';
@endphp

<section id="beranda" class="hero">
    <div class="container hero__grid">
        <div>
            <span class="lencana">{{ $klinik->tagline }}</span>
            <h1>One Stop Pet Care,<br><span class="merah">One Stop Pet Service.</span></h1>
            <p class="hero__deskripsi">
                Layanan dokter hewan yang terpercaya, terjangkau, dan penuh kasih sayang untuk hewan kesayangan Anda. Daftar online dari rumah, tanpa perlu membuat akun.
            </p>
            <div class="hero__aksi">
                <a href="{{ $urlDaftar }}" class="tombol">
                    <i data-lucide="file-text"></i> Periksa Sekarang
                </a>
                <i data-lucide="chevron-right"></i>
            </div>
        </div>

        <div class="hero__foto">
            <span class="bulat bulat--1"></span>
            <span class="bulat bulat--2"></span>
            <div class="hero__kartu">
                <img src="{{ asset('images/hero.jpg') }}" alt="Dokter hewan memeriksa kucing">
                <div class="hero__label">
                    <span class="hero__ikon"><i data-lucide="shield-check"></i></span>
                    <div>
                        <strong>Ruang Rawat Bersih &amp; Higienis</strong>
                        <small>Protokol sterilisasi ruangan berkala</small>
                    </div>
                    <span class="hero__badge">100% Higienis</span>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* ===== Hero ===== */
    .hero { padding: 56px 0 72px; }
    .hero__grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: 48px; align-items: center; }
    .hero h1 { font-size: 52px; line-height: 1.15; font-weight: 700; margin: 22px 0 18px; }
    .hero__deskripsi { color: var(--abu); max-width: 480px; margin-bottom: 32px; }
    .hero__aksi { display: flex; align-items: center; gap: 14px; color: var(--merah); }
    .hero__foto { position: relative; }
    .bulat { position: absolute; border-radius: 50%; background: var(--biru-muda); z-index: 0; }
    .bulat--1 { width: 110px; height: 110px; top: -30px; left: -30px; }
    .bulat--2 { width: 300px; height: 300px; right: -60px; bottom: -60px; }
    .hero__kartu { position: relative; z-index: 1; border-radius: 24px; overflow: hidden; box-shadow: 0 12px 30px rgba(0,0,0,.12); }
    .hero__kartu img { width: 100%; height: 340px; object-fit: cover; }
    .hero__label { position: absolute; left: 12px; right: 12px; bottom: 12px; background: #fff; border-radius: 14px; padding: 10px 14px; display: flex; align-items: center; gap: 6px; }
    .hero__label > div { display: flex; flex-direction: column; gap: 2px; }
    .hero__label strong { font-size: 13px; line-height: 1.2; }
    .hero__label small { font-size: 12px; color: var(--abu); line-height: 1.2; }
    .hero__ikon { flex: 0 0 36px; width: 36px; height: 36px; border-radius: 50%; background: #eee; display: grid; place-items: center; }
    .hero__ikon svg { width: 18px; height: 18px; color: var(--merah); }
    .hero__badge { margin-left: auto; background: var(--merah); color: #fff; font-size: 11px; font-weight: 600; padding: 4px 12px; border-radius: 6px; white-space: nowrap; }

    @media (max-width: 992px) {
        .hero__grid { grid-template-columns: 1fr; gap: 32px; }
        .hero h1 { font-size: 40px; }
    }
    @media (max-width: 768px) {
        .hero h1 { font-size: 32px; }
        .hero__deskripsi { max-width: 100%; }
    }
</style>