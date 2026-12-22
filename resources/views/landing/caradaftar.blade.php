<section class="cara-daftar">
    <div class="container">
        <div class="judul-seksi">
            <span class="lencana lencana--kecil">CARA DAFTAR</span>
            <h2>Periksa Hewan, Tanpa Ribet</h2>
            <p>Cukup 4 langkah dan tidak perlu membuat akun.</p>
        </div>

        <div class="grid grid--4">
            @foreach([
                ['no' => '01', 'judul' => 'Isi Formulir', 'isi' => 'Lengkapi data pemilik, hewan, dan rencana kunjungan secara online.'],
                ['no' => '02', 'judul' => 'Dapat Nomor Antrean', 'isi' => 'Tiket antrean digital langsung muncul setelah pendaftaran.'],
                ['no' => '03', 'judul' => 'Periksa di Klinik', 'isi' => 'Tunjukkan tiket Anda, lalu hewan ditangani dokter hewan.'],
                ['no' => '04', 'judul' => 'Bayar & Jadwal Kontrol', 'isi' => 'Bayar via QRIS, transfer, atau tunai. Pengingat kontrol dikirim otomatis.'],
            ] as $langkah)
                <div class="kartu-langkah">
                    <div class="kartu-langkah__no">{{ $langkah['no'] }}</div>
                    <h3>{{ $langkah['judul'] }}</h3>
                    <p>{{ $langkah['isi'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    /* ===== Cara Daftar ===== */
    .cara-daftar { padding: 72px 0; }
    .kartu-langkah {
        background: var(--biru-muda);
        border: 1px solid #EEDFE2;
        border-radius: var(--radius);
        padding: 24px;
    }
    .kartu-langkah__no {
        width: 48px; height: 48px;
        border-radius: 50%;
        background: var(--merah-muda);
        color: var(--merah);
        display: grid; place-items: center;
        font-weight: 700; font-size: 18px;
        margin-bottom: 38px;
    }
    .kartu-langkah h3 { font-size: 16px; margin-bottom: 8px; }
    .kartu-langkah p { font-size: 13px; color: var(--abu); }

    @media (max-width: 992px) {
        .grid--4 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .grid--4 { grid-template-columns: 1fr; }
        .judul-seksi h2 { font-size: 26px; }
    }
</style>