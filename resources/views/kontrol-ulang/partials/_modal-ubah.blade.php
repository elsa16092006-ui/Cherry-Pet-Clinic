<div class="modal-overlay" id="modal-ubah" style="display: none;">
    <div class="modal-box">
        <button class="modal-close" onclick="tutupModalUbah()" aria-label="Tutup">
            <i data-lucide="x"></i>
        </button>

        <h3>Ubah Jadwal Kontrol</h3>
        <p id="modal-ubah-info">Molly · Ibu Rina · jadwal lama 30 Okt 2026</p>

        <div class="modal-body">
            <div class="modal-grid-2">
                <div>
                    <label>Tanggal baru <span style="color: var(--primary);">*</span></label>
                    <input type="date" id="modal-ubah-tanggal" class="form-input-modal">
                </div>
                <div>
                    <label>Jam <span style="color: var(--primary);">*</span></label>
                    <select id="modal-ubah-jam" class="form-input-modal">
                        <option value="">Pilih jam</option>
                        <option value="08:00">08.00</option>
                        <option value="08:30">08.30</option>
                        <option value="09:00">09.00</option>
                        <option value="09:30">09.30</option>
                        <option value="10:00">10.00</option>
                        <option value="10:30">10.30</option>
                        <option value="11:00">11.00</option>
                        <option value="11:30">11.30</option>
                        <option value="13:00">13.00</option>
                        <option value="13:30">13.30</option>
                        <option value="14:00">14.00</option>
                        <option value="14:30">14.30</option>
                        <option value="15:00">15.00</option>
                        <option value="15:30">15.30</option>
                        <option value="16:00">16.00</option>
                    </select>
                </div>
            </div>

            <label>Alasan perubahan</label>
            <select id="modal-ubah-alasan" class="form-input-modal">
                <option value="Pemilik minta jadwal lain">Pemilik minta jadwal lain</option>
                <option value="Dokter berhalangan">Dokter berhalangan</option>
                <option value="Klinik tutup mendadak">Klinik tutup mendadak</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <div class="modal-alert">
                <i data-lucide="info"></i>
                <span>Pemilik akan dikabari lewat WhatsApp.</span>
            </div>

            <div class="modal-actions">
                <button class="btn-outline-modal" onclick="tutupModalUbah()">Batal</button>
                <button class="btn-primary-modal" onclick="simpanPerubahan()">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>