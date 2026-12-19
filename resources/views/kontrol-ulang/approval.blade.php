@extends('layouts.admin')
@section('title', 'Approval Reschedule')

@section('content')
<div class="page-header">
    <div>
        <h2>Permintaan Jadwal Ulang</h2>
        <p style="color: var(--text-muted); margin-top: 5px; font-size: 14px;">Daftar permintaan perubahan jadwal dari pemilik hewan</p>
    </div>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>Hewan</th>
            <th>Jadwal Lama</th>
            <th>Jadwal Baru</th>
            <th>Alasan</th>
            <th>Status</th>
            <th style="text-align: right;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                <div class="pet-info">
                    <div class="pet-avatar"><i class="fa-solid fa-cat"></i></div>
                    <div>
                        <span class="pet-name">Molly</span>
                        <span class="pet-owner">Ibu Rina</span>
                    </div>
                </div>
            </td>
            <td>30 Okt 2026</td>
            <td>12 Nov 2026</td>
            <td>Pemilik minta jadwal lain</td>
            <td><span class="badge" style="background: #fefcbf; color: #744210;">Menunggu</span></td>
            <td style="text-align: right;">
                <button class="btn-primary" style="padding: 6px 12px; font-size: 12px; margin-right: 5px;">Setujui</button>
                <button class="btn-outline" style="padding: 6px 12px; font-size: 12px;">Tolak</button>
            </td>
        </tr>
    </tbody>
</table>
@endsections