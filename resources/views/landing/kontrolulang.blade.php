@php
    $urlKontrol = Route::has('kontrol.cek') ? route('kontrol.cek') : '#';
@endphp

<section id="kontrol-ulang" class="seksi-kontrol-ulang">
    <div class="container">
        <div class="kontrol-ulang-box">
            <div class="kontrol-ulang__kiri">
                <span class="lencana-putih">KONTROL ULANG</span>
                <h2>Sudah periksa? Cek jadwal kontrol tanpa login.</h2>
                <ul>
                    <li>
                        <span class="cek-icon"><i data-lucide="check"></i></span>
                        Masukkan kode reservasi dan nomor HP
                    </li>
                    <li>
                        <span class="cek-icon"><i data-lucide="check"></i></span>
                        Lihat tanggal, jam, dan dokter kontrol
                    </li>
                    <li>
                        <span class="cek-icon"><i data-lucide="check"></i></span>
                        Konfirmasi hadir atau ajukan jadwal ulang
                    </li>
                </ul>
            </div>

            <div class="kontrol-ulang__kanan">
                <div class="form-kontrol">
                    <h3>Cek jadwal kontrol</h3>
                    <form action="{{ $urlKontrol }}" method="GET">
                        <div class="form-group">
                            <label for="kode_reservasi">Kode Reservasi</label>
                            <input
                                type="text"
                                id="kode_reservasi"
                                name="kode_reservasi"
                                placeholder="RSV-20261228-XXXX"
                                pattern="(RSV|RES)-\d{8}-[A-Za-z0-9]{3,4}"
                                title="Format: RSV-YYYYMMDD-XXXX, contoh RSV-20261228-FVZ3"

                                required>
                        </div>
                        <div class="form-group">
                            <label for="nomor_hp">Nomor HP</label>
                            <input
                                type="tel"
                                id="nomor_hp"
                                name="nomor_hp"
                                placeholder="08xx-xxxx-xxxx"
                                pattern="08[0-9]{2,12}"
                                title="Nomor HP valid, contoh 081234567891"
                                required>
                        </div>
                        <button type="submit" class="btn-cek">Cek Jadwal Kontrol</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* ===== Kontrol Ulang ===== */
    .seksi-kontrol-ulang { padding: 60px 0; background: #fff; }
    .kontrol-ulang-box {
        background: var(--merah);
        border-radius: 24px;
        padding: 56px 64px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        align-items: center;
    }
    .lencana-putih {
        display: inline-block; background: #fff; color: var(--merah);
        font-size: 11px; font-weight: 700; padding: 6px 18px;
        border-radius: 999px; letter-spacing: .5px; margin-bottom: 20px;
    }
    .kontrol-ulang__kiri h2 { color: #fff; font-size: 36px; font-weight: 700; margin: 0 0 28px; line-height: 1.25; }
    .kontrol-ulang__kiri ul { list-style: none; padding: 0; margin: 0; }
    .kontrol-ulang__kiri li { color: #fff; font-size: 15px; margin-bottom: 16px; display: flex; gap: 14px; align-items: center; }
    .cek-icon {
        flex: 0 0 28px; width: 28px; height: 28px; border-radius: 50%;
        background: rgba(255,255,255,.3); display: grid; place-items: center;
    }
    .cek-icon svg { width: 14px; height: 14px; color: #fff; stroke-width: 3; }
    .form-kontrol { background: #fff; border-radius: 20px; padding: 36px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
    .form-kontrol h3 { font-size: 20px; font-weight: 700; margin: 0 0 24px; color: #1e293b; }
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-size: 13px; color: #64748b; margin-bottom: 8px; font-weight: 500; }
    .form-group input {
        width: 100%; padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px;
        font-size: 14px; font-family: inherit; color: #1e293b; background: #fff; box-sizing: border-box;
    }
    .form-group input::placeholder { color: #94a3b8; }
    .form-group input:focus { outline: none; border-color: var(--merah); box-shadow: 0 0 0 3px rgba(176,62,84,.1); }
    .btn-cek {
        width: 100%; padding: 16px; background: var(--merah); color: #fff; border: 0;
        border-radius: 12px; font-size: 15px; font-weight: 600; cursor: pointer;
        font-family: inherit; margin-top: 8px; transition: opacity .2s;
    }
    .btn-cek:hover { opacity: .9; }

    /* ===== Responsif Kontrol Ulang ===== */
    @media (max-width: 992px) {
        .kontrol-ulang-box { grid-template-columns: 1fr; padding: 36px 28px; }
        .kontrol-ulang__kiri h2 { font-size: 30px; }
    }
    @media (max-width: 768px) {
        .kontrol-ulang-box { padding: 28px 20px; }
        .kontrol-ulang__kiri h2 { font-size: 26px; }
        .form-kontrol { padding: 24px; }
    }
</style>