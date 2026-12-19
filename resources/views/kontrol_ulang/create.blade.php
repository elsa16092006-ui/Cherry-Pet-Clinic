@extends('layouts.admin')
@section('title', 'Atur Jadwal Kontrol')

@section('content')
<a href="/kontrol-ulang" style="color: var(--text-muted); text-decoration: none; font-size: 14px;">
    <i class="fa-solid fa-arrow-left"></i> Kembali ke daftar
</a>

<div class="page-header" style="margin-top: 15px;">
    <div>
        <h2>Atur Jadwal Kontrol</h2>
        <p style="color: var(--text-muted); margin-top: 5px; font-size: 14px;">Pemilik akan diingatkan otomatis lewat WhatsApp</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
    <!-- Form Kiri -->
    <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid var(--border-color);">
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Pasien *</label>
            <select style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Poppins';">
                <option>Molly · Ibu Rina</option>
                <option>Rio · Pak Andi</option>
            </select>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Tanggal kontrol *</label>
                <input type="date" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Poppins';">
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Jam *</label>
                <input type="time" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Poppins';">
            </div>
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Alasan kontrol *</label>
            <input type="text" placeholder="Cek hasil pengobatan kutu" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Poppins';">
        </div>

        <h3 style="color: var(--primary); margin-bottom: 15px; font-size: 16px;">Pengingat otomatis</h3>
        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
            <span>Kirim 1 hari sebelum jadwal</span>
            <input type="checkbox" checked style="transform: scale(1.3);">
        </div>
        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
            <span>Kirim di hari kontrol, pagi hari</span>
            <input type="checkbox" checked style="transform: scale(1.3);">
        </div>
    </div>

    <!-- Preview Kanan -->
    <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid var(--border-color); height: fit-content;">
        <h3 style="margin-top: 0; font-size: 16px;">Pesan pengingat</h3>
        <div style="background: #e6f4ea; padding: 20px; border-radius: 8px; color: #1e4620; line-height: 1.6; font-size: 14px;">
            Halo Ibu Rina,<br><br>
            Molly dijadwalkan kontrol di Cherry Pet Clinic pada Kamis, 12 Nov 2026 pukul 09.00.<br><br>
            Sampai jumpa!
        </div>
        <button class="btn-primary" style="width: 100%; margin-top: 20px; padding: 15px;">Simpan Jadwal</button>
        <button class="btn-outline" style="width: 100%; margin-top: 10px; padding: 15px;">Batal</button>
    </div>
</div>
@endsection