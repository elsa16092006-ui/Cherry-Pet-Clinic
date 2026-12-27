@extends('layouts.admin')

@section('judul', 'Pembayaran - Cherry Pet Clinic')

@section('isi')
<style>
    .main .topbar { padding: 10px 22px !important; min-height: auto !important; }
    .main .topbar h1, .main .topbar h2, .topbar-title { font-size: 15px !important; }
    .main .content { padding: 14px 22px !important; font-size: 12.5px !important; }

    .pb-head { margin-bottom: 10px; }
    .pb-head h1 { font-size: 20px; font-weight: 700; color: #1E293B; line-height: 1.2; margin-bottom: 2px; }
    .pb-head p { font-size: 12px; color: #64748B; }

    .pb-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
    .pb-tab {
        padding: 6px 14px; border-radius: 999px; border: 1px solid #CBD5E1; background: #fff;
        color: #334155; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;
    }
    .pb-tab.aktif { background: #3B5980; border-color: #3B5980; color: #fff; }

    .pb-search-wrap { margin-bottom: 12px; }
    .pb-search {
        width: 280px; max-width: 100%; padding: 7.5px 14px; border: 1px solid #CBD5E1;
        border-radius: 999px; font-size: 12px; font-family: 'Poppins', sans-serif; background: #fff; color: #1E293B;
    }

    .pb-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; margin-bottom: 14px; }
    .pb-card-head { padding: 10px 14px; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; }
    .pb-card-head h2 { font-size: 13.5px; font-weight: 700; color: #1E293B; }

    .pb-form-inline { display: flex; flex-wrap: wrap; gap: 8px; padding: 12px 14px; align-items: center; }
    .pb-input, .pb-select {
        padding: 7.5px 11px; border: 1px solid #CBD5E1; border-radius: 8px;
        font-size: 12px; font-family: 'Poppins', sans-serif; color: #1E293B; background: #fff;
    }
    .pb-input { flex: 0 0 235px; max-width: 100%; }
    .pb-select { min-width: 250px; flex: 1 1 240px; }

    .pb-table-wrap { overflow-x: auto; }
    .pb-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .pb-table th {
        text-align: left; padding: 9px 14px; background: #EEF2F7; color: #475569;
        font-weight: 600; font-size: 11.5px; border-bottom: 1px solid #E2E8F0; white-space: nowrap;
    }
    .pb-table td { padding: 10px 14px; border-bottom: 1px solid #F1F5F9; vertical-align: middle; color: #1E293B; }
    .pb-table tr:last-child td { border-bottom: none; }

    .pb-kode { font-weight: 700; color: #A64B59; white-space: nowrap; }
    .pb-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; text-transform: capitalize; }
    .pb-badge-ok { background: #DCFCE7; color: #15803D; }
    .pb-badge-warn { background: #FEF3C7; color: #B45309; }
    .pb-badge-cancel { background: #FFE4E6; color: #BE123C; }

    .pb-btn-marun {
        background: #A64B59; color: #fff; border: none; border-radius: 8px;
        padding: 7.5px 14px; font-size: 12px; font-weight: 600; cursor: pointer;
        font-family: 'Poppins', sans-serif; text-decoration: none; display: inline-flex; align-items: center; white-space: nowrap;
    }
    .pb-btn-marun:hover { background: #923E4B; }

    .pb-btn-soft {
        background: #FDF2F4; color: #A64B59; border: 1px solid #F3D5DA; border-radius: 8px;
        padding: 6.5px 12px; font-size: 12px; font-weight: 600; text-decoration: none;
        display: inline-flex; align-items: center; white-space: nowrap;
    }

    .pb-alert-ok { background: #ECFDF3; border: 1px solid #ABEFC6; color: #067647; padding: 8px 12px; border-radius: 8px; margin-bottom: 10px; font-size: 12px; }
    .pb-alert-err { background: #FEF3F2; border: 1px solid #FECDCA; color: #B42318; padding: 8px 12px; border-radius: 8px; margin-bottom: 10px; font-size: 12px; }
    .pb-alert-err ul { margin-left: 16px; }
</style>

@php
    $listPemeriksaan = collect($pemeriksaans ?? []);
    $listTagihan = collect($tagihans ?? []);
@endphp

<div class="pb-head">
    <h1>Pembayaran</h1>
    <p>Buat tagihan setelah pemeriksaan selesai, lalu pantau status pembayaran.</p>
</div>

@if (session('success'))
    <div class="pb-alert-ok">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="pb-alert-err">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="pb-card">
    <div class="pb-card-head">
        <h2>Buat Tagihan Baru</h2>
    </div>
    <form action="{{ route('stok-kasir.tagihan.store') }}" method="POST" class="pb-form-inline">
        @csrf
        <input type="text" name="kode_pembayaran" class="pb-input" placeholder="Kode pembayaran (INV-001)" value="{{ old('kode_pembayaran') }}" required>

        <select name="id_pemeriksaan" class="pb-select" required>
            <option value="">-- Pilih Pemeriksaan --</option>
            @foreach ($listPemeriksaan as $pemeriksaan)
                @php
                    $idPeriksa = $pemeriksaan->id_pemeriksaan ?? $pemeriksaan->id ?? '';
                @endphp
                <option value="{{ $idPeriksa }}" @selected(old('id_pemeriksaan') == $idPeriksa)>
                    #{{ $idPeriksa }}
                    @if (!empty($pemeriksaan->nama_hewan))
                        - {{ $pemeriksaan->nama_hewan }}
                    @endif
                    @if (!empty($pemeriksaan->diagnosis))
                        ({{ $pemeriksaan->diagnosis }})
                    @endif
                </option>
            @endforeach
        </select>

        <button type="submit" class="pb-btn-marun">Buat Tagihan</button>
    </form>
</div>

<div class="pb-tabs">
    <button type="button" class="pb-tab aktif" data-filter="semua" onclick="filterTagihan('semua', this)">Semua</button>
    <button type="button" class="pb-tab" data-filter="menunggu" onclick="filterTagihan('menunggu', this)">Menunggu bayar</button>
    <button type="button" class="pb-tab" data-filter="lunas" onclick="filterTagihan('lunas', this)">Lunas</button>
</div>

<div class="pb-search-wrap">
    <input type="search" id="pb-cari" class="pb-search" placeholder="Cari kode atau status tagihan" oninput="filterTagihan()">
</div>

<div class="pb-card">
    <div class="pb-card-head">
        <h2>Riwayat Tagihan</h2>
    </div>
    <div class="pb-table-wrap">
        <table class="pb-table" id="pb-tabel">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Total</th>
                    <th>Sisa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($listTagihan as $tagihan)
                    @php
                        $statusRaw = strtolower((string) ($tagihan->status_tagihan ?? ''));
                        $sisa = isset($service) ? (float) $service->hitungSisaTagihan($tagihan) : (float) ($tagihan->total_tagihan ?? 0);
                        $badgeCls = match (true) {
                            str_contains($statusRaw, 'lunas') => 'pb-badge-ok',
                            str_contains($statusRaw, 'batal') => 'pb-badge-cancel',
                            default => 'pb-badge-warn',
                        };
                    @endphp
                    <tr data-status="{{ $statusRaw }}" data-cari="{{ strtolower(($tagihan->kode_pembayaran ?? '') . ' ' . ($tagihan->status_tagihan ?? '')) }}">
                        <td class="pb-kode">{{ $tagihan->kode_pembayaran }}</td>
                        <td style="font-weight:700;">Rp {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                        <td><span class="pb-badge {{ $badgeCls }}">{{ $tagihan->status_tagihan }}</span></td>
                        <td>
                            <a href="{{ route('stok-kasir.tagihan.show', $tagihan) }}" class="pb-btn-soft">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:#64748B;">Belum ada data tagihan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let filterStatusAktif = 'semua';

    function filterTagihan(status, btn) {
        if (status) {
            filterStatusAktif = status;
            document.querySelectorAll('.pb-tab').forEach(el => el.classList.remove('aktif'));
            if (btn) btn.classList.add('aktif');
        }
        const q = (document.getElementById('pb-cari')?.value || '').trim().toLowerCase();
        document.querySelectorAll('#pb-tabel tbody tr[data-status]').forEach(row => {
            const st = row.dataset.status || '';
            const hay = row.dataset.cari || '';

            let cocokStatus = true;
            if (filterStatusAktif === 'lunas') cocokStatus = st.includes('lunas');
            else if (filterStatusAktif === 'menunggu') cocokStatus = !st.includes('lunas') && !st.includes('batal');

            const cocokCari = !q || hay.includes(q);
            row.style.display = (cocokStatus && cocokCari) ? '' : 'none';
        });
    }
</script>
@endpush