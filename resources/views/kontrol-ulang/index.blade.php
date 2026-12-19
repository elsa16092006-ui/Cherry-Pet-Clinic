@extends('layouts.admin')

@section('title', 'Kontrol Ulang')

@section('content')
<div class="page-header">
    <div>
        <h2>Kontrol Ulang</h2>
        <p style="color: var(--text-muted); margin-top: 5px; font-size: 14px;">Jadwal kontrol yang akan datang</p>
    </div>
    <a href="/kontrol-ulang/create" class="btn-primary">+ Atur Jadwal Baru</a>
</div>

<!-- Tabs -->
<div class="tabs">
    <button class="tab-btn">Hari ini</button>
    <button class="tab-btn">Terlambat</button>
    <button class="tab-btn active">Mendatang</button>
</div>

<!-- Table -->
<table class="data-table">
    <thead>
        <tr>
            <th>Hewan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Alasan kontrol</th>
            <th>Pengingat</th>
            <th style="text-align: right;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <!-- Row 1: Rio (Hardcoded untuk M2) -->
        <tr>
            <td>
                <div class="pet-info">
                    <div class="pet-avatar"><i class="fa-solid fa-cat"></i></div>
                    <div>
                        <span class="pet-name">Rio</span>
                        <span class="pet-owner">Pak Andi</span>
                    </div>
                </div>
            </td>
            <td>Kamis, 12 Nov 2026</td>
            <td>09.00</td>
            <td>Cek hasil pengobatan</td>
            <td><span class="badge badge-success">Pengingat terkirim</span></td>
            <td style="text-align: right;">
                <a href="/kontrol-ulang/1/edit" class="btn-outline">Ubah</a>
            </td>
        </tr>
        
        <!-- Row 2: Cleo (Hardcoded untuk M2) -->
        <tr>
            <td>
                <div class="pet-info">
                    <div class="pet-avatar"><i class="fa-solid fa-cat"></i></div>
                    <div>
                        <span class="pet-name">Cleo</span>
                        <span class="pet-owner">Ibu Ratna</span>
                    </div>
                </div>
            </td>
            <td>Jumat, 13 Nov 2026</td>
            <td>10.30</td>
            <td>Suntik vaksin lanjutan</td>
            <td><span class="badge badge-gray">Pengingat terjadwal</span></td>
            <td style="text-align: right;">
                <a href="/kontrol-ulang/2/edit" class="btn-outline">Ubah</a>
            </td>
        </tr>
    </tbody>
</table>

<p style="color: var(--text-muted); font-size: 13px; margin-top: 15px;">Menampilkan 2 dari 8 jadwal</p>
@endsection