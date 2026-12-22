<!-- Modal Ubah Jadwal Kontrol -->
<div id="modal-ubah" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 16px; padding: 32px; max-width: 600px; width: 90%; position: relative;">
        
        <!-- Tombol Close -->
        <button onclick="tutupModalUbah()" style="position: absolute; top: 20px; right: 20px; background: none; border: none; cursor: pointer; font-size: 24px; color: var(--text-muted);">
            <i data-lucide="x"></i>
        </button>

        <!-- Header -->
        <h2 style="margin: 0 0 8px; font-size: 24px; font-weight: 700; color: #1A202C;">Ubah Jadwal Kontrol</h2>
        <p id="modal-ubah-info" style="margin: 0 0 24px; color: var(--text-muted); font-size: 14px;">Molly · Ibu Rina · jadwal lama 30 Okt 2026</p>

        <!-- Form -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Tanggal baru <span style="color: var(--danger-text);">*</span>
                </label>
                <input type="date" id="modal-ubah-tanggal" class="form-input">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Jam <span style="color: var(--danger-text);">*</span>
                </label>
                <select id="modal-ubah-jam" class="form-input">
                    <option>09.00</option>
                    <option>10.00</option>
                    <option>11.00</option>
                    <option>13.00</option>
                </select>
            </div>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                Alasan perubahan
            </label>
            <select id="modal-ubah-alasan" class="form-input">
                <option>Pemilik minta jadwal lain</option>
                <option>Pemilik keluar kota</option>
                <option>Hewan sakit</option>
                <option>Lainnya</option>
            </select>
        </div>

        <!-- Info Box -->
        <div style="background: #FCE4EC; padding: 16px; border-radius: 10px; margin-bottom: 24px; display: flex; gap: 12px; align-items: flex-start;">
            <div style="width: 24px; height: 24px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i data-lucide="info" style="width: 14px; height: 14px; color: white;"></i>
            </div>
            <p style="margin: 0; font-size: 14px; color: var(--primary);">Pemilik akan dikabari lewat WhatsApp.</p>
        </div>

        <!-- Tombol -->
        <div style="display: flex; gap: 12px;">
            <button onclick="tutupModalUbah()" class="btn-outline" style="flex: 1; justify-content: center;">
                Batal
            </button>
            <button onclick="simpanPerubahan()" class="btn-primary" style="flex: 1; justify-content: center;">
                Simpan Perubahan
            </button>
        </div>

    </div>
</div>