@extends('layouts.admin')
@section('title', 'Ubah Jadwal Kontrol')

@section('content')
<a href="/kontrol-ulang" style="color: var(--text-muted); text-decoration: none; font-size: 14px;">
    <i class="fa-solid fa-arrow-left"></i> Kembali ke daftar
</a>

<div class="page-header" style="margin-top: 15px;">
    <div>
        <h2>Ubah Jadwal Kontrol</h2>
        <p style="color: var(--text-muted); margin-top: 5px; font-size: 14px;">Pemilik akan dikabari lewat WhatsApp</p>
    </div>
</div>

<div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid var(--border-color); max-width: 600px;">
    <div style="margin-bottom: 20px;">
        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Pasien</label>
        <input type="text" value="Molly · Ibu Rina" readonly style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: #f8f9fa; font-family: 'Poppins';">
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Tanggal kontrol *</label>
            <input type="date" value="2026-11-12" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Poppins';">
        </div>
        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Jam *</label>
            <input type="time" value="09:00" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Poppins';">
        </div>
    </div>

    <div style="margin-bottom: 20px;">
        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Alasan perubahan</label>
        <select style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Poppins';">
            <option>Pemilik minta jadwal lain</option>
            <option>Dokter berhalangan</option>
        </select>
    </div>

    <div style="background: #fff5f5; color: #c53030; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px;">
        <i class="fa-solid fa-circle-info"></i> Pemilik akan dikabari lewat WhatsApp.
    </div>

    <div style="display: flex; gap: 10px;">
        <button class="btn-primary" style="flex: 1; padding: 12px;">Simpan Perubahan</button>
        <button class="btn-outline" style="flex: 1; padding: 12px;">Batal</button>
    </div>
</div>
@endsection