@extends('layouts.admin')
@section('judul', 'Daftarkan Pasien Langsung - Cherry Pet Clinic')

@section('isi')
<style>
    .m2-back { display:inline-block; font-size:13px; color:#6B7A90; text-decoration:none; margin-bottom:10px; }
    .m2-head { margin-bottom:18px; } .m2-head h1 { font-size:26px; font-weight:700; color:#243046; } .m2-head p { font-size:13px; color:#6B7A90; }
    .m2-layout, .m2-split, .m2-grid-2 { display:grid; gap:16px; }
    .m2-layout { grid-template-columns:2fr 1fr; align-items:start; } .m2-split, .m2-grid-2 { grid-template-columns:1fr 1fr; }
    .m2-col { display:flex; flex-direction:column; gap:18px; }
    .m2-card { background:#fff; border:1px solid #E2E8F0; border-radius:14px; padding:20px; }
    .m2-card-title { font-size:15px; font-weight:700; color:#A64B59; margin-bottom:4px; } .m2-card-title span, .m2-sub-desc, .m2-label .opt { font-weight:400; color:#6B7A90; font-size:12px; }
    .m2-cek-row, .m2-footer-actions { display:flex; gap:10px; } .m2-split-left { padding-right:16px; border-right:1px solid #E9EEF4; }
    .m2-sub-title { font-size:13px; font-weight:700; color:#243046; padding-bottom:8px; margin-bottom:12px; border-bottom:1px solid #E9EEF4; }
    .m2-field { margin-bottom:12px; } .m2-label { display:block; font-size:12px; font-weight:600; color:#243046; margin-bottom:5px; } .m2-label .req { color:#A64B59; }
    .m2-input, .m2-select, .m2-textarea { width:100%; padding:9px 12px; border:1px solid #D3DDE9; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif; outline:none; }
    .m2-textarea { min-height:90px; } .m2-counter { text-align:right; font-size:11px; color:#8A98AB; }
    .m2-note-pink { display:flex; align-items:center; gap:8px; background:#FCECEF; color:#A64B59; font-size:12px; padding:10px 12px; border-radius:8px; margin-top:12px; }
    .m2-info-card { display:flex; gap:10px; } .m2-info-icon { width:20px; height:20px; border-radius:50%; border:1.5px solid #A64B59; color:#A64B59; text-align:center; font-size:11px; font-weight:700; flex-shrink:0; }
    .m2-info-card strong { display:block; font-size:13px; color:#243046; } .m2-qnum { font-size:14px; font-weight:700; color:#A64B59; } .m2-info-card span { display:block; font-size:12px; color:#6B7A90; }
    .m2-footer-bar { display:flex; align-items:center; justify-content:space-between; gap:12px; background:#fff; border:1px solid #E2E8F0; border-radius:14px; padding:14px 20px; margin-top:18px; }
    .m2-btn { display:inline-flex; align-items:center; justify-content:center; padding:10px 20px; border-radius:8px; font-size:13px; font-weight:600; font-family:'Poppins',sans-serif; border:1px solid transparent; cursor:pointer; text-decoration:none; }
    .m2-btn-primary { background:#A64B59; color:#fff; } .m2-btn-outline { background:#fff; color:#243046; border-color:#D3DDE9; }
    @media (max-width:1024px) { .m2-layout, .m2-split { grid-template-columns:1fr; } .m2-split-left { padding-right:0; border-right:none; } }
</style>

<a href="{{ route('pendaftaran.index') }}" class="m2-back">&lsaquo; Kembali ke daftar</a>
<div class="m2-head"><h1>Daftarkan Pasien Langsung</h1><p>Untuk pemilik yang datang ke klinik tanpa daftar online</p></div>

@if($errors->any())
    <div style="background:#FCECEF; color:#A64B59; border:1px solid #E8B8C0; border-radius:10px; padding:12px 16px; margin-bottom:16px; font-size:13px;">
        <ul style="margin:0; padding-left:18px;">
            @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('pendaftaran.store') }}">
    @csrf
    <div class="m2-layout">
        <div class="m2-col">
            <div class="m2-card">
                <div class="m2-card-title">1. Cek Data Pasien Lama <span>(Opsional)</span></div>
                <div class="m2-sub-desc">Masukkan nomor rekam medis atau nomor HP untuk mengisi data otomatis.</div>
                <label class="m2-label">Nomor Rekam Medis / No. HP</label>
                <div class="m2-cek-row">
                    <input type="text" id="cek_hp" class="m2-input" placeholder="Contoh: 08123456789">
                    <button type="button" id="btnCekData" class="m2-btn m2-btn-primary">Cek Data</button>
                </div>
            </div>

            <div class="m2-card">
                <div class="m2-card-title">2. Data Pemilik &amp; Anabul</div>
                <div class="m2-split">
                    <div class="m2-split-left">
                        <div class="m2-sub-title">Data Pemilik</div>
                        <div class="m2-field"><label class="m2-label">Nama Pemilik <span class="req">*</span></label><input type="text" name="nama_pemilik" class="m2-input" value="{{ old('nama_pemilik') }}" placeholder="Contoh: Abigail" required></div>
                        <div class="m2-field"><label class="m2-label">Nomor HP / Kontak <span class="req">*</span></label><input type="text" name="no_hp" class="m2-input" value="{{ old('no_hp') }}" placeholder="Contoh: 08123456789" required></div>
                        <div class="m2-field" style="margin-bottom:0;"><label class="m2-label">Alamat <span class="opt">(Opsional)</span></label><input type="text" name="alamat" class="m2-input" value="{{ old('alamat') }}" placeholder="Contoh: Jl. Melati No. 10"></div>
                    </div>
                    <div>
                        <div class="m2-sub-title">Data Hewan</div>
                        <div class="m2-grid-2">
                            <div class="m2-field"><label class="m2-label">Nama Hewan <span class="req">*</span></label><input type="text" name="nama_hewan" class="m2-input" value="{{ old('nama_hewan') }}" placeholder="Contoh: Mochi" required></div>
                            <div class="m2-field"><label class="m2-label">Spesies <span class="req">*</span></label>
                                <select name="jenis_hewan" class="m2-select" required><option value="">Pilih Spesies</option>
                                    @foreach(['Kucing','Anjing','Kelinci','Burung','Lainnya'] as $sp)<option value="{{ $sp }}" {{ old('jenis_hewan') === $sp ? 'selected' : '' }}>{{ $sp }}</option>@endforeach
                                </select>
                            </div>
                            <div class="m2-field" style="margin-bottom:0;"><label class="m2-label">Ras <span class="opt">(Opsional)</span></label><input type="text" name="ras" class="m2-input" value="{{ old('ras') }}" placeholder="Contoh: Persia"></div>
                            <div class="m2-field" style="margin-bottom:0;"><label class="m2-label">Jenis Kelamin <span class="req">*</span></label>
                                <select name="jenis_kelamin" class="m2-select" required><option value="">Pilih jenis</option>
                                    <option value="Jantan" {{ old('jenis_kelamin') === 'Jantan' ? 'selected' : '' }}>Jantan</option>
                                    <option value="Betina" {{ old('jenis_kelamin') === 'Betina' ? 'selected' : '' }}>Betina</option>
                                </select>
                            </div>
                        </div>
                        <div class="m2-note-pink"><span class="m2-info-icon">i</span> Isi sesuai data yang disebut pemilik.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="m2-col">
            <div class="m2-card">
                <div class="m2-card-title" style="margin-bottom:12px;">3. Detail Rencana Kunjungan</div>
                <div class="m2-grid-2">
                    <div class="m2-field"><label class="m2-label">Jenis Layanan <span class="req">*</span></label>
                        <select name="id_layanan" class="m2-select" required><option value="">Pilih layanan</option>
                            @foreach($layanan ?? [] as $l)<option value="{{ $l->id_layanan }}" {{ old('id_layanan') == $l->id_layanan ? 'selected' : '' }}>{{ $l->nama_layanan }}</option>@endforeach
                        </select>
                    </div>
                    <div class="m2-field"><label class="m2-label">Dokter Tujuan <span class="req">*</span></label>
                        <select name="id_dokter" class="m2-select" required><option value="">Pilih dokter</option>
                            @foreach($dokter ?? [] as $d)<option value="{{ $d->id_dokter }}" {{ old('id_dokter') == $d->id_dokter ? 'selected' : '' }}>{{ $d->nama_dokter }}</option>@endforeach
                        </select>
                    </div>
                    <div class="m2-field"><label class="m2-label">Tanggal Kunjungan <span class="req">*</span></label><input type="date" name="tgl_kunjungan" class="m2-input" value="{{ old('tgl_kunjungan', date('Y-m-d')) }}" required></div>
                    <div class="m2-field"><label class="m2-label">Jam Kunjungan <span class="req">*</span></label>
                        <select name="jam_kunjungan" class="m2-select" required><option value="">Pilih jam</option>
                            @foreach(['08.00','09.00','10.00','11.00','13.00','14.00','15.00','16.00'] as $jam)<option value="{{ $jam }}" {{ old('jam_kunjungan') === $jam ? 'selected' : '' }}>{{ $jam }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div class="m2-field" style="margin-bottom:0;"><label class="m2-label">Keluhan Singkat</label><textarea name="keluhan" id="keluhan" maxlength="500" class="m2-textarea" placeholder="Contoh: Nafsu makan menurun, sering muntah, dll.">{{ old('keluhan') }}</textarea><div class="m2-counter"><span id="charCount">{{ strlen(old('keluhan', '')) }}</span>/500</div></div>
            </div>
            <div class="m2-card m2-info-card">
                <div class="m2-info-icon">i</div>
                <div><strong>Nomor antrean berikutnya</strong><div class="m2-qnum">{{ $nomorBerikutnya ?? 'Otomatis' }}</div><span>Dibuat otomatis saat disimpan</span></div>
            </div>
        </div>
    </div>

    <div class="m2-footer-bar">
        <p style="font-size:13px; color:#6B7A90;">Tanda * wajib diisi. Nomor antrean diserahkan langsung ke pemilik.</p>
        <div class="m2-footer-actions">
            <a href="{{ route('pendaftaran.index') }}" class="m2-btn m2-btn-outline">Batal</a>
            <button type="submit" class="m2-btn m2-btn-primary">✓ Simpan dan Beri Nomor</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.sidebar-menu a').forEach(a => { const aktif = a.textContent.trim() === 'Pendaftaran'; a.classList.toggle('aktif', aktif); if (aktif) a.href = "{{ route('pendaftaran.index') }}"; });
    const ta = document.getElementById('keluhan'), cc = document.getElementById('charCount');
    if (ta && cc) ta.addEventListener('input', () => cc.textContent = ta.value.length);

    const daftarHewan = @json($hewan ?? []);
    document.getElementById('btnCekData')?.addEventListener('click', () => {
        const key = document.getElementById('cek_hp').value.trim().toLowerCase();
        if (!key) return alert('Masukkan No. HP terlebih dahulu.');
        const found = daftarHewan.find(h =>
            (h.pemilik?.no_hp || '').toLowerCase().includes(key) ||
            (h.pemilik?.nama_pemilik || '').toLowerCase().includes(key) ||
            (h.nama_hewan || '').toLowerCase().includes(key)
        );
        if (!found) return alert('Data pasien lama tidak ditemukan. Silakan isi manual di bawah.');
        document.querySelector('[name="nama_pemilik"]').value = found.pemilik?.nama_pemilik ?? '';
        document.querySelector('[name="no_hp"]').value = found.pemilik?.no_hp ?? '';
        document.querySelector('[name="alamat"]').value = found.pemilik?.alamat ?? '';
        document.querySelector('[name="nama_hewan"]').value = found.nama_hewan ?? '';
        const selectSpesies = document.querySelector('[name="jenis_hewan"]');
        const nilaiSpesies = found.jenis ?? found.spesies ?? found.jenis_hewan ?? '';
        if (selectSpesies && nilaiSpesies) {
            const opsi = Array.from(selectSpesies.options).find(
                opt => opt.value.toLowerCase() === nilaiSpesies.toLowerCase()
            );
            selectSpesies.value = opsi ? opsi.value : '';
        }
        document.querySelector('[name="ras"]').value = found.ras ?? '';
        document.querySelector('[name="jenis_kelamin"]').value = found.jenis_kelamin ?? '';
    });
</script>
@endpush
