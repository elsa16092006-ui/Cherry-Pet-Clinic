@extends('layouts.pet-owner')
@section('title', 'Cek Jadwal Kontrol')

@section('content')
<div style="background: var(--primary); border-radius: 24px; padding: 60px; display: flex; gap: 60px; align-items: center; color: white; max-width: 1000px; margin: 0 auto;">
    <div style="flex: 1;">
        <span style="background: white; color: var(--primary); padding: 6px 16px; border-radius: 20px; font-weight: 600; font-size: 12px; text-transform: uppercase;">Kontrol Ulang</span>
        <h1 style="font-size: 36px; margin: 20px 0; line-height: 1.3;">Sudah periksa? Cek jadwal kontrol tanpa login.</h1>
        <ul style="list-style: none; padding: 0; font-size: 15px; opacity: 0.9;">
            <li style="margin-bottom: 12px;"><i class="fa-solid fa-check"></i> Masukkan kode reservasi dan nomor HP</li>
            <li style="margin-bottom: 12px;"><i class="fa-solid fa-check"></i> Lihat tanggal, jam, dan dokter kontrol</li>
            <li><i class="fa-solid fa-check"></i> Konfirmasi hadir atau ajukan jadwal ulang</li>
        </ul>
    </div>
    
    <div style="background: white; padding: 30px; border-radius: 16px; width: 320px; color: var(--text-main);">
        <h2 style="margin-top: 0; font-size: 20px;">Cek jadwal kontrol</h2>
        <form action="/kontrol-ulang/verifikasi" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Kode Reservasi</label>
                <input type="text" name="kode_reservasi" placeholder="RES-20261030-006" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; box-sizing: border-box; font-family: 'Poppins';">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Nomor HP</label>
                <input type="text" name="nomor_hp" placeholder="08xx-xxxx-xxxx" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; box-sizing: border-box; font-family: 'Poppins';">
            </div>
            <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; font-size: 14px;">Cek Jadwal Kontrol</button>
        </form>
    </div>
</div>
@endsection