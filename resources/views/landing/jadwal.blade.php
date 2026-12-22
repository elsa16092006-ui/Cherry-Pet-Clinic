<section id="jadwal-dokter">
    <div class="container">
        <div class="judul-seksi">
            <span class="lencana lencana--kecil">JADWAL DOKTER</span>
            <h2>Jadwal Praktik Dokter</h2>
            <p>Cek jam praktik dokter hewan kami sebelum datang.</p>
        </div>

        <div class="grid grid--5">
            @foreach($dokter as $dok)
                <div class="kartu-dokter">
                    <img src="{{ asset($dok->foto) }}" alt="{{ $dok->nama }}">
                    <div class="kartu-dokter__isi">
                        <h3>{{ $dok->nama }}</h3>
                        <span class="badge-jabatan">{{ $dok->spesialisasi }}</span>
                        <ul>
                            <li>
                                <i data-lucide="calendar"></i>
                                {{ $dok->hari }}
                            </li>
                            <li>
                                <i data-lucide="clock"></i>
                                {{ $dok->jam }}
                            </li>
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="catatan">Hari dan jam praktik dapat berubah. Hubungi klinik untuk memastikan.</p>
    </div>
</section>

<style>
    /* ===== Jadwal Dokter ===== */
    .kartu-dokter {
        background: #fff;
        border: 1px solid #EEDFE2;
        border-radius: var(--radius);
        overflow: hidden;
        text-align: center;
    }
    .kartu-dokter img {
        width: 100%;
        aspect-ratio: 3/4;
        object-fit: cover;
        object-position: top;
        background: #f4f2f0;
    }
    .kartu-dokter__isi {
        padding: 14px 16px 20px;
    }
    .kartu-dokter h3 {
        font-size: 16px;
        margin-bottom: 8px;
    }
    .kartu-dokter ul {
        text-align: left;
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid var(--garis);
    }
    .kartu-dokter li {
        font-size: 13px;
        margin-bottom: 8px;
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .kartu-dokter li svg {
        color: var(--merah);
        width: 16px;
        height: 16px;
    }
    .badge-jabatan {
        display: inline-block;
        background: var(--merah-muda);
        color: var(--merah);
        font-size: 11px;
        font-weight: 600;
        padding: 4px 14px;
        border-radius: 999px;
        margin-top: 4px;
    }
    .catatan {
        text-align: center;
        font-size: 13px;
        color: var(--abu);
        margin-top: 28px;
    }
</style>