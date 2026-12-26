<div class="modal-overlay" id="modal-hubungi" style="display: none;">
    <div class="modal-box">
        <button class="modal-close" onclick="tutupModalHubungi()" aria-label="Tutup">
            <i data-lucide="x"></i>
        </button>

        <h3 id="modal-title">Hubungi Ibu Rina</h3>
        <p id="modal-subtitle">Molly · kontrol 30 Okt 2026 · terlambat 12 hari</p>

        <div class="modal-body">
            <label>Kode Reservasi</label>
            <div class="modal-kode">
                <i data-lucide="hash"></i>
                <span id="kode-reservasi-modal">RES-20261030-004</span>
            </div>

            <label>Nomor WhatsApp</label>
            <div class="modal-nomor">
                <i data-lucide="phone"></i>
                <span id="nomor-wa">085722050591</span>
            </div>

            <label>Pesan yang akan dikirim</label>
            <textarea id="pesan-wa" rows="4">Halo Ibu Rina, Molly dijadwalkan kontrol di Cherry Pet Clinic pada 30 Okt 2026. Kapan Ibu bisa datang? Kami tunggu ya. Terima kasih.</textarea>

            <p class="modal-note">Isi pesan boleh diubah sebelum dikirim.</p>

            <div class="modal-alert">
                <i data-lucide="info"></i>
                <span>Setelah menghubungi, catat hasilnya agar tidak lupa.</span>
            </div>

            <button class="btn-wa" onclick="kirimWhatsApp()">
                <i data-lucide="message-circle"></i> Kirim lewat WhatsApp
            </button>
        </div>
    </div>
</div>