@extends('layouts.admin')

@section('judul', 'Catat Barang Masuk & Mutasi - Cherry Pet Clinic')

@section('isi')
<style>
    .main { flex: 1 1 auto !important; min-width: 0 !important; width: auto !important; margin-left: 0 !important; }
    .main .topbar { padding: 10px 22px !important; min-height: auto !important; }
    .main .topbar h1, .main .topbar h2, .topbar-title { font-size: 15px !important; }
    .main .content { padding: 14px 22px !important; font-size: 12.5px !important; }

    .mt-back {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 11.5px; color: #64748B; text-decoration: none; margin-bottom: 4px;
    }
    .mt-back:hover { color: #1E293B; }

    .mt-head { margin-bottom: 10px; }
    .mt-head h1 { font-size: 20px; font-weight: 700; color: #1E293B; line-height: 1.2; margin-bottom: 2px; }
    .mt-head p { font-size: 12px; color: #64748B; }

    .mt-card {
        background: #fff; border: 1px solid #CBD5E1; border-radius: 12px;
        padding: 14px 18px; max-width: 740px; margin-bottom: 14px;
    }
    .mt-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 9px 14px; }
    @media (max-width: 680px) { .mt-grid { grid-template-columns: 1fr; } }

    .mt-field { display: flex; flex-direction: column; gap: 3px; }
    .mt-field.full { grid-column: 1 / -1; }
    .mt-field label { font-size: 11.5px; font-weight: 600; color: #334155; }
    .mt-req { color: #BE123C; }
    .mt-opt { color: #94A3B8; font-weight: 400; font-size: 11px; }

    .mt-input, .mt-select {
        width: 100%; padding: 7px 11px; border: 1px solid #CBD5E1; border-radius: 8px;
        font-size: 12px; font-family: 'Poppins', sans-serif; color: #1E293B; background: #fff;
    }
    .mt-input:focus, .mt-select:focus { outline: none; border-color: #A64B59; }

    .mt-check-title {
        font-size: 12px; font-weight: 700; color: #A64B59;
        margin: 12px 0 7px; padding-top: 10px; border-top: 1px solid #F1F5F9;
    }
    .mt-check-list { display: flex; flex-direction: column; gap: 5px; }
    .mt-check-item {
        display: flex; align-items: center; gap: 8px;
        background: #F1F5F9; border-radius: 8px; padding: 6px 10px;
        font-size: 11.5px; color: #334155; cursor: pointer;
    }
    .mt-check-item input { width: 13px; height: 13px; accent-color: #3B5980; cursor: pointer; }

    .mt-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 12px; }
    .mt-btn-batal {
        background: #fff; color: #1E293B; border: 1px solid #CBD5E1; border-radius: 8px;
        padding: 8px 12px; font-size: 12px; font-weight: 600; text-align: center; text-decoration: none;
    }
    .mt-btn-batal:hover { background: #F8FAFC; }
    .mt-btn-simpan {
        background: #A64B59; color: #fff; border: none; border-radius: 8px;
        padding: 8px 12px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;
    }
    .mt-btn-simpan:hover { background: #923E4B; }

    .mt-alert-err { background: #FEF3F2; border: 1px solid #FECDCA; color: #B42318; padding: 8px 12px; border-radius: 8px; margin-bottom: 10px; font-size: 12px; max-width: 740px; }
    .mt-alert-err ul { margin-left: 16px; }

    .mt-table-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; max-width: 960px; }
    .mt-table-head { padding: 10px 14px; border-bottom: 1px solid #E2E8F0; }
    .mt-table-head h2 { font-size: 13px; font-weight: 700; color: #1E293B; }
    .mt-table-wrap { overflow-x: auto; }
    .mt-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .mt-table th { text-align: left; padding: 7.5px 12px; background: #F1F5F9; color: #475569; font-weight: 600; font-size: 11px; white-space: nowrap; }
    .mt-table td { padding: 8px 12px; border-bottom: 1px solid #F1F5F9; color: #1E293B; }
    .mt-badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10.5px; font-weight: 600; text-transform: capitalize; }
    .mt-masuk { background: #DCFCE7; color: #15803D; }
    .mt-keluar { background: #FFE4E6; color: #BE123C; }
    .mt-penyesuaian { background: #FEF3C7; color: #B45309; }

    .mt-modal {
        position: fixed; inset: 0; background: rgba(15, 23, 42, .5);
        display: flex; align-items: center; justify-content: center; z-index: 1000; padding: 16px;
    }
    .mt-modal-box {
        background: #fff; border-radius: 14px; width: 100%; max-width: 390px;
        padding: 18px 20px; text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,.22);
    }
    .mt-check-circle {
        width: 42px; height: 42px; border-radius: 50%; background: #DCFCE7; color: #16A34A;
        display: flex; align-items: center; justify-content: center; margin: 0 auto 8px; font-size: 19px; font-weight: 700;
    }
    .mt-modal-box h3 { font-size: 15.5px; font-weight: 700; color: #0F172A; margin-bottom: 2px; }
    .mt-modal-box p { font-size: 11.5px; color: #64748B; margin-bottom: 10px; }
    .mt-summary { background: #FDF2F4; border-radius: 10px; padding: 9px 12px; margin-bottom: 12px; font-size: 12px; }
    .mt-summary-row { display: flex; justify-content: space-between; padding: 2.5px 0; }
    .mt-summary-row span:first-child { color: #64748B; }
    .mt-summary-row span:last-child { font-weight: 700; color: #0F172A; }
    .mt-modal-btns { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
</style>

<a href="{{ route('stok-kasir.barang.index') }}" class="mt-back">&lsaquo; Kembali ke daftar</a>

<div class="mt-head">
    <h1>Catat Barang Masuk</h1>
    <p>Tambahkan stok setelah barang pesanan tiba atau catat mutasi stok.</p>
</div>

@if ($errors->any())
    <div class="mt-alert-err">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('stok-kasir.mutasi.store') }}" method="POST" class="mt-card">
    @csrf
    <div class="mt-grid">
        <div class="mt-field">
            <label>Barang / pesanan yang tiba <span class="mt-req">*</span></label>
            <select class="mt-select" name="id_barang" required>
                <option value="">-- Pilih Barang --</option>
                @foreach ($barangs as $barang)
                    <option value="{{ $barang->id_barang }}" @selected(old('id_barang') == $barang->id_barang)>
                        {{ $barang->nama_barang }} (Stok: {{ $barang->stok_saat_ini }} {{ $barang->satuan }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mt-field">
            <label>Tipe mutasi <span class="mt-req">*</span></label>
            <select class="mt-select" name="tipe" required>
                <option value="masuk" @selected(old('tipe', 'masuk') === 'masuk')>Masuk (Barang tiba)</option>
                <option value="keluar" @selected(old('tipe') === 'keluar')>Keluar</option>
                <option value="penyesuaian" @selected(old('tipe') === 'penyesuaian')>Penyesuaian</option>
            </select>
        </div>

        <div class="mt-field">
            <label>Jumlah diterima <span class="mt-req">*</span></label>
            <input class="mt-input" type="number" name="jumlah" min="1" placeholder="Contoh: 20" value="{{ old('jumlah') }}" required>
        </div>

        <div class="mt-field">
            <label>Tipe referensi <span class="mt-opt">(Opsional)</span></label>
            <input class="mt-input" type="text" name="ref_tipe" placeholder="Contoh: pesanan, manual" value="{{ old('ref_tipe', 'manual') }}">
        </div>

        <div class="mt-field full">
            <label>ID referensi / catatan <span class="mt-opt">(Opsional)</span></label>
            <input class="mt-input" type="text" name="ref_id" placeholder="Contoh: P-012" value="{{ old('ref_id') }}">
        </div>
    </div>

    <div class="mt-check-title">Cek sebelum menyimpan</div>
    <div class="mt-check-list">
        <label class="mt-check-item">
            <input type="checkbox" checked>
            <span>Jumlah sama dengan nota</span>
        </label>
        <label class="mt-check-item">
            <input type="checkbox" checked>
            <span>Kemasan tidak rusak atau bocor</span>
        </label>
        <label class="mt-check-item">
            <input type="checkbox">
            <span>Tanggal kedaluwarsa sudah dicek dan dicatat</span>
        </label>
    </div>

    <div class="mt-actions">
        <a href="{{ route('stok-kasir.barang.index') }}" class="mt-btn-batal">Batal</a>
        <button type="submit" class="mt-btn-simpan">Simpan Stok Masuk</button>
    </div>
</form>

<div class="mt-table-card">
    <div class="mt-table-head">
        <h2>Riwayat Mutasi</h2>
    </div>
    <div class="mt-table-wrap">
        <table class="mt-table">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>Saldo Sesudah</th>
                    <th>Referensi</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mutasis as $mutasi)
                    @php
                        $cls = match($mutasi->tipe) {
                            'masuk' => 'mt-masuk',
                            'keluar' => 'mt-keluar',
                            default => 'mt-penyesuaian',
                        };
                    @endphp
                    <tr>
                        <td style="font-weight: 600;">{{ $mutasi->barang->nama_barang ?? '-' }}</td>
                        <td><span class="mt-badge {{ $cls }}">{{ $mutasi->tipe }}</span></td>
                        <td>{{ $mutasi->jumlah }}</td>
                        <td>{{ $mutasi->saldo_akhir }}</td>
                        <td>
                            {{ $mutasi->ref_tipe ?? '-' }}
                            @if (!empty($mutasi->ref_id))
                                (#{{ $mutasi->ref_id }})
                            @endif
                        </td>
                        <td>{{ $mutasi->waktu ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748B;">Belum ada riwayat mutasi stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (session('success'))
    @php $terakhir = $mutasis->first(); @endphp
    <div class="mt-modal" id="modal-sukses-mutasi">
        <div class="mt-modal-box">
            <div class="mt-check-circle">&#10003;</div>
            <h3>Stok Berhasil Ditambah</h3>
            <p>{{ session('success') }}</p>
            @if ($terakhir)
                <div class="mt-summary">
                    <div class="mt-summary-row"><span>Barang</span><span>{{ $terakhir->barang->nama_barang ?? '-' }}</span></div>
                    <div class="mt-summary-row"><span>Tipe</span><span>{{ $terakhir->tipe }}</span></div>
                    <div class="mt-summary-row"><span>Jumlah</span><span>{{ $terakhir->jumlah }}</span></div>
                    <div class="mt-summary-row"><span>Stok sekarang</span><span>{{ $terakhir->saldo_akhir }}</span></div>
                </div>
            @endif
            <div class="mt-modal-btns">
                <button type="button" class="mt-btn-batal" onclick="document.getElementById('modal-sukses-mutasi').style.display='none'">Catat Lagi</button>
                <a href="{{ route('stok-kasir.barang.index') }}" class="mt-btn-simpan" style="text-decoration:none;display:inline-flex;align-items:center;justify-content:center;">Lihat Stok</a>
            </div>
        </div>
    </div>
@endif
@endsection