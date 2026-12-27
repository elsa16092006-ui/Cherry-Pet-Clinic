@extends('layouts.publik')
@section('judul', 'Formulir Pendaftaran Mandiri - Cherry Pet Clinic')

@push('styles')
<style>
    .rsv-wrap { padding: 32px 0 60px; background: #F8FAFC; }
    .rsv-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; padding: 20px; margin-bottom: 16px; }
    .rsv-title { font-size: 15px; font-weight: 700; color: var(--merah); margin-bottom: 12px; }
    .rsv-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .rsv-row { display: flex; gap: 10px; }
    .rsv-label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 4px; }
    .rsv-input { width: 100%; padding: 9px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font: inherit; font-size: 13px; }
    .rsv-alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; }
    .rsv-ok { background: #E9F7EF; color: #1E6B3A; } .rsv-err { background: #FEF2F2; color: #991B1B; }
    @media (max-width: 768px) { .rsv-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('isi')
<div class="rsv-wrap">
    <div class="container">
        <p style="font-size:13px; color:var(--abu); margin-bottom:12px;">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; Periksa Sekarang
        </p>
        <h1 style="font-size:26px; font-weight:700;">Formulir Pendaftaran Mandiri</h1>
        <p style="font-size:13px; color:var(--abu); margin-bottom:20px;">Lengkapi data pemilik, anabul, dan jadwal kunjungan.</p>

        @if(session('reservasi_berhasil'))
            @php $h = session('reservasi_berhasil'); @endphp
            <div class="rsv-alert rsv-ok">
                <strong>Berhasil!</strong> Kode: <strong>{{ $h['kode'] }}</strong> ({{ $h['nama_hewan'] }} - {{ $h['tgl_kunjungan'] }} {{ $h['jam_kunjungan'] }}). Menunggu verifikasi admin.
            </div>
        @endif

        @if($errors->any())
            <div class="rsv-alert rsv-err">
                @foreach($errors->all() as $e) <div>• {{ $e }}</div> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('reservasi.store') }}">
            @csrf

            <!-- 1. Cek Data -->
            <div class="rsv-card">
                <div class="rsv-title">1. Cek Data Pasien Lama (Opsional)</div>
                <div class="rsv-row">
                    <input type="text" id="cek_input" class="rsv-input" placeholder="Masukkan No. RM / No. HP">
                    <button type="button" id="btn-cek" class="tombol" style="padding:9px 20px;">Cek Data</button>
                </div>
                <small id="cek-msg" style="display:block; margin-top:6px;"></small>
            </div>

            <!-- 2. Data Pemilik & Hewan -->
            <div class="rsv-card">
                <div class="rsv-title">2. Data Pemilik &amp; Anabul</div>
                <div class="rsv-grid">
                    <div>
                        <label class="rsv-label">Nama Pemilik *</label>
                        <input type="text" id="nama_pemilik" name="nama_pemilik" class="rsv-input" value="{{ old('nama_pemilik') }}" required>
                    </div>
                    <div>
                        <label class="rsv-label">Nama Hewan *</label>
                        <input type="text" id="nama_hewan" name="nama_hewan" class="rsv-input" value="{{ old('nama_hewan') }}" required>
                    </div>
                    <div>
                        <label class="rsv-label">No. HP / Kontak *</label>
                        <input type="text" id="no_hp" name="no_hp" class="rsv-input" value="{{ old('no_hp') }}" required>
                    </div>
                    <div>
                        <label class="rsv-label">Spesies *</label>
                        <select id="jenis_hewan" name="jenis_hewan" class="rsv-input" required>
                            <option value="">Pilih Spesies</option>
                            @foreach(['Kucing','Anjing','Kelinci','Hamster','Burung','Lainnya'] as $s)
                                <option value="{{ $s }}" {{ old('jenis_hewan') == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="rsv-label">Alamat (Opsional)</label>
                        <input type="text" id="alamat" name="alamat" class="rsv-input" value="{{ old('alamat') }}">
                    </div>
                    <div class="rsv-grid">
                        <div>
                            <label class="rsv-label">Ras</label>
                            <input type="text" id="ras" name="ras" class="rsv-input" value="{{ old('ras') }}">
                        </div>
                        <div>
                            <label class="rsv-label">Kelamin *</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="rsv-input" required>
                                <option value="">Pilih</option>
                                <option value="Jantan" {{ old('jenis_kelamin') == 'Jantan' ? 'selected' : '' }}>Jantan</option>
                                <option value="Betina" {{ old('jenis_kelamin') == 'Betina' ? 'selected' : '' }}>Betina</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Detail Kunjungan -->
            <div class="rsv-card">
                <div class="rsv-title">3. Detail Rencana Kunjungan</div>
                <div class="rsv-grid">
                    <div>
                        <label class="rsv-label">Jenis Layanan *</label>
                        <select name="id_layanan" class="rsv-input" required>
                            <option value="">Pilih layanan</option>
                            @foreach($layanan as $l)
                                <option value="{{ $l->id_layanan }}">{{ $l->nama_layanan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="rsv-label">Dokter Tujuan *</label>
                        <select name="id_dokter" class="rsv-input" required>
                            <option value="">Pilih dokter</option>
                            @foreach($dokter as $d)
                                <option value="{{ $d->id_dokter }}">{{ $d->nama_dokter }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="rsv-label">Tanggal Kunjungan *</label>
                        <input type="date" name="tgl_kunjungan" class="rsv-input" value="{{ old('tgl_kunjungan', date('Y-m-d')) }}" required>
                    </div>
                    <div>
                        <label class="rsv-label">Jam Kunjungan *</label>
                        <select name="jam_kunjungan" class="rsv-input" required>
                            <option value="">Pilih jam</option>
                            @for($j = 8; $j <= 20; $j++)
                                <option value="{{ sprintf('%02d:00', $j) }}">{{ sprintf('%02d.00', $j) }} WIB</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div style="margin-top:12px;">
                    <label class="rsv-label">Keluhan Singkat</label>
                    <textarea name="keluhan" class="rsv-input" rows="3" maxlength="500">{{ old('keluhan') }}</textarea>
                </div>
                <button type="submit" class="tombol" style="width:100%; margin-top:16px;">Kirim Pendaftaran Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('btn-cek').onclick = async () => {
    const q = document.getElementById('cek_input').value.trim();
    const msg = document.getElementById('cek-msg');
    msg.textContent = 'Mencari...';
    const res = await fetch(`{{ route('reservasi.cekData') }}?q=${encodeURIComponent(q)}`);
    const json = await res.json();
    if (!json.found) { msg.textContent = json.message; msg.style.color = '#B45309'; return; }
    for (const [k, v] of Object.entries(json.data)) {
        const el = document.getElementById(k);
        if (el) el.value = v || '';
    }
    msg.textContent = 'Data ditemukan & diisi otomatis.';
    msg.style.color = '#1E6B3A';
};
</script>
@endpush
