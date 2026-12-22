@extends('layouts.admin')

@section('title', 'Atur Jadwal Kontrol')

@section('content')
<div class="page-header">
    <div>
        <a href="/kontrol-ulang" class="back-link">
            <i data-lucide="arrow-left"></i> Kembali ke daftar
        </a>
        <h2>Atur Jadwal Kontrol</h2>
        <p>Pemilik akan diingatkan otomatis lewat WhatsApp</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
    
    <!-- ==================== FORM KIRI ==================== -->
    <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid var(--border-color);">
        
        <!-- Pasien -->
        <div style="margin-bottom: 24px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                Pasien <span style="color: var(--danger-text);">*</span>
            </label>
            <select class="form-input">
                <option>Molly · Ibu Rina</option>
                <option>Choco · Pak Dedi</option>
                <option>Simba · Ibu Wati</option>
                <option>Luna · Pak Budi</option>
                <option>Bruno · Ibu Ani</option>
            </select>
        </div>

        <!-- Tanggal & Jam -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Tanggal kontrol <span style="color: var(--danger-text);">*</span>
                </label>
                <input type="date" class="form-input">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Jam <span style="color: var(--danger-text);">*</span>
                </label>
                <input type="time" class="form-input">
            </div>
        </div>

        <!-- Alasan kontrol -->
        <div style="margin-bottom: 28px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                Alasan kontrol <span style="color: var(--danger-text);">*</span>
            </label>
            <input type="text" class="form-input" placeholder="Cek hasil pengobatan kutu">
        </div>

        <!-- Pengingat otomatis -->
        <h3 style="color: var(--primary); margin-bottom: 15px; font-size: 16px;">Pengingat otomatis</h3>

        <div class="pengingat-item">
            <span>Kirim 1 hari sebelum jadwal</span>
            <label class="toggle-switch">
                <input type="checkbox" checked>
                <span class="toggle-slider"></span>
            </label>
        </div>

        <div class="pengingat-item">
            <span>Kirim di hari kontrol, pagi hari</span>
            <label class="toggle-switch">
                <input type="checkbox" checked>
                <span class="toggle-slider"></span>
            </label>
        </div>

    </div>

    <!-- ==================== PREVIEW KANAN ==================== -->
    <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid var(--border-color); height: fit-content;">
        <h3 style="margin-top: 0; font-size: 16px; font-weight: 600;">Pesan pengingat</h3>

        <div style="background: var(--success-bg); padding: 20px; border-radius: 8px; color: var(--success-text); line-height: 1.6; font-size: 14px; margin-bottom: 20px;">
            Halo Ibu Rina,<br><br>
            Molly dijadwalkan kontrol di Cherry Pet Clinic pada Kamis, 12 Nov 2026 pukul 09.00.<br><br>
            Sampai jumpa!
        </div>

        <button class="btn-primary" style="width: 100%; justify-content: center; margin-bottom: 12px;">
            Simpan Jadwal
        </button>

        <button class="btn-outline" style="width: 100%; justify-content: center; text-align: center;">
            Batal
        </button>
    </div>

</div>
@endsection