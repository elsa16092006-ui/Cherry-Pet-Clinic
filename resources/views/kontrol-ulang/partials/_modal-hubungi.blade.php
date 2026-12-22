<div id="modal-hubungi" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; padding: 32px; border-radius: 16px; width: 480px; max-width: 90%; position: relative;">
        <button onclick="document.getElementById('modal-hubungi').style.display='none'" style="position: absolute; top: 20px; right: 20px; background: none; border: none; cursor: pointer; color: var(--text-muted);">
            <i data-lucide="x" style="width: 20px; height: 20px;"></i>
        </button>
        <h3 style="margin-top: 0; font-size: 20px; font-weight: 700;">Hubungi Ibu Rina</h3>
        <p style="color: var(--text-muted); font-size: 14px; margin: 4px 0 24px;">Molly · kontrol 30 Okt 2026 · terlambat 12 hari</p>
        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Nomor WhatsApp</label>
        <div style="position: relative; margin-bottom: 20px;">
            <i data-lucide="phone" style="width: 16px; height: 16px; position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            <input type="text" value="0812-3456-7890" readonly style="width: 100%; padding: 12px 12px 12px 40px; border: 1px solid var(--border-color); border-radius: 8px; box-sizing: border-box; font-family: 'Poppins'; font-size: 14px; font-weight: 600;">
        </div>
        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Pesan yang akan dikirim</label>
        <textarea style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; height: 120px; box-sizing: border-box; font-family: 'Poppins'; font-size: 14px; line-height: 1.5;">Halo Ibu Rina, Molly dijadwalkan kontrol di Cherry Pet Clinic pada 30 Okt 2026. Kapan Ibu bisa datang? Kami tunggu ya. Terima kasih.</textarea>
        <p style="color: var(--text-muted); font-size: 12px; margin: 6px 0 16px;">Isi pesan boleh diubah sebelum dikirim.</p>
        <div style="background: #FFF5F5; padding: 12px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 13px; color: #C53030;">
            <i data-lucide="info" style="width: 16px; height: 16px;"></i> Setelah menghubungi, catat hasilnya agar tidak lupa.
        </div>
        <button class="btn-primary" style="width: 100%; justify-content: center; padding: 14px;">
            <i data-lucide="message-circle"></i> Kirim lewat WhatsApp
        </button>
    </div>
</div>