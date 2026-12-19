@extends('layouts.pet-owner')
@section('title', 'Hasil Cek Jadwal')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div style="background: #c6f6d5; color: #22543d; padding: 12px 20px; border-radius: 8px; margin-bottom: 30px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check"></i> Verifikasi berhasil, ditemukan
    </div>

    <div style="background: var(--primary); color: white; padding: 40px; border-radius: 16px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 12px; opacity: 0.8; margin-bottom: 10px; text-transform: uppercase;">Jadwal Kontrol Mochi</div>
            <h1 style="margin: 0; font-size: 28px;">Senin, 9 November 2026</h1>
            <h2 style="margin: 10px 0 0; font-size: 22px; font-weight: 500;">pukul 10.30 WIB</h2>
            <p style="margin: 15px 0 0; opacity: 0.9; font-size: 14px;">Bersama drh. Endah · Cherry Pet Clinic Karang Kobar</p>
        </div>
        <div style="background: #a8c5e2; color: #1a365d; padding: 15px 25px; border-radius: 12px; text-align: center;">
            <div style="font-size: 11px; margin-bottom: 5px; text-transform: uppercase;">Status</div>
            <div style="font-size: 18px; font-weight: 700;">Terjadwal</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid var(--border-color);">
            <h3 style="margin-top: 0; color: var(--text-muted); font-size: 13px; text-transform: uppercase; margin-bottom: 20px;">Detail Jadwal</h3>
            
            <div style="margin-bottom: 15px; display: flex; justify-content: space-between;">
                <span style="color: var(--text-muted); font-size: 14px;">Pasien</span>
                <span style="font-weight: 600;">Mochi (Kucing Persia)</span>
            </div>
            <div style="margin-bottom: 15px; display: flex; justify-content: space-between;">
                <span style="color: var(--text-muted); font-size: 14px;">Tanggal</span>
                <span style="font-weight: 600;">Senin, 9 November 2026</span>
            </div>
            <div style="margin-bottom: 15px; display: flex; justify-content: space-between;">
                <span style="color: var(--text-muted); font-size: 14px;">Jam</span>
                <span style="font-weight: 600;">10.30 WIB</span>
            </div>
            <div style="margin-bottom: 15px; display: flex; justify-content: space-between;">
                <span style="color: var(--text-muted); font-size: 14px;">Dokter</span>
                <span style="font-weight: 600;">drh. Endah</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span style="color: var(--text-muted); font-size: 14px;">Kode reservasi</span>
                <span style="font-weight: 600; font-family: monospace;">RES-20261109-001</span>
            </div>
        </div>

        <div>
            <div style="background: #fff5f5; border: 1px solid #fed7d7; padding: 20px; border-radius: 12px; margin-bottom: 20px; display: flex; gap: 15px;">
                <i class="fa-solid fa-circle-info" style="color: #c53030; font-size: 20px;"></i>
                <div>
                    <div style="font-weight: 600; color: #c53030; margin-bottom: 5px;">Datang 15 menit lebih awal</div>
                    <div style="font-size: 13px; color: var(--text-muted);">Bawa kode RES-20261109-001 dan kartu identitas hewan peliharaan.</div>
                </div>
            </div>

            <div style="display: flex; gap: 15px;">
                <button class="btn-primary" style="flex: 1; padding: 15px;"><i class="fa-solid fa-check"></i> Saya akan hadir</button>
                <button class="btn-outline" style="flex: 1; padding: 15px;">Ajukan Jadwal Ulang</button>
            </div>
        </div>
    </div>
</div>
@endsection