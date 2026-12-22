<!-- Modal Sukses Ubah Jadwal -->
<div id="modal-sukses-ubah" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1001; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 16px; padding: 32px; max-width: 520px; width: 90%; text-align: center;">
        
        <!-- Ikon Centang Hijau -->
        <div style="width: 72px; height: 72px; background: #E6F4EA; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <i data-lucide="check" style="width: 36px; height: 36px; color: #1E4620; stroke-width: 3;"></i>
        </div>

        <!-- Judul -->
        <h2 style="margin: 0 0 8px; font-size: 22px; font-weight: 700; color: #1A202C;">Jadwal Berhasil Diubah</h2>
        <p style="margin: 0 0 24px; color: var(--text-muted); font-size: 14px;">Pemilik sudah dikabari lewat WhatsApp.</p>

        <!-- Info Box -->
        <div style="background: #F8FAFC; border-radius: 12px; padding: 20px; text-align: left; margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px;">
                <span style="color: var(--text-muted);">Pasien</span>
                <strong style="color: #1A202C;" id="sukses-pasien">Molly · Ibu Rina</strong>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; border-top: 1px solid var(--border-color);">
                <span style="color: var(--text-muted);">Jadwal lama</span>
                <strong style="color: #1A202C;" id="sukses-lama">30 Okt 2026</strong>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; border-top: 1px solid var(--border-color);">
                <span style="color: var(--text-muted);">Jadwal baru</span>
                <strong style="color: #1A202C;" id="sukses-baru">Kamis, 12 Nov 2026 · 09.00</strong>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; border-top: 1px solid var(--border-color);">
                <span style="color: var(--text-muted);">Tempat di daftar</span>
                <strong style="color: #1A202C;">Pindah ke Mendatang</strong>
            </div>
        </div>

        <!-- Tombol -->
        <div style="display: flex; gap: 12px;">
            <button onclick="lihatMendatang()" class="btn-outline" style="flex: 1; justify-content: center;">
                Lihat Mendatang
            </button>
            <button onclick="tutupSemuaModal()" class="btn-primary" style="flex: 1; justify-content: center;">
                Selesai
            </button>
        </div>

    </div>
</div>