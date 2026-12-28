@extends('layouts.admin')
@section('judul', 'Periksa Pendaftaran - Cherry Pet Clinic')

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
    .m2-info-card strong { display:block; font-size:13px; color:#243046; } .m2-info-card span { display:block; font-size:12px; color:#6B7A90; }
    .m2-footer-bar { display:flex; align-items:center; justify-content:space-between; gap:12px; background:#fff; border:1px solid #E2E8F0; border-radius:14px; padding:14px 20px; margin-top:18px; }
    .m2-btn { display:inline-flex; align-items:center; justify-content:center; padding:10px 20px; border-radius:8px; font-size:13px; font-weight:600; font-family:'Poppins',sans-serif; border:1px solid transparent; cursor:pointer; text-decoration:none; }
    .m2-btn-primary { background:#A64B59; color:#fff; } .m2-btn-outline { background:#fff; color:#243046; border-color:#D3DDE9; }
    .m2-overlay { display:none; position:fixed; inset:0; background:rgba(36,48,70,.45); z-index:999; align-items:center; justify-content:center; padding:16px; }
    .m2-overlay.show { display:flex; }
    .m2-modal { background:#fff; border-radius:16px; width:100%; max-width:440px; padding:24px; position:relative; }
    .m2-modal-close { position:absolute; top:16px; right:18px; border:none; background:none; font-size:20px; color:#6B7A90; cursor:pointer; }
    .m2-check-circle { width:48px; height:48px; border-radius:50%; background:#C9D3CE; color:#2F3B52; display:flex; align-items:center; justify-content:center; font-size:22px; margin:0 auto 12px; }
    .m2-ticket { background:#FFF7F8; border:1.5px dashed #E8B8C0; border-radius:12px; padding:18px; margin:16px 0; text-align:left; }
    .m2-ticket-lbl { text-align:center; font-size:11px; font-weight:700; color:#6B7A90; letter-spacing:.5px; }
    .m2-ticket-num { text-align:center; font-size:38px; font-weight:800; color:#9E2A3B; margin:4px 0 12px; padding-bottom:12px; border-bottom:1px dashed #E8B8C0; }
    .m2-ticket-row { display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px; } .m2-ticket-row span { color:#6B7A90; } .m2-ticket-row strong { color:#243046; }
    .m2-radio-opt { display:flex; align-items:center; gap:10px; padding:10px 14px; border:1px solid #D3DDE9; border-radius:8px; margin-bottom:8px; cursor:pointer; font-size:13px; color:#243046; }
    .m2-radio-opt:has(input:checked) { background:#FCECEF; border-color:#A64B59; }
    @media (max-width:1024px) { .m2-layout, .m2-split { grid-template-columns:1fr; } .m2-split-left { padding-right:0; border-right:none; } }
</style>

@php
    $pemilik = $pendaftaran->pemilik ?? $pendaftaran->hewan->pemilik ?? null;
    $hewan = $pendaftaran->hewan ?? null;
    $keluhan = old('keluhan', $pendaftaran->keluhan ?? '');
@endphp

<a href="{{ route('pendaftaran.index') }}" class="m2-back">&lsaquo; Kembali ke daftar</a>
<div class="m2-head"><h1>Periksa Pendaftaran</h1><p>Cek data pendaftar online. Boleh dikoreksi sebelum diterima</p></div>

<form method="POST" action="{{ route('pendaftaran.terima', $pendaftaran) }}">
    @csrf
    <div class="m2-layout">
        <div class="m2-col">
            <div class="m2-card">
                <div class="m2-card-title">1. Cek Data Pasien Lama <span>(Opsional)</span></div>
                <div class="m2-sub-desc">Masukkan nomor rekam medis atau nomor HP untuk mengisi data otomatis.</div>
                <label class="m2-label">Nomor Rekam Medis / No. HP</label>
                <div class="m2-cek-row">
                    <input type="text" id="cek_hp" class="m2-input" value="{{ $pemilik->no_hp ?? '' }}" placeholder="Contoh: 0812-3456-7890">
                    <button type="button" class="m2-btn m2-btn-primary">Cek Data</button>
                </div>
            </div>

            <div class="m2-card">
                <div class="m2-card-title">2. Data Pemilik &amp; Anabul</div>
                <div class="m2-split">
                    <div class="m2-split-left">
                        <div class="m2-sub-title">Data Pemilik</div>
                        <div class="m2-field"><label class="m2-label">Nama Pemilik <span class="req">*</span></label><input type="text" name="nama_pemilik" class="m2-input" value="{{ old('nama_pemilik', $pemilik->nama_pemilik ?? $pemilik->nama ?? '') }}" required></div>
                        <div class="m2-field"><label class="m2-label">Nomor HP / Kontak <span class="req">*</span></label><input type="text" name="no_hp" class="m2-input" value="{{ old('no_hp', $pemilik->no_hp ?? '') }}" required></div>
                        <div class="m2-field" style="margin-bottom:0;"><label class="m2-label">Alamat <span class="opt">(Opsional)</span></label><input type="text" name="alamat" class="m2-input" value="{{ old('alamat', $pemilik->alamat ?? $pemilik->wilayah ?? '') }}"></div>
                    </div>
                    <div>
                        <div class="m2-sub-title">Data Hewan</div>
                        <div class="m2-grid-2">
                            <div class="m2-field"><label class="m2-label">Nama Hewan <span class="req">*</span></label><input type="text" name="nama_hewan" class="m2-input" value="{{ old('nama_hewan', $hewan->nama_hewan ?? $hewan->nama ?? '') }}" required></div>
                            <div class="m2-field"><label class="m2-label">Spesies <span class="req">*</span></label>
                                <select name="jenis_hewan" class="m2-select" required><option value="">Pilih Spesies</option>
                                    @foreach(['Kucing','Anjing','Kelinci','Burung','Lainnya'] as $sp)<option value="{{ $sp }}" {{ old('jenis_hewan', $hewan->jenis_hewan ?? $hewan->jenis ?? '') === $sp ? 'selected' : '' }}>{{ $sp }}</option>@endforeach
                                </select>
                            </div>
                            <div class="m2-field" style="margin-bottom:0;"><label class="m2-label">Ras <span class="opt">(Opsional)</span></label><input type="text" name="ras" class="m2-input" value="{{ old('ras', $hewan->ras ?? '') }}"></div>
                            <div class="m2-field" style="margin-bottom:0;"><label class="m2-label">Jenis Kelamin <span class="req">*</span></label>
                                <select name="jenis_kelamin" class="m2-select"><option value="">Pilih jenis</option>
                                    <option value="Jantan" {{ old('jenis_kelamin', $hewan->jenis_kelamin ?? '') === 'Jantan' ? 'selected' : '' }}>Jantan</option>
                                    <option value="Betina" {{ old('jenis_kelamin', $hewan->jenis_kelamin ?? '') === 'Betina' ? 'selected' : '' }}>Betina</option>
                                </select>
                            </div>
                        </div>
                        <div class="m2-note-pink"><span class="m2-info-icon">i</span> Data dari pemilik, boleh dikoreksi.</div>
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
                            @foreach($layanan ?? [] as $l)<option value="{{ $l->id_layanan }}" {{ old('id_layanan', $pendaftaran->id_layanan) == $l->id_layanan ? 'selected' : '' }}>{{ $l->nama_layanan }}</option>@endforeach
                        </select>
                    </div>
                    <div class="m2-field"><label class="m2-label">Dokter Tujuan <span class="req">*</span></label>
                        <select name="id_dokter" class="m2-select" required><option value="">Pilih dokter</option>
                            @foreach($dokter ?? [] as $d)<option value="{{ $d->id_dokter }}" {{ old('id_dokter', $pendaftaran->id_dokter) == $d->id_dokter ? 'selected' : '' }}>{{ $d->nama_dokter }}</option>@endforeach
                        </select>
                    </div>
                    <div class="m2-field"><label class="m2-label">Tanggal Kunjungan <span class="req">*</span></label><input type="date" name="tgl_kunjungan" class="m2-input" value="{{ old('tgl_kunjungan', $pendaftaran->tgl_kunjungan ?? date('Y-m-d')) }}" required></div>
                    <div class="m2-field"><label class="m2-label">Jam Kunjungan <span class="req">*</span></label>
                        <select name="jam_kunjungan" class="m2-select">
                            @foreach(['08.00','09.00','10.00','11.00','13.00','14.00','15.00','16.00'] as $jam)<option value="{{ $jam }}" {{ old('jam_kunjungan', $pendaftaran->jam_kunjungan ?? '09.00') === $jam ? 'selected' : '' }}>{{ $jam }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div class="m2-field" style="margin-bottom:0;"><label class="m2-label">Keluhan Singkat</label><textarea name="keluhan" id="keluhan" maxlength="500" class="m2-textarea" placeholder="Contoh: Tidak mau makan sejak 2 hari, lemas.">{{ $keluhan }}</textarea><div class="m2-counter"><span id="charCount">{{ strlen($keluhan) }}</span>/500</div></div>
            </div>
            <div class="m2-card m2-info-card">
                <div class="m2-info-icon">i</div>
                <div><strong>Dikirim pemilik lewat formulir online</strong><span>{{ $pendaftaran->created_at ? $pendaftaran->created_at->translatedFormat('l, d M Y - H.i') : '-' }}</span><span>Belum ada riwayat: pasien baru</span></div>
            </div>
        </div>
    </div>

    <div class="m2-footer-bar">
        <p style="font-size:13px; color:#6B7A90;">Cek data di atas, lalu pilih terima atau tolak.</p>
        <div class="m2-footer-actions">
            <button type="button" class="m2-btn m2-btn-outline" onclick="document.getElementById('modalTolak').classList.add('show')">Tolak Pendaftaran</button>
            <button type="submit" class="m2-btn m2-btn-primary">✓ Terima dan Beri Nomor</button>
        </div>
    </div>
</form>

<div id="modalTerima" class="m2-overlay {{ session('nomor_antrean') ? 'show' : '' }}">
    <div class="m2-modal" style="text-align:center;">
        <div class="m2-check-circle">✓</div>
        <h2 style="font-size:20px; font-weight:700; color:#243046;">Pendaftaran Diterima</h2>
        <p style="font-size:13px; color:#6B7A90; margin-top:2px;">Berikan nomor antrean ini kepada pemilik.</p>
        <div class="m2-ticket">
            <div class="m2-ticket-lbl">NOMOR ANTREAN</div>
            <div class="m2-ticket-num">{{ session('nomor_antrean', 'A-011') }}</div>
            <div class="m2-ticket-row"><span>Hewan</span><strong>{{ ($hewan->nama_hewan ?? $hewan->nama ?? '-') . ' · ' . ($hewan->jenis_hewan ?? $hewan->jenis ?? '-') }}</strong></div>
            <div class="m2-ticket-row"><span>Pemilik</span><strong>{{ $pemilik->nama_pemilik ?? $pemilik->nama ?? '-' }}</strong></div>
            <div class="m2-ticket-row"><span>Layanan</span><strong>{{ $pendaftaran->layanan->nama_layanan ?? '-' }}</strong></div>
            <div class="m2-ticket-row"><span>Dokter</span><strong>{{ $pendaftaran->dokter->nama_dokter ?? '-' }}</strong></div>
            <div class="m2-ticket-row" style="margin-bottom:0;"><span>Tanggal</span><strong>{{ $pendaftaran->tgl_kunjungan ?? '-' }}</strong></div>
        </div>
        <button type="button" class="m2-btn m2-btn-outline" style="width:100%; margin-bottom:10px;" onclick="window.print()">Cetak Nomor Antrean</button>
        <a href="{{ route('pendaftaran.index') }}" class="m2-btn m2-btn-primary" style="width:100%;">Selesai</a>
    </div>
</div>

<div id="modalTolak" class="m2-overlay">
    <div class="m2-modal">
        <button type="button" class="m2-modal-close" onclick="document.getElementById('modalTolak').classList.remove('show')">&times;</button>
        <h2 style="font-size:20px; font-weight:700; color:#243046;">Tolak Pendaftaran</h2>
        <p style="font-size:12px; color:#6B7A90; margin:2px 0 16px;">{{ ($hewan->nama_hewan ?? '-') . ' · ' . ($pemilik->nama_pemilik ?? $pemilik->nama ?? '-') . ' · ' . ($pendaftaran->layanan->nama_layanan ?? '-') }}</p>
        <form method="POST" action="{{ route('pendaftaran.tolak', $pendaftaran) }}">
            @csrf
            <div style="font-size:13px; font-weight:700; color:#243046; margin-bottom:8px;">Alasan penolakan</div>
            @foreach(['Dokter tidak praktik pada tanggal ini', 'Jadwal hari itu sudah penuh', 'Data tidak lengkap atau tidak sesuai', 'Alasan lain'] as $i => $alasan)
                <label class="m2-radio-opt"><input type="radio" name="alasan_tolak" value="{{ $alasan }}" {{ $i === 0 ? 'checked' : '' }} style="accent-color:#A64B59;">{{ $alasan }}</label>
            @endforeach
            <div class="m2-field" style="margin-top:14px;">
                <label class="m2-label">Catatan <span class="opt">(boleh dikosongkan)</span></label>
                <textarea name="catatan" class="m2-textarea" style="min-height:72px;" placeholder="Contoh: dokter cuti, silakan daftar tanggal lain"></textarea>
            </div>
            <div class="m2-note-pink" style="margin-bottom:16px;"><span class="m2-info-icon">i</span> Pendaftaran pindah ke tab Selesai dengan status Ditolak.</div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <button type="button" class="m2-btn m2-btn-outline" onclick="document.getElementById('modalTolak').classList.remove('show')">Kembali</button>
                <button type="submit" class="m2-btn m2-btn-outline" style="color:#A64B59; border-color:#E8B8C0;">Tolak Pendaftaran</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.sidebar-menu a').forEach(a => { const aktif = a.textContent.trim() === 'Pendaftaran'; a.classList.toggle('aktif', aktif); if (aktif) a.href = "{{ route('pendaftaran.index') }}"; });
    const ta = document.getElementById('keluhan'), cc = document.getElementById('charCount');
    if (ta && cc) ta.addEventListener('input', () => cc.textContent = ta.value.length);
</script>
@endpush
