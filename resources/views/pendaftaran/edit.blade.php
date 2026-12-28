@extends('layouts.admin')

@section('judul', 'Edit Pendaftaran - Cherry Pet Clinic')

@section('isi')
<style>
    .m2-head { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:20px; }
    .m2-head h1 { font-size:24px; font-weight:700; color:#243046; }
    .m2-head p { font-size:13px; color:#6B7A90; margin-top:2px; }
    .m2-card { background:#fff; border:1px solid #E2E8F0; border-radius:14px; padding:24px; max-width:820px; }
    .m2-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:16px; }
    .m2-full { grid-column:1 / -1; }
    .m2-label { display:block; font-size:13px; font-weight:600; color:#243046; margin-bottom:6px; }
    .m2-input, .m2-select, .m2-textarea { width:100%; padding:10px 14px; border:1px solid #D3DDE9; border-radius:10px; font-size:13px; font-family:'Poppins',sans-serif; color:#243046; outline:none; }
    .m2-input:focus, .m2-select:focus, .m2-textarea:focus { border-color:#3B5F8A; }
    .m2-textarea { min-height:88px; resize:vertical; }
    .m2-footer { display:flex; justify-content:flex-end; gap:10px; margin-top:20px; padding-top:16px; border-top:1px solid #E9EEF4; }
    .m2-btn { display:inline-flex; align-items:center; padding:10px 20px; border-radius:10px; font-size:13px; font-weight:600; font-family:'Poppins',sans-serif; text-decoration:none; border:1px solid transparent; cursor:pointer; }
    .m2-btn-primary { background:#B84D5F; color:#fff; }
    .m2-btn-neutral { background:#fff; color:#4A5B73; border-color:#D3DDE9; }
    @media (max-width:768px) { .m2-grid { grid-template-columns:1fr; } }
</style>

<div class="m2-head">
    <div>
        <h1>Edit Pendaftaran</h1>
        <p>Perbarui data kunjungan pasien</p>
    </div>
    <a href="{{ route('pendaftaran.index') }}" class="m2-btn m2-btn-neutral">← Kembali</a>
</div>

<div class="m2-card">
    <form method="POST" action="{{ route('pendaftaran.update', $pendaftaran) }}">
        @csrf @method('PUT')
        <div class="m2-grid">
            <div>
                <label class="m2-label">Pemilik *</label>
                <select name="id_pemilik" class="m2-select" required>
                    <option value="">-- Pilih Pemilik --</option>
                    @foreach($pemilik ?? [] as $p)
                        @php $pid = $p->id_pemilik ?? $p->id; @endphp
                        <option value="{{ $pid }}" {{ old('id_pemilik', $pendaftaran->id_pemilik) == $pid ? 'selected' : '' }}>
                            {{ $p->nama_pemilik ?? $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="m2-label">Hewan *</label>
                <select name="id_hewan" class="m2-select" required>
                    <option value="">-- Pilih Hewan --</option>
                    @foreach($hewan ?? [] as $h)
                        @php $hid = $h->id_hewan ?? $h->id; @endphp
                        <option value="{{ $hid }}" {{ old('id_hewan', $pendaftaran->id_hewan) == $hid ? 'selected' : '' }}>
                            {{ $h->nama_hewan ?? $h->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="m2-label">Dokter Tujuan *</label>
                <select name="id_dokter" class="m2-select" required>
                    <option value="">-- Pilih Dokter --</option>
                    @foreach($dokter ?? [] as $d)
                        <option value="{{ $d->id_dokter }}" {{ old('id_dokter', $pendaftaran->id_dokter) == $d->id_dokter ? 'selected' : '' }}>
                            {{ $d->nama_dokter }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="m2-label">Layanan *</label>
                <select name="id_layanan" class="m2-select" required>
                    <option value="">-- Pilih Layanan --</option>
                    @foreach($layanan ?? [] as $l)
                        <option value="{{ $l->id_layanan }}" {{ old('id_layanan', $pendaftaran->id_layanan) == $l->id_layanan ? 'selected' : '' }}>
                            {{ $l->nama_layanan }} - Rp{{ number_format($l->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="m2-label">Tanggal Kunjungan *</label>
                <input type="date" name="tanggal_kunjungan" class="m2-input" value="{{ old('tanggal_kunjungan', $pendaftaran->tanggal_kunjungan) }}" required>
            </div>
            <div>
                <label class="m2-label">Status</label>
                <select name="status" class="m2-select">
                    @foreach(['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', strtolower($pendaftaran->status ?? 'menunggu')) === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="m2-full">
                <label class="m2-label">Keluhan</label>
                <textarea name="keluhan" class="m2-textarea" placeholder="Tuliskan keluhan hewan...">{{ old('keluhan', $pendaftaran->keluhan) }}</textarea>
            </div>
        </div>
        <div class="m2-footer">
            <a href="{{ route('pendaftaran.index') }}" class="m2-btn m2-btn-neutral">Batal</a>
            <button type="submit" class="m2-btn m2-btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.sidebar-menu a').forEach(a => {
        const aktif = a.textContent.trim() === 'Pendaftaran';
        a.classList.toggle('aktif', aktif);
        if (aktif) a.href = "{{ route('pendaftaran.index') }}";
    });
</script>
@endpush
