@extends('layouts.admin')

@section('judul', 'Stok Obat & Alkes - Cherry Pet Clinic')

@section('isi')
<style>
    .main .topbar { padding: 10px 22px !important; min-height: auto !important; }
    .main .topbar h1, .main .topbar h2, .topbar-title { font-size: 15px !important; }
    .main .content { padding: 14px 22px !important; font-size: 12.5px !important; }

    .fg-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
    .fg-top h1 { font-size: 20px; font-weight: 700; color: #1E293B; line-height: 1.2; margin-bottom: 2px; }
    .fg-top p { font-size: 12px; color: #64748B; }
    .fg-top-actions { display: flex; flex-wrap: wrap; gap: 7px; align-items: center; }

    .fg-btn-marun {
        background: #A64B59; color: #fff; border: none; border-radius: 8px;
        padding: 8px 14px; font-size: 12px; font-weight: 600; cursor: pointer;
        font-family: 'Poppins', sans-serif; white-space: nowrap; text-decoration: none;
        display: inline-flex; align-items: center;
    }
    .fg-btn-marun:hover { background: #923E4B; }

    .fg-btn-outline {
        background: #fff; color: #A64B59; border: 1px solid #A64B59; border-radius: 8px;
        padding: 7.5px 12px; font-size: 12px; font-weight: 600; text-decoration: none;
        display: inline-flex; align-items: center; white-space: nowrap;
    }
    .fg-btn-outline:hover { background: #FDF2F4; }

    .fg-tabs { display: flex; gap: 6px; margin-bottom: 10px; }
    .fg-tab {
        padding: 6px 14px; border-radius: 999px; border: 1px solid #CBD5E1; background: #fff;
        color: #334155; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;
    }
    .fg-tab.aktif { background: #3B5980; border-color: #3B5980; color: #fff; }

    .fg-search-wrap { margin-bottom: 12px; }
    .fg-search {
        width: 280px; max-width: 100%; padding: 7.5px 14px; border: 1px solid #CBD5E1;
        border-radius: 999px; font-size: 12px; font-family: 'Poppins', sans-serif; background: #fff; color: #1E293B;
    }

    .fg-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; }
    .fg-table-wrap { overflow-x: auto; }
    .fg-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .fg-table th {
        text-align: left; padding: 9.5px 14px; background: #EEF2F7; color: #475569;
        font-weight: 600; font-size: 11.5px; border-bottom: 1px solid #E2E8F0; white-space: nowrap;
    }
    .fg-table td { padding: 10.5px 14px; border-bottom: 1px solid #F1F5F9; vertical-align: middle; color: #1E293B; }
    .fg-table tr:last-child td { border-bottom: none; }

    .fg-stok-num { font-weight: 700; font-size: 12px; color: #0F172A; }
    .fg-stok-sat { font-weight: 400; color: #334155; }
    .fg-bar { width: 92px; height: 4.5px; background: #E2E8F0; border-radius: 999px; overflow: hidden; margin-top: 4px; }
    .fg-bar > i { display: block; height: 100%; border-radius: 999px; }
    .fg-bar-ok { background: #16A34A; }
    .fg-bar-warn { background: #D97706; }
    .fg-bar-empty { background: #E11D48; width: 0%; }

    .fg-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
    .fg-badge-ok { background: #DCFCE7; color: #15803D; }
    .fg-badge-warn { background: #FEF3C7; color: #B45309; }
    .fg-badge-empty { background: #FFE4E6; color: #BE123C; }

    .fg-aksi { display: flex; gap: 5px; align-items: center; }
    .fg-btn-edit {
        background: #fff; color: #334155; border: 1px solid #CBD5E1; border-radius: 7px;
        padding: 4px 9px; font-size: 11.5px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;
    }
    .fg-btn-edit:hover { background: #F8FAFC; }
    .fg-btn-del {
        background: #fff; color: #BE123C; border: 1px solid #FECDD3; border-radius: 7px;
        padding: 4px 9px; font-size: 11.5px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;
    }
    .fg-btn-del:hover { background: #FFF1F2; }

    .fg-alert-ok { background: #ECFDF3; border: 1px solid #ABEFC6; color: #067647; padding: 8px 12px; border-radius: 8px; margin-bottom: 10px; font-size: 12px; }
    .fg-alert-err { background: #FEF3F2; border: 1px solid #FECDCA; color: #B42318; padding: 8px 12px; border-radius: 8px; margin-bottom: 10px; font-size: 12px; }
    .fg-alert-err ul { margin-left: 16px; }

    .fg-modal {
        display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, .45);
        z-index: 1000; align-items: center; justify-content: center; padding: 14px;
    }
    .fg-modal.buka { display: flex; }
    .fg-modal-card {
        background: #fff; border-radius: 12px; width: 100%; max-width: 470px;
        padding: 18px 20px; box-shadow: 0 20px 50px rgba(0,0,0,.2);
    }
    .fg-modal-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .fg-modal-head h2 { font-size: 15px; font-weight: 700; color: #1E293B; }
    .fg-modal-close { background: none; border: none; font-size: 19px; cursor: pointer; color: #64748B; }
    .fg-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 10px; }
    .fg-field { display: flex; flex-direction: column; gap: 3px; }
    .fg-field.full { grid-column: 1 / -1; }
    .fg-field label { font-size: 11.5px; font-weight: 600; color: #475569; }
    .fg-field input {
        padding: 7.5px 10px; border: 1px solid #CBD5E1; border-radius: 8px;
        font-size: 12px; font-family: 'Poppins', sans-serif; color: #1E293B;
    }
    .fg-modal-foot { display: flex; justify-content: flex-end; gap: 7px; margin-top: 12px; }
    .fg-btn-cancel {
        background: #fff; color: #475569; border: 1px solid #CBD5E1; border-radius: 8px;
        padding: 8px 13px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;
    }
</style>

<div class="fg-top">
    <div>
        <h1>Stok Obat dan Alat Kesehatan</h1>
        <p>Lihat sisa barang. Yang hampir habis bisa langsung dipesan.</p>
    </div>
    <div class="fg-top-actions">
        <a href="{{ route('stok-kasir.mutasi.index') }}" class="fg-btn-outline">Catat Barang Masuk (Mutasi)</a>
        <button type="button" class="fg-btn-marun" onclick="bukaModalTambah()">+ Tambah Barang</button>
    </div>
</div>

@if (session('success'))
    <div class="fg-alert-ok">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="fg-alert-err">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="fg-tabs">
    <button type="button" class="fg-tab aktif" data-filter="obat" onclick="filterTab('obat', this)">Obat</button>
    <button type="button" class="fg-tab" data-filter="alkes" onclick="filterTab('alkes', this)">Alat kesehatan</button>
    <button type="button" class="fg-tab" data-filter="semua" onclick="filterTab('semua', this)">Semua</button>
</div>

<div class="fg-search-wrap">
    <input type="search" id="fg-cari" class="fg-search" placeholder="Cari nama obat" oninput="terapkanFilter()">
</div>

<div class="fg-card">
    <div class="fg-table-wrap">
        <table class="fg-table" id="fg-tabel">
            <thead>
                <tr>
                    <th>Nama barang</th>
                    <th>Sisa stok</th>
                    <th>Keterangan</th>
                    <th>Harga jual</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $barang)
                    @php
                        $stok = (int) $barang->stok_saat_ini;
                        $menipis = $service->isStokMenipis($barang);
                        $patokan = max((int) $barang->stok_minimum * 2, $stok, 1);
                        $persen = $stok <= 0 ? 0 : min(100, max(12, (int) round(($stok / $patokan) * 100)));
                    @endphp
                    <tr data-kategori="{{ strtolower($barang->kategori) }}" data-nama="{{ strtolower($barang->nama_barang) }}">
                        <td style="font-weight: 600;">{{ $barang->nama_barang }}</td>
                        <td>
                            <div class="fg-stok-num">{{ $stok }} <span class="fg-stok-sat">{{ $barang->satuan }}</span></div>
                            <div class="fg-bar">
                                @if ($stok <= 0)
                                    <i class="fg-bar-empty"></i>
                                @elseif ($menipis)
                                    <i class="fg-bar-warn" style="width: {{ $persen }}%;"></i>
                                @else
                                    <i class="fg-bar-ok" style="width: {{ $persen }}%;"></i>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if ($stok <= 0)
                                <span class="fg-badge fg-badge-empty">Habis</span>
                            @elseif ($menipis)
                                <span class="fg-badge fg-badge-warn">Hampir habis</span>
                            @else
                                <span class="fg-badge fg-badge-ok">Aman</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format((float) $barang->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            <div class="fg-aksi">
                                <button
                                    type="button"
                                    class="fg-btn-edit"
                                    data-action="{{ route('stok-kasir.barang.update', $barang) }}"
                                    data-nama="{{ $barang->nama_barang }}"
                                    data-kategori="{{ $barang->kategori }}"
                                    data-satuan="{{ $barang->satuan }}"
                                    data-harga="{{ $barang->harga_jual }}"
                                    data-stok="{{ $barang->stok_saat_ini }}"
                                    data-minimum="{{ $barang->stok_minimum }}"
                                    onclick="bukaModalEdit(this)"
                                >Edit</button>
                                <form action="{{ route('stok-kasir.barang.destroy', $barang) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="fg-btn-del">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748B;">Belum ada data barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Barang -->
<div class="fg-modal" id="modal-tambah">
    <div class="fg-modal-card">
        <div class="fg-modal-head">
            <h2>Tambah Barang</h2>
            <button type="button" class="fg-modal-close" onclick="tutupModal('modal-tambah')">&times;</button>
        </div>
        <form action="{{ route('stok-kasir.barang.store') }}" method="POST">
            @csrf
            <div class="fg-grid">
                <div class="fg-field full">
                    <label>Nama barang</label>
                    <input type="text" name="nama_barang" placeholder="Contoh: Amoxicillin 50 mg" value="{{ old('nama_barang') }}" required>
                </div>
                <div class="fg-field">
                    <label>Kategori</label>
                    <input type="text" name="kategori" placeholder="obat / alkes" value="{{ old('kategori') }}" required>
                </div>
                <div class="fg-field">
                    <label>Satuan</label>
                    <input type="text" name="satuan" placeholder="pcs, botol, box" value="{{ old('satuan') }}" required>
                </div>
                <div class="fg-field">
                    <label>Harga jual</label>
                    <input type="number" name="harga_jual" step="0.01" min="0" value="{{ old('harga_jual') }}" required>
                </div>
                <div class="fg-field">
                    <label>Stok awal</label>
                    <input type="number" name="stok_saat_ini" min="0" value="{{ old('stok_saat_ini', 0) }}">
                </div>
                <div class="fg-field full">
                    <label>Stok minimum</label>
                    <input type="number" name="stok_minimum" min="0" value="{{ old('stok_minimum', 5) }}" required>
                </div>
            </div>
            <div class="fg-modal-foot">
                <button type="button" class="fg-btn-cancel" onclick="tutupModal('modal-tambah')">Batal</button>
                <button type="submit" class="fg-btn-marun">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Barang -->
<div class="fg-modal" id="modal-edit">
    <div class="fg-modal-card">
        <div class="fg-modal-head">
            <h2>Update Data Barang</h2>
            <button type="button" class="fg-modal-close" onclick="tutupModal('modal-edit')">&times;</button>
        </div>
        <form id="form-modal-edit" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="fg-grid">
                <div class="fg-field full">
                    <label>Nama barang</label>
                    <input type="text" id="m-edit-nama" name="nama_barang" required>
                </div>
                <div class="fg-field">
                    <label>Kategori</label>
                    <input type="text" id="m-edit-kategori" name="kategori" required>
                </div>
                <div class="fg-field">
                    <label>Satuan</label>
                    <input type="text" id="m-edit-satuan" name="satuan" required>
                </div>
                <div class="fg-field">
                    <label>Harga jual</label>
                    <input type="number" id="m-edit-harga" name="harga_jual" step="0.01" min="0" required>
                </div>
                <div class="fg-field">
                    <label>Stok saat ini</label>
                    <input type="number" id="m-edit-stok" name="stok_saat_ini" min="0">
                </div>
                <div class="fg-field full">
                    <label>Stok minimum</label>
                    <input type="number" id="m-edit-minimum" name="stok_minimum" min="0" required>
                </div>
            </div>
            <div class="fg-modal-foot">
                <button type="button" class="fg-btn-cancel" onclick="tutupModal('modal-edit')">Batal</button>
                <button type="submit" class="fg-btn-marun">Update Barang</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let tabAktif = 'obat';

    function filterTab(mode, btn) {
        tabAktif = mode;
        document.querySelectorAll('.fg-tab').forEach(el => el.classList.remove('aktif'));
        if (btn) btn.classList.add('aktif');
        const inputCari = document.getElementById('fg-cari');
        if (inputCari) {
            inputCari.placeholder = mode === 'alkes' ? 'Cari nama alat' : 'Cari nama obat';
        }
        terapkanFilter();
    }

    function terapkanFilter() {
        const q = (document.getElementById('fg-cari')?.value || '').trim().toLowerCase();
        const rows = document.querySelectorAll('#fg-tabel tbody tr[data-kategori]');
        let terlihat = 0;

        rows.forEach(row => {
            const kat = row.dataset.kategori || '';
            const nama = row.dataset.nama || '';

            let cocokTab = true;
            if (tabAktif === 'obat') cocokTab = kat.includes('obat');
            else if (tabAktif === 'alkes') cocokTab = kat.includes('alkes') || kat.includes('alat');

            const cocokCari = !q || nama.includes(q) || kat.includes(q);
            const tampil = cocokTab && cocokCari;
            row.style.display = tampil ? '' : 'none';
            if (tampil) terlihat++;
        });

        let emptyRow = document.getElementById('fg-empty-filter');
        if (!terlihat && rows.length > 0) {
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.id = 'fg-empty-filter';
                emptyRow.innerHTML = '<td colspan="5" style="text-align:center;color:#64748B;">Tidak ada barang di tab ini. Klik "Semua" untuk melihat semua data.</td>';
                document.querySelector('#fg-tabel tbody').appendChild(emptyRow);
            }
            emptyRow.style.display = '';
        } else if (emptyRow) {
            emptyRow.style.display = 'none';
        }
    }

    function bukaModalTambah() {
        document.getElementById('modal-tambah').classList.add('buka');
    }

    function bukaModalEdit(btn) {
        const form = document.getElementById('form-modal-edit');
        form.action = btn.dataset.action || '';
        document.getElementById('m-edit-nama').value = btn.dataset.nama || '';
        document.getElementById('m-edit-kategori').value = btn.dataset.kategori || '';
        document.getElementById('m-edit-satuan').value = btn.dataset.satuan || '';
        document.getElementById('m-edit-harga').value = btn.dataset.harga || 0;
        document.getElementById('m-edit-stok').value = btn.dataset.stok || 0;
        document.getElementById('m-edit-minimum').value = btn.dataset.minimum || 0;
        document.getElementById('modal-edit').classList.add('buka');
    }

    function tutupModal(id) {
        document.getElementById(id)?.classList.remove('buka');
    }

    document.querySelectorAll('.fg-modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('buka');
        });
    });

    document.addEventListener('DOMContentLoaded', terapkanFilter);
</script>
@endpush    