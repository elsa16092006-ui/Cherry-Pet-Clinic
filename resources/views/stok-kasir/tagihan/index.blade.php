@extends('layouts.admin')

@section('judul', 'Pembayaran - Cherry Pet Clinic')

@section('isi')
<style>
    .page-title { font-size: 26px; font-weight: 700; color: #1E293B; margin-bottom: 4px; }
    .page-sub { font-size: 14px; color: #64748B; margin-bottom: 20px; }
    .tabs { display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; }
    .tab-btn { padding: 10px 18px; border-radius: 999px; border: 1px solid #CBD5E1; background: #fff; color: #334155; font-weight: 600; font-size: 13px; text-decoration: none; }
    .tab-btn.aktif { background: #476282; border-color: #476282; color: #fff; }
    .search-box { width: 340px; max-width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 999px; background: #fff; margin-bottom: 18px; font-size: 13px; }
    .card-table { background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; overflow: hidden; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th { background: #F1F5F9; color: #475569; text-align: left; padding: 14px 18px; font-weight: 600; }
    td { padding: 16px 18px; border-top: 1px solid #F1F5F9; vertical-align: middle; }
    .avatar-sm { width: 36px; height: 36px; border-radius: 50%; background: #DBEAFE; color: #1D4ED8; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; margin-right: 10px; }
    .kode-link { color: #A64B59; font-weight: 700; text-decoration: none; }
    .badge { padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .badge-warn { background: #FEF3C7; color: #B45309; }
    .btn-maroon { background: #A64B59; color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
    .btn-soft { background: #FDF2F4; color: #A64B59; border: none; padding: 9px 16px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-block; }
    .modal-bg { display: none; position: fixed; inset: 0; background: rgba(15,23,42,.45); z-index: 1000; align-items: center; justify-content: center; padding: 16px; }
    .modal-bg.open { display: flex; }
    .modal-card { background: #fff; border-radius: 16px; width: 100%; max-width: 780px; max-height: 90vh; overflow: auto; padding: 24px; }
    .grid-2 { display: grid; grid-template-columns: 1.4fr 1fr; gap: 20px; }
    .pill-check input { display: none; }
    .pill-check span { display: inline-block; padding: 7px 14px; border: 1px solid #CBD5E1; border-radius: 999px; font-size: 12px; cursor: pointer; margin: 0 6px 6px 0; }
    .pill-check input:checked + span { background: #A64B59; color: #fff; border-color: #A64B59; }
</style>

<h1 class="page-title">Pembayaran</h1>
<p class="page-sub">Tagihan dibuat setelah dokter selesai memeriksa</p>

@if(session('sukses'))
    <div style="background:#DCFCE7;color:#166534;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;">{{ session('sukses') }}</div>
@endif

@if($errors->any())
    <div style="background:#FEE2E2;color:#991B1B;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;">
        <ul style="margin:0;padding-left:18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="tabs">
    <a href="{{ route('stok-kasir.tagihan.index', ['tab' => 'perlu_dibuat', 'q' => $q]) }}" class="tab-btn {{ $tab === 'perlu_dibuat' ? 'aktif' : '' }}">Perlu dibuat tagihan</a>
    <a href="{{ route('stok-kasir.tagihan.index', ['tab' => 'menunggu_bayar', 'q' => $q]) }}" class="tab-btn {{ $tab === 'menunggu_bayar' ? 'aktif' : '' }}">Menunggu bayar</a>
    <a href="{{ route('stok-kasir.tagihan.index', ['tab' => 'lunas', 'q' => $q]) }}" class="tab-btn {{ $tab === 'lunas' ? 'aktif' : '' }}">Lunas hari ini</a>
</div>

<form method="GET" action="{{ route('stok-kasir.tagihan.index') }}">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <input type="text" name="q" value="{{ $q }}" class="search-box" placeholder="Cari nama hewan atau pemilik">
</form>

@if($tab === 'perlu_dibuat')
<div class="card-table">
    <table>
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Pemilik</th>
                <th>No. antrean</th>
                <th>Status pemeriksaan</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($perluDibuat as $p)
                @php
                    $daftar = $p->antrian?->pendaftaran;
                    $hewan = $daftar?->hewan;
                @endphp
                <tr>
                    <td>
                        <span class="avatar-sm">{{ strtoupper(substr($hewan->nama_hewan ?? 'H', 0, 1)) }}</span>
                        <strong>{{ $hewan->nama_hewan ?? '-' }}</strong>
                        <div style="color:#64748B;font-size:12px;margin-left:48px;">{{ $hewan->jenis ?? '' }}</div>
                    </td>
                    <td>{{ $hewan?->pemilik?->nama_pemilik ?? '-' }}</td>
                    <td>{{ $p->antrian?->nomor_antrean ?? '-' }}</td>
                    <td>Selesai diperiksa {{ optional($p->waktu_selesai)->format('H.i') }}</td>
                    <td style="text-align:right;">
                        <button type="button" class="btn-maroon" onclick="bukaModalTagihan({{ $p->id_pemeriksaan }}, '{{ e($hewan->nama_hewan ?? '') }} · {{ e($hewan->jenis ?? '') }} · {{ e($hewan?->pemilik?->nama_pemilik ?? '') }} · No. {{ e($p->antrian?->nomor_antrean ?? '') }}', '{{ e($p->diagnosis) }}')">Buat Tagihan</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:#64748B;">Belum ada pemeriksaan yang perlu dibuat tagihan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@elseif($tab === 'menunggu_bayar')
<div class="card-table">
    <table>
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Pemilik</th>
                <th>Kode pembayaran</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($menungguBayar as $t)
                @php $hewan = $t->pemeriksaan?->antrian?->pendaftaran?->hewan; @endphp
                <tr>
                    <td>
                        <strong>{{ $hewan->nama_hewan ?? '-' }}</strong>
                        <div style="color:#64748B;font-size:12px;">{{ $hewan->jenis ?? '' }}</div>
                    </td>
                    <td>{{ $hewan?->pemilik?->nama_pemilik ?? '-' }}</td>
                    <td><a href="{{ route('stok-kasir.tagihan.show', $t) }}" class="kode-link">{{ $t->kode_pembayaran }}</a></td>
                    <td><strong>Rp{{ number_format($t->total_tagihan, 0, ',', '.') }}</strong></td>
                    <td><span class="badge badge-warn">Menunggu bayar</span></td>
                    <td style="text-align:right;"><a href="{{ route('stok-kasir.tagihan.show', $t) }}" class="btn-maroon">Buka Tagihan</a></td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:#64748B;">Tidak ada tagihan menunggu bayar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@else
<div class="card-table">
    <table>
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Kode pembayaran</th>
                <th>Total</th>
                <th>Metode</th>
                <th>Waktu</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($lunasHariIni as $t)
                @php
                    $hewan = $t->pemeriksaan?->antrian?->pendaftaran?->hewan;
                    $bayar = $t->pembayaran->last();
                @endphp
                <tr>
                    <td>
                        <strong>{{ $hewan->nama_hewan ?? '-' }}</strong>
                        <div style="color:#64748B;font-size:12px;">{{ $hewan?->pemilik?->nama_pemilik ?? '-' }}</div>
                    </td>
                    <td><a href="{{ route('stok-kasir.tagihan.show', $t) }}" class="kode-link">{{ $t->kode_pembayaran }}</a></td>
                    <td><strong>Rp{{ number_format($t->total_tagihan, 0, ',', '.') }}</strong></td>
                    <td>{{ $bayar->metode ?? '-' }}</td>
                    <td>{{ $bayar ? \Carbon\Carbon::parse($bayar->waktu_bayar)->format('H.i') : '-' }}</td>
                    <td style="text-align:right;"><a href="{{ route('stok-kasir.tagihan.show', $t) }}" class="btn-soft">Lihat Struk</a></td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:#64748B;">Belum ada pembayaran lunas hari ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif

<div class="modal-bg" id="modalBuatTagihan">
    <div class="modal-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <div>
                <h2 style="font-size:20px;">Buat Tagihan</h2>
                <div id="metaPasien" style="color:#64748B;font-size:13px;"></div>
            </div>
            <button type="button" onclick="tutupModalTagihan()" style="background:none;border:none;font-size:20px;cursor:pointer;">✕</button>
        </div>

        <form method="POST" action="{{ route('stok-kasir.tagihan.store') }}">
            @csrf
            <input type="hidden" name="id_pemeriksaan" id="inputIdPemeriksaan">

            <div class="grid-2">
                <div>
                    <label style="font-weight:600;font-size:13px;color:#A64B59;">1. Hasil pemeriksaan</label>
                    <input type="text" name="diagnosis" id="inputDiagnosis" style="width:100%;padding:10px;border:1px solid #CBD5E1;border-radius:8px;margin:6px 0 14px;">

                    <label style="font-weight:600;font-size:13px;color:#A64B59;display:block;margin-bottom:6px;">2. Tindakan</label>
                    @foreach($layananList as $l)
                        <label class="pill-check">
                            <input type="checkbox" name="layanan_ids[]" value="{{ $l->id_layanan }}" data-harga="{{ $l->harga }}" onchange="hitungRingkasan()">
                            <span>{{ $l->nama_layanan }} (Rp{{ number_format($l->harga, 0, ',', '.') }})</span>
                        </label>
                    @endforeach

                    <label style="font-weight:600;font-size:13px;color:#A64B59;display:block;margin:14px 0 6px;">3. Obat yang diberikan</label>
                    <div id="wrapObat">
                        @foreach($barangList as $idx => $b)
                            <div style="display:flex;justify-content:space-between;align-items:center;background:#F8FAFC;padding:8px 12px;border-radius:8px;margin-bottom:8px;">
                                <div>
                                    <strong>{{ $b->nama_barang }}</strong>
                                    <div style="font-size:12px;color:#64748B;">Stok: {{ $b->stok_saat_ini }} {{ $b->satuan }} · Rp{{ number_format($b->harga_jual, 0, ',', '.') }}</div>
                                </div>
                                <input type="hidden" name="obat[{{ $idx }}][id_barang]" value="{{ $b->id_barang }}">
                                <input type="number" name="obat[{{ $idx }}][jumlah]" min="0" max="{{ $b->stok_saat_ini }}" value="0" data-harga="{{ $b->harga_jual }}" onchange="hitungRingkasan()" style="width:72px;padding:6px;border:1px solid #CBD5E1;border-radius:6px;">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div style="border:1px solid #E2E8F0;border-radius:12px;padding:18px;align-self:start;">
                    <h3 style="font-size:16px;margin-bottom:12px;">Ringkasan tagihan</h3>
                    <div style="display:flex;justify-content:space-between;margin-top:12px;font-size:18px;font-weight:700;color:#A64B59;">
                        <span>Total</span>
                        <span id="totalPreview">Rp0</span>
                    </div>
                    <button type="submit" class="btn-maroon" style="width:100%;margin-top:18px;">Simpan dan Buat Tagihan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalTagihan(id, meta, diag) {
    document.getElementById('inputIdPemeriksaan').value = id;
    document.getElementById('metaPasien').textContent = meta;
    document.getElementById('inputDiagnosis').value = diag || '';
    document.getElementById('modalBuatTagihan').classList.add('open');
    hitungRingkasan();
}
function tutupModalTagihan() {
    document.getElementById('modalBuatTagihan').classList.remove('open');
}
function hitungRingkasan() {
    let total = 0;
    document.querySelectorAll('.pill-check input:checked').forEach(el => total += Number(el.dataset.harga || 0));
    document.querySelectorAll('#wrapObat input[type="number"]').forEach(el => {
        const qty = Math.max(0, Number(el.value || 0));
        total += qty * Number(el.dataset.harga || 0);
    });
    document.getElementById('totalPreview').textContent = 'Rp' + total.toLocaleString('id-ID');
}
</script>
@endsection