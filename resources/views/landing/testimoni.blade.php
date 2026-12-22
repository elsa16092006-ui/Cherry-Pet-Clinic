<section class="seksi-testimoni">
    <div class="container">
        <div class="judul-seksi">
            <span class="lencana lencana--kecil">TESTIMONI</span>
            <h2>Cerita Pemilik Hewan</h2>
            <p>Ulasan dari pelanggan Cherry Pet Clinic.</p>
        </div>
        <div class="grid grid--3">
            @foreach($testimoni as $item)
                <div class="kartu-testimoni">
                    <div class="testimoni-header">
                        <div class="bintang">★★★★★</div>
                        <svg class="tanda-kutip" width="32" height="20" viewBox="0 0 32 20" fill="currentColor">
                            <polygon points="2,0 14,0 10,20 -2,20"/>
                            <polygon points="18,0 30,0 26,20 14,20"/>
                        </svg>
                    </div>
                    <p>{{ $item->isi }}</p>
                    <div class="profil-testimoni">
                        <div class="avatar-testimoni"><i data-lucide="user"></i></div>
                        <div>
                            <strong>{{ $item->nama }}</strong>
                            <small>{{ $item->hewan }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    /* ===== Testimoni ===== */
    .seksi-testimoni { padding: 60px 0; background: #fff; }
    .kartu-testimoni {
        background: var(--biru-muda); padding: 28px; border-radius: var(--radius);
        border: 1px solid #EBD9D2; display: flex; flex-direction: column;
    }
    .testimoni-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
    .bintang { color: #E9A23B; font-size: 24px; letter-spacing: 3px; line-height: 1; }
    .tanda-kutip { color: var(--merah); flex-shrink: 0; width: 32px; height: 20px; }
    .kartu-testimoni p { font-size: 14px; color: #475569; line-height: 1.6; flex-grow: 1; margin-bottom: 20px; }
    .profil-testimoni { display: flex; align-items: center; gap: 12px; }
    .avatar-testimoni {
        width: 40px; height: 40px; border-radius: 50%; background: #FBE8EB;
        color: #A63A47; display: grid; place-items: center; flex-shrink: 0;
    }
    .avatar-testimoni svg { width: 20px; height: 20px; stroke-width: 2; }
    .profil-testimoni strong { display: block; font-size: 14px; color: #1e293b; font-weight: 700; }
    .profil-testimoni small { color: var(--abu); font-size: 12px; }
</style>