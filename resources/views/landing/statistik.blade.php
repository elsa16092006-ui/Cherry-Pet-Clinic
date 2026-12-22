<section class="statistik">
    <div class="container statistik__kotak">
        <div class="statistik__item">
            <div class="statistik__angka">{{ $dokter->count() }}</div>
            <div class="statistik__label">Dokter hewan</div>
        </div>
        <div class="statistik__item">
            <div class="statistik__angka">{{ $layanan->count() }}</div>
            <div class="statistik__label">Layanan lengkap</div>
        </div>
        <div class="statistik__item">
            <div class="statistik__angka">{{ $klinik->jam_buka }}</div>
            <div class="statistik__label">Buka setiap hari (WIB)</div>
        </div>
    </div>
</section>

<style>
    /* ===== Statistik ===== */
    .statistik { padding: 0 0 72px; }
    .statistik__kotak { display: grid; grid-template-columns: repeat(3, 1fr); border: 1px solid var(--garis); border-radius: var(--radius); padding: 24px 0; background: #fff; box-shadow: 0 4px 16px rgba(0,0,0,.04); }
    .statistik__item { text-align: center; border-right: 1px solid var(--garis); }
    .statistik__item:last-child { border-right: 0; }
    .statistik__angka { font-size: 32px; font-weight: 700; color: var(--merah); }
    .statistik__label { font-size: 13px; color: var(--abu); }

    @media (max-width: 768px) {
        .statistik__kotak { grid-template-columns: 1fr; padding: 16px 0; }
        .statistik__item { border-right: 0; border-bottom: 1px solid var(--garis); padding: 16px 0; }
        .statistik__item:last-child { border-bottom: 0; }
    }
</style>