@extends('layouts.admin')

@section('judul', 'Informasi Layanan - Cherry Pet Clinic')

@section('isi')
    <div class="layanan-header">
        <div>
            <h1 class="layanan-judul">Informasi Layanan</h1>
            <p class="layanan-sub">Kelola layanan yang ditampilkan di website klinik. Harga hanya terlihat oleh admin/staf.</p>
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
                                <button type="button" class="btn-ikon btn-edit" title="Edit"
                                    onclick='bukaModalEdit({{ $l->id_layanan }}, @json($l->nama_layanan), @json($l->deskripsi), {{ $l->harga }})'>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                </button>
                                <button type="button" class="btn-ikon btn-hapus" title="Hapus"
                                    onclick='bukaModalHapus({{ $l->id_layanan }}, @json($l->nama_layanan))'>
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
        .btn-ikon { width: 34px; height: 34px; border-radius: 8px; border: none; cursor: pointer; display: grid; place-items: center; transition: all .2s; }
        .btn-edit { background: #EAF0F7; color: #456E9C; }
        .btn-edit:hover { background: #456E9C; color: #fff; }
        .btn-hapus { background: #FAEEF0; color: #9E2A3B; }
        .btn-hapus:hover { background: #9E2A3B; color: #fff; }

        /* ===== Modal Form ===== */
        .modal-form-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 999; align-items: center; justify-content: center; padding: 20px; }
        .modal-form-overlay.aktif { display: flex; }
        .modal-form-box { background: #fff; border-radius: 14px; padding: 28px 32px; width: 100%; max-width: 480px; box-shadow: 0 10px 40px rgba(0,0,0,.2); }
        .modal-form-head { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
        .modal-form-head h3 { font-size: 18px; font-weight: 700; color: #2F3B52; }
        .modal-form-head p { font-size: 13px; color: #667388; margin-top: 2px; }
        .modal-form-close { background: none; border: none; color: #667388; cursor: pointer; padding: 4px; display: grid; place-items: center; }
        .modal-form-close:hover { color: #2F3B52; }
        .form-grup { margin-bottom: 18px; }
        .form-grup label { display: block; font-size: 13px; font-weight: 600; color: #2F3B52; margin-bottom: 6px; }
        .form-input { width: 100%; padding: 12px 14px; border: 1px solid #CBD6EA; border-radius: 10px; font-size: 14px; font-family: 'Poppins', sans-serif; color: #2F3B52; background: #fff; transition: border-color .2s; }
        .form-input:focus { outline: none; border-color: #A64B59; }
        .form-textarea { resize: vertical; min-height: 80px; }
        .form-hint { font-size: 12px; color: #667388; margin-top: 6px; }
        .form-error { font-size: 12px; color: #9E2A3B; margin-top: 6px; }
        .modal-form-aksi { display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px; }
        .modal-form-aksi button { padding: 12px 24px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; transition: all .2s; }
        .btn-batal { background: #fff; border: 1px solid #CBD6EA; color: #2F3B52; }
        .btn-batal:hover { background: #F6F7F9; }
        .btn-simpan { background: #A64B59; border: none; color: #fff; }
        .btn-simpan:hover { background: #9E2A3B; }

        .modal-hapus-ikon {
            width:64px; height:64px; border-radius:50%; background:#FAEEF0; color:#9E2A3B;
            display:grid; place-items:center; margin:0 auto;
        }
    </style>

    {{-- Form Tambah Layanan --}}
    <div class="modal-form-overlay" id="modal-tambah">
        <div class="modal-form-box">
            <div class="modal-form-head">
                <div>
                    <h3>Tambah Layanan</h3>
                    <p>Layanan baru akan tampil di website klinik.</p>
                </div>
                <button type="button" class="modal-form-close" onclick="tutupModalTambah()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.layanan.store') }}">
                @csrf
                <div class="form-grup">
                    <label for="nama_layanan">Nama Layanan</label>
                    <input type="text" name="nama_layanan" id="nama_layanan" class="form-input" placeholder="Contoh: Grooming" value="{{ old('nama_layanan') }}">
                    @error('nama_layanan')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-grup">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-input form-textarea" rows="3" placeholder="Tulis penjelasan singkat tentang layanan">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-grup">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga" class="form-input" placeholder="Contoh: 75000" value="{{ old('harga') }}">
                    <p class="form-hint">Hanya untuk staff/admin, tidak ditampilkan di website.</p>
                    @error('harga')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="modal-form-aksi">
                    <button type="button" class="btn-batal" onclick="tutupModalTambah()">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Form Edit Layanan --}}
    <div class="modal-form-overlay" id="modal-edit">
        <div class="modal-form-box">
            <div class="modal-form-head">
                <div>
                    <h3>Edit Layanan</h3>
                    <p>Perubahan akan langsung tampil di website klinik.</p>
                </div>
                <button type="button" class="modal-form-close" onclick="tutupModalEdit()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
                </button>
            </div>
            <form method="POST" id="form-edit" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="id_layanan" id="edit_id_layanan" value="{{ old('id_layanan') }}">
                <div class="form-grup">
                    <label for="edit_nama_layanan">Nama Layanan</label>
                    <input type="text" name="nama_layanan" id="edit_nama_layanan" class="form-input">
                    @error('nama_layanan')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-grup">
                    <label for="edit_deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-input form-textarea" rows="3"></textarea>
                    @error('deskripsi')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-grup">
                    <label for="edit_harga">Harga (Rp)</label>
                    <input type="number" name="harga" id="edit_harga" class="form-input">
                    <p class="form-hint">Hanya untuk staff/admin, tidak ditampilkan di website.</p>
                    @error('harga')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="modal-form-aksi">
                    <button type="button" class="btn-batal" onclick="tutupModalEdit()">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Form Hapus Layanan --}}
    <div class="modal-form-overlay" id="modal-hapus">
        <div class="modal-form-box" style="max-width:420px; text-align:center;">
            <div class="modal-hapus-ikon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
            </div>
            <h3 style="font-size:18px; font-weight:700; color:#2F3B52; margin:16px 0 8px;">Hapus layanan ini?</h3>
            <p style="font-size:14px; color:#667388; margin-bottom:24px; line-height:1.5;">
                "<span id="nama-layanan-hapus"></span>" akan dihapus dari daftar dan tidak ditampilkan lagi di website klinik.
            </p>
            <form method="POST" id="form-hapus" action="">
                @csrf
                @method('DELETE')
                <div class="modal-form-aksi" style="justify-content:center;">
                    <button type="button" class="btn-batal" onclick="tutupModalHapus()">Batal</button>
                    <button type="submit" class="btn-simpan" style="background:#9E2A3B;">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.notifikasi')

<script>
    function bukaModalTambah() {
        document.getElementById('modal-tambah').classList.add('aktif');
    }
    function tutupModalTambah() {
        var modal = document.getElementById('modal-tambah');
        modal.classList.remove('aktif');
        modal.querySelectorAll('input, textarea').forEach(function(el) {
            if (el.type === 'hidden') return;
            el.value = '';
        });
        modal.querySelectorAll('.form-error').forEach(function(el) { el.style.display = 'none'; });
    }
    document.getElementById('modal-tambah').addEventListener('click', function(e) {
        if (e.target === this) tutupModalTambah();
    });

    function bukaModalEdit(id, nama, deskripsi, harga) {
        document.getElementById('form-edit').action = '/admin/layanan/' + id;
        document.getElementById('edit_id_layanan').value = id;
        document.getElementById('edit_nama_layanan').value = nama;
        document.getElementById('edit_deskripsi').value = deskripsi;
        document.getElementById('edit_harga').value = harga;
        document.getElementById('modal-edit').classList.add('aktif');
    }
    function tutupModalEdit() {
        var modal = document.getElementById('modal-edit');
        modal.classList.remove('aktif');
        modal.querySelectorAll('.form-error').forEach(function(el) { el.style.display = 'none'; });
    }
    document.getElementById('modal-edit').addEventListener('click', function(e) {
        if (e.target === this) tutupModalEdit();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') { tutupModalTambah(); tutupModalEdit(); tutupModalHapus(); }
    });

    function bukaModalHapus(id, nama) {
        document.getElementById('form-hapus').action = '/admin/layanan/' + id;
        document.getElementById('nama-layanan-hapus').textContent = nama;
        document.getElementById('modal-hapus').classList.add('aktif');
    }
    function tutupModalHapus() {
        document.getElementById('modal-hapus').classList.remove('aktif');
    }
    document.getElementById('modal-hapus').addEventListener('click', function(e) {
        if (e.target === this) tutupModalHapus();
    });

    @if($errors->any())
        @if(old('id_layanan'))
            bukaModalEdit(
                {{ old('id_layanan') }},
                @json(old('nama_layanan')),
                @json(old('deskripsi')),
                {{ old('harga') }}
            );
        @else
            bukaModalTambah();
        @endif
    @endif
</script>
@endsection