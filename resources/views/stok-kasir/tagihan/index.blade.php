@extends('layouts.admin')

@section('judul', 'Pembayaran - Cherry Pet Clinic')

@section('isi')
@php
    $buatId = request('buat');
    $pemeriksaanAktif = null;

    if ($buatId) {
        $pemeriksaanAktif = collect($perluDibuat ?? [])->firstWhere('id_pemeriksaan', (int) $buatId);
        if (!$pemeriksaanAktif) {
            $pemeriksaanAktif = \App\Models\Pemeriksaan::with('antrian.pendaftaran.hewan.pemilik')->find($buatId);
        }
    }
@endphp

<style>
    .page-title { font-size: 26px; font-weight: 700; color: #1E293B; margin-bottom: 4px; }
    .page-sub { font-size: 14px; color: #64748B; margin-bottom: 20px; }
    .back-link { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #64748B; text-decoration: none; margin-bottom: 10px; font-weight: 600; }
    .back-link:hover { color: #0F172A; }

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

    /* Full-page Buat Tagihan ala Figma */
    .grid-2 { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(300px, 1fr); gap: 22px; align-items: start; }
    .section-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; padding: 20px; margin-bottom: 16px; }
    .section-title { font-weight: 700; font-size: 14px; color: #A64B59; margin-bottom: 10px; }
    .field-label { display: block; font-size: 12px; color: #64748B; font-weight: 600; margin-bottom: 6px; }
    .input-text { width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13px; background: #fff; color: #0F172A; }
    .pill-wrap { display: flex; flex-wrap: wrap; gap: 8px; }
    .pill-check { position: relative; cursor: pointer; }
    .pill-check input { position: absolute; opacity: 0; pointer-events: none; }
    .pill-check span { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border: 1px solid #CBD5E1; border-radius: 999px; font-size: 12px; font-weight: 600; color: #334155; background: #fff; transition: .15s ease; }
    .pill-check span::before { content: ""; display: none; font-weight: 700; }
    .pill-check input:checked + span { background: #A64B59; color: #fff; border-color: #A64B59; }
    .pill-check input:checked + span::before { content: "✓"; display: inline; }

    .obat-search { width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13px; background: #fff; margin-bottom: 12px; }
    .obat-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; background: #F1F5F9; border-radius: 12px; padding: 12px 14px; margin-bottom: 10px; }
    .obat-meta { font-size: 12px; color: #64748B; margin-top: 2px; }
    .qty-box { display: inline-flex; align-items: center; background: #fff; border: 1px solid #CBD5E1; border-radius: 10px; overflow: hidden; }
    .qty-btn { width: 32px; height: 34px; border: none; background: transparent; font-weight: 700; color: #334155; cursor: pointer; }
    .qty-btn:hover { background: #F8FAFC; }
    .qty-input { width: 46px; height: 34px; border: none; border-left: 1px solid #E2E8F0; border-right: 1px solid #E2E8F0; text-align: center; font-size: 13px; font-weight: 600; }
    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

    .summary-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 16px; padding: 20px; position: sticky; top: 20px; }
    .summary-list { display: flex; flex-direction: column; gap: 8px; font-size: 13px; color: #334155; margin-bottom: 14px; max-height: 260px; overflow: auto; }
    .summary-item { display: flex; justify-content: space-between; gap: 10px; }
    .summary-divider { border: none; border-top: 1px solid #E2E8F0; margin: 12px 0; }
    .summary-total { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 14px; }
    .summary-total-label { font-size: 15px; font-weight: 700; color: #0F172A; }
    .summary-total-val { font-size: 22px; font-weight: 800; color: #A64B59; }
    .kode-preview { background: #FDF2F4; border-radius: 12px; padding: 12px 14px; margin-bottom: 16px; }
    .kode-preview-label { font-size: 11px; color: #64748B; margin-bottom: 2px; }
    .kode-preview-val { font-size: 14px; font-weight: 800; color: #A64B59; letter-spacing: .3px; }

    @media (max-width: 860px) {
        .grid-2 { grid-template-columns: 1fr; }
        .summary-card { position: static; }
    }
</style>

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

@if($pemeriksaanAktif)
    @php
        $hewanAktif = $pemeriksaanAktif->antrian?->pendaftaran?->hewan;
        $pemilikAktif = $hewanAktif?->pemilik;
        $noAntreanAktif = $pemeriksaanAktif->antrian?->nomor_antrean ?? '-';
    @endphp

    <a href="{{ route('stok-kasir.tagihan.index', ['tab' => 'perlu_dibuat', 'q' => $q]) }}" class="back-link">&lt; Kembali ke daftar</a>
    <h1 class="page-title">Buat Tagihan</h1>
    <p class="page-sub">
        {{ $hewanAktif->nama_hewan ?? '-' }}
        · {{ $hewanAktif->jenis ?? '-' }}
        · {{ $pemilikAktif->nama_pemilik ?? '-' }}
        · No. {{ $noAntreanAktif }}
    </p>

    <form method="POST" action="{{ route('stok-kasir.tagihan.store') }}">
        @csrf
        <input type="hidden" name="id_pemeriksaan" value="{{ $pemeriksaanAktif->id_pemeriksaan }}">

        <div class="grid-2">
            <div>
                <div class="section-card">
                    <div class="section-title">1. Hasil pemeriksaan</div>
                    <label class="field-label" for="inputDiagnosis">Diagnosis singkat</label>
                    <input type="text" name="diagnosis" id="inputDiagnosis" class="input-text"
                           value="{{ old('diagnosis', $pemeriksaanAktif->diagnosis) }}"
                           placeholder="Masukkan diagnosis singkat">
                </div>

                <div class="section-card">
                    <div class="section-title">2. Tindakan</div>
                    <div class="pill-wrap">
                        @foreach($layananList as $l)
                            @php $checked = in_array($l->id_layanan, old('layanan_ids', [])); @endphp
                            <label class="pill-check">
                                <input type="checkbox"
                                       name="layanan_ids[]"
                                       value="{{ $l->id_layanan }}"
                                       data-harga="{{ $l->harga }}"
                                       {{ $checked ? 'checked' : '' }}
                                       onchange="hitungRingkasan()">
                                <span>{{ $l->nama_layanan }} (Rp{{ number_format($l->harga, 0, ',', '.') }})</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="section-card" style="margin-bottom:0;">
                    <div class="section-title">3. Obat yang diberikan</div>
                    <input type="text" id="cariObat" class="obat-search" placeholder="Cari nama obat..." oninput="filterObat()">

                    <div id="wrapObat">
                        @foreach($barangList as $idx => $b)
                            @php $qtyOld = (int) old("obat.$idx.jumlah", 0); @endphp
                            <div class="obat-row" data-nama="{{ strtolower($b->nama_barang) }}">
                                <div>
                                    <strong>{{ $b->nama_barang }}</strong>
                                    <div class="obat-meta">Stok: {{ $b->stok_saat_ini }} {{ $b->satuan }} · Rp{{ number_format($b->harga_jual, 0, ',', '.') }}</div>
                                </div>
                                <div class="qty-box">
                                    <button type="button" class="qty-btn" onclick="ubahQtyObat({{ $idx }}, -1)">-</button>
                                    <input type="hidden" name="obat[{{ $idx }}][id_barang]" value="{{ $b->id_barang }}">
                                    <input type="number"
                                           id="qtyObat{{ $idx }}"
                                           name="obat[{{ $idx }}][jumlah]"
                                           min="0"
                                           max="{{ $b->stok_saat_ini }}"
                                           value="{{ $qtyOld }}"
                                           data-nama="{{ $b->nama_barang }}"
                                           data-harga="{{ $b->harga_jual }}"
                                           onchange="hitungRingkasan()"
                                           class="qty-input">
                                    <button type="button" class="qty-btn" onclick="ubahQtyObat({{ $idx }}, 1)">+</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="summary-card">
                <h3 style="font-size:17px;font-weight:700;color:#0F172A;margin:0 0 14px;">Ringkasan tagihan</h3>

                <div id="ringkasanItems" class="summary-list">
                    <div style="color:#94A3B8;">Belum ada tindakan atau obat dipilih.</div>
                </div>

                <hr class="summary-divider">

                <div class="summary-total">
                    <span class="summary-total-label">Total</span>
                    <span id="totalPreview" class="summary-total-val">Rp0</span>
                </div>

                <div class="kode-preview">
                    <div class="kode-preview-label">Kode pembayaran (otomatis saat disimpan)</div>
                    <div class="kode-preview-val">CPC-{{ now()->format('Ymd') }}-XXX</div>
                </div>

                <button type="submit" class="btn-maroon" style="width:100%;padding:12px 18px;">Simpan dan Buat Tagihan</button>
            </div>
        </div>
    </form>
@else
    <h1 class="page-title">Pembayaran</h1>
    <p class="page-sub">Tagihan dibuat setelah dokter selesai memeriksa</p>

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
                            <a href="{{ route('stok-kasir.tagihan.index', ['tab' => 'perlu_dibuat', 'q' => $q, 'buat' => $p->id_pemeriksaan]) }}" class="btn-maroon">Buat Tagihan</a>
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
                            <div style="color:#64748B;font-size:12px;">{{ $hewan->jenis ?? '' }}</div>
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
@endif

<script>
function formatRupiah(angka) {
    return 'Rp' + Number(angka || 0).toLocaleString('id-ID');
}

function ubahQtyObat(idx, delta) {
    const input = document.getElementById('qtyObat' + idx);
    if (!input) return;
    const min = Number(input.min || 0);
    const max = Number(input.max || 999999);
    const next = Math.min(max, Math.max(min, Number(input.value || 0) + delta));
    input.value = next;
    hitungRingkasan();
}

function filterObat() {
    const q = (document.getElementById('cariObat')?.value || '').trim().toLowerCase();
    document.querySelectorAll('#wrapObat .obat-row').forEach(row => {
        const nama = row.dataset.nama || '';
        row.style.display = (!q || nama.includes(q)) ? 'flex' : 'none';
    });
}

function hitungRingkasan() {
    let total = 0;
    const lines = [];

    document.querySelectorAll('.pill-check input:checked').forEach(el => {
        const harga = Number(el.dataset.harga || 0);
        const nama = el.closest('.pill-check')?.querySelector('span')?.textContent?.replace(/\s*\(Rp.*\)$/, '') || 'Tindakan';
        total += harga;
        lines.push(`<div class="summary-item"><span>${nama}</span><strong>${formatRupiah(harga)}</strong></div>`);
    });

    document.querySelectorAll('#wrapObat input[type="number"]').forEach(el => {
        const max = Number(el.max || 999999);
        let qty = Math.max(0, Number(el.value || 0));
        if (qty > max) {
            qty = max;
            el.value = qty;
        }
        if (qty > 0) {
            const harga = Number(el.dataset.harga || 0);
            const nama = el.dataset.nama || 'Obat';
            const subtotal = qty * harga;
            total += subtotal;
            lines.push(`<div class="summary-item"><span>${nama} × ${qty}</span><strong>${formatRupiah(subtotal)}</strong></div>`);
        }
    });

    const listEl = document.getElementById('ringkasanItems');
    if (listEl) {
        listEl.innerHTML = lines.length
            ? lines.join('')
            : '<div style="color:#94A3B8;">Belum ada tindakan atau obat dipilih.</div>';
    }

    const totalEl = document.getElementById('totalPreview');
    if (totalEl) {
        totalEl.textContent = formatRupiah(total);
    }
}

document.addEventListener('DOMContentLoaded', hitungRingkasan);
</script>
@endsection