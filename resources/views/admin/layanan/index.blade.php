@extends('layouts.admin')

@section('judul', 'Informasi Layanan - Cherry Pet Clinic')

@section('isi')
    <div class="layanan-header">
        <div>
            <h1 class="layanan-judul">Informasi Layanan</h1>
            <p class="layanan-sub">Kelola layanan yang ditampilkan di website klinik.</p>
        </div>
        <div class="layanan-aksi">
            <a href="/" class="btn-outline" target="_blank">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" x2="21" y1="14" y2="3"/></svg>
                Lihat di Website
            </a>
            <button class="btn-primary" onclick="bukaModalTambah()">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                Tambah Layanan
            </button>
        </div>
    </div>

    <div class="layanan-tabel-wrapper">
        <table class="layanan-tabel">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Nama Layanan</th>
                    <th>Deskripsi</th>
                    <th style="width:120px;">Harga</th>
                    <th style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layanan as $l)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="layanan-nama">{{ $l->nama_layanan }}</td>
                        <td class="layanan-deskripsi">{{ $l->deskripsi }}</td>
                        <td class="layanan-harga">Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                        <td>
                            <div class="layanan-aksi-tombol">
                                <button class="btn-ikon btn-edit" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                </button>
                                <button class="btn-ikon btn-hapus" title="Hapus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center; padding:40px; color:#667388;">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <style>
        .layanan-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; gap: 16px; }
        .layanan-judul { font-size: 24px; font-weight: 700; color: #2F3B52; margin-bottom: 4px; }
        .layanan-sub { font-size: 13px; color: #667388; }
        .layanan-aksi { display: flex; gap: 12px; flex-shrink: 0; }
        .btn-outline, .btn-primary {
            display: flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 10px;
            font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none;
            font-family: 'Poppins', sans-serif; transition: all .2s; border: 1px solid transparent;
        }
        .btn-outline { background: #fff; border-color: #A64B59; color: #A64B59; }
        .btn-outline:hover { background: #FAEEF0; }
        .btn-primary { background: #A64B59; color: #fff; }
        .btn-primary:hover { background: #9E2A3B; }
        .layanan-tabel-wrapper { background: #fff; border: 1px solid #CBD6EA; border-radius: 14px; overflow: hidden; }
        .layanan-tabel { width: 100%; border-collapse: collapse; }
        .layanan-tabel th { background: #EAF0F7; padding: 14px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #2F3B52; border-bottom: 1px solid #CBD6EA; }
        .layanan-tabel td { padding: 14px 16px; border-bottom: 1px solid #EAF0F7; font-size: 14px; color: #2F3B52; vertical-align: middle; }
        .layanan-tabel tr:last-child td { border-bottom: none; }
        .layanan-nama { font-weight: 600; }
        .layanan-deskripsi { color: #667388; max-width: 320px; }
        .layanan-harga { font-weight: 500; }
        .layanan-aksi-tombol { display: flex; gap: 8px; }
        .btn-ikon {
            width: 34px; height: 34px; border-radius: 8px; border: none; cursor: pointer;
            display: grid; place-items: center; transition: all .2s;
        }
        .btn-edit { background: #EAF0F7; color: #456E9C; }
        .btn-edit:hover { background: #456E9C; color: #fff; }
        .btn-hapus { background: #FAEEF0; color: #9E2A3B; }
        .btn-hapus:hover { background: #9E2A3B; color: #fff; }
    </style>

    @include('partials.notifikasi')
@endsection