<div class="modal-overlay" id="modal-sukses-ubah" style="display: none;">
    <div class="modal-box">
        <button class="modal-close" onclick="tutupSemuaModal()" aria-label="Tutup">
            <i data-lucide="x"></i>
        </button>

        <div class="modal-sukses-icon">
            <i data-lucide="check-circle"></i>
        </div>

        <h3>Jadwal Berhasil Diubah!</h3>
        <p id="sukses-pasien">Molly · Ibu Rina</p>

        <div class="sukses-detail">
            <div class="sukses-item">
                <span class="sukses-label">Jadwal Lama:</span>
                <span id="sukses-lama">30 Okt 2026 · 10.30</span>
            </div>
            <div class="sukses-item">
                <span class="sukses-label">Jadwal Baru:</span>
                <span id="sukses-baru">9 Nov 2026 · 10.30</span>
            </div>
        </div>

        <div class="modal-actions">
            <button class="btn-primary" onclick="lihatMendatang()">Lihat Jadwal Mendatang</button>
        </div>
    </div>
</div>