<section id="layanan" class="seksi-biru">
    <div class="container">
        <div class="judul-seksi">
            <span class="lencana lencana--kecil">LAYANAN</span>
            <h2>Layanan Cherry Pet Clinic</h2>
            <p>Perawatan komprehensif untuk hewan peliharaan Anda, semuanya di satu tempat.</p>
        </div>

        <div class="grid grid--3">
            @foreach($layanan as $item)
                <div class="kartu-layanan">
                    <div>
                        <h3>{{ $item->nama }}</h3>
                        <p>{{ $item->deskripsi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    /* ===== Layanan ===== */
    .seksi-biru { background: var(--biru-muda); }
    .kartu-layanan {
        background: #fff;
        border: 1px solid #EEDFE2;
        border-radius: var(--radius);
        padding: 22px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }
    .kartu-layanan h3 {
        font-size: 15px;
        line-height: 1.35;
        margin-bottom: 6px;
    }
    .kartu-layanan p {
        font-size: 13px;
        color: var(--abu);
    }
</style>