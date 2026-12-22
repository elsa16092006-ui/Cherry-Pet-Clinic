@extends('layouts.admin')

@section('judul', 'Pendaftaran - Cherry Pet Clinic')

@section('isi')
<style>
    .m2-head { margin-bottom:20px; }
    .m2-head h1 { font-size:26px; font-weight:700; color:#243046; }
    .m2-head p { font-size:13px; color:#6B7A90; margin-top:4px; }
    .m2-bar { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:14px; }
    .m2-tabs { display:flex; gap:10px; }
    .m2-tab { padding:9px 20px; border-radius:999px; font-size:13px; font-weight:600; text-decoration:none; color:#4A5B73; background:#fff; border:1px solid #D3DDE9; }
    .m2-tab.aktif { background:#3B5F8A; border-color:#3B5F8A; color:#fff; }
    .m2-btn-daftar { padding:10px 20px; border-radius:10px; background:#B84D5F; color:#fff; font-size:13px; font-weight:600; text-decoration:none; }
    .m2-search-wrap { position:relative; max-width:380px; margin-bottom:18px; }
    .m2-search-wrap svg { position:absolute; left:15px; top:50%; transform:translateY(-50%); width:16px; height:16px; color:#6B7A90; }
    .m2-search { width:100%; padding:10px 16px 10px 42px; border:1px solid #D3DDE9; border-radius:999px; font-size:13px; font-family:'Poppins',sans-serif; outline:none; }
    .m2-alert { padding:12px 16px; border-radius:10px; font-size:13px; margin-bottom:16px; background:#E9F7EF; color:#1E6B3A; }
    .m2-card { background:#fff; border:1px solid #E2E8F0; border-radius:14px; overflow:hidden; }
    .m2-table { width:100%; border-collapse:collapse; font-size:13px; }
    .m2-table th { text-align:left; padding:13px 20px; font-size:12px; color:#3D4E66; background:#EBF1F6; border-bottom:1px solid #E2E8F0; }
    .m2-table td { padding:15px 20px; color:#2F3B52; border-bottom:1px solid #E9EEF4; vertical-align:middle; }
    .m2-table tr:last-child td { border-bottom:none; }
    .m2-hewan-cell { display:flex; align-items:center; gap:12px; }
    .m2-avatar { width:40px; height:40px; border-radius:50%; background:#DCE9F5; color:#3B5F8A; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .m2-hewan-nama { font-weight:700; color:#243046; }
    .m2-hewan-sub, .m2-masuk { font-size:12px; color:#6B7A90; }
    .m2-btn-periksa { display:inline-block; min-width:104px; text-align:center; padding:9px 18px; border-radius:8px; background:#FCECEF; color:#A64B59; font-size:13px; font-weight:600; text-decoration:none; }
    .m2-td-aksi { text-align:right; }
    .m2-empty { text-align:center; padding:36px; color:#6B7A90; }
</style>

<div class="m2-head">
    <h1>Pendaftaran</h1>
    <p>Terima pasien dari formulir online atau daftarkan pasien yang datang langsung</p>
</div>

@if(session('success'))
    <div class="m2-alert">{{ session('success') }}</div>
@endif

<div class="m2-bar">
    <div class="m2-tabs">
        <a href="{{ route('pendaftaran.index', ['tab' => 'menunggu']) }}" class="m2-tab {{ request('tab', 'menunggu') === 'menunggu' ? 'aktif' : '' }}">Perlu diterima</a>
        <a href="{{ route('pendaftaran.index', ['tab' => 'diterima']) }}" class="m2-tab {{ request('tab') === 'diterima' ? 'aktif' : '' }}">Antrean hari ini</a>
        <a href="{{ route('pendaftaran.index', ['tab' => 'selesai']) }}" class="m2-tab {{ request('tab') === 'selesai' ? 'aktif' : '' }}">Selesai</a>
    </div>
    <a href="{{ route('pendaftaran.create') }}" class="m2-btn-daftar">+ Daftarkan Pasien Langsung</a>
</div>

<form method="GET" action="{{ route('pendaftaran.index') }}" class="m2-search-wrap">
    <input type="hidden" name="tab" value="{{ request('tab', 'menunggu') }}">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="text" name="q" value="{{ request('q') }}" class="m2-search" placeholder="Cari nama hewan atau pemilik">
</form>

<div class="m2-card">
    <table class="m2-table">
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Pemilik</th>
                <th>Layanan</th>
                <th>Wilayah</th>
                <th>Masuk</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftaran as $item)
                @php
                    $pemilik = $item->pemilik ?? $item->hewan->pemilik ?? null;
                    $namaPemilik = $pemilik->nama_pemilik ?? $pemilik->nama ?? '-';
                    $wilayah = $pemilik->wilayah ?? $pemilik->alamat ?? '-';
                    $jenisRas = collect([$item->hewan->jenis_hewan ?? $item->hewan->jenis ?? null, $item->hewan->ras ?? null])->filter()->implode(' · ');
                    $jamMasuk = $item->created_at ? $item->created_at->format('H.i') : null;
                @endphp
                <tr>
                    <td>
                        <div class="m2-hewan-cell">
                            <div class="m2-avatar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </div>
                            <div>
                                <div class="m2-hewan-nama">{{ $item->hewan->nama_hewan ?? '-' }}</div>
                                <div class="m2-hewan-sub">{{ $jenisRas ?: '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $namaPemilik }}</td>
                    <td>{{ $item->layanan->nama_layanan ?? '-' }}</td>
                    <td>{{ $wilayah }}</td>
                    <td class="m2-masuk">{{ $jamMasuk ? 'Baru masuk ' . $jamMasuk : '-' }}</td>
                    <td class="m2-td-aksi">
                        <a href="{{ route('pendaftaran.periksa', $item) }}" class="m2-btn-periksa">Periksa</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="m2-empty">Belum ada data pendaftaran pada tab ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.sidebar-menu a').forEach(a => {
        const label = a.textContent.trim();
        const aktif = label === 'Pendaftaran';
        a.classList.toggle('aktif', aktif);
        if (aktif) a.href = "{{ route('pendaftaran.index') }}";
        if (label === 'Beranda') a.href = "{{ route('dashboard') }}";
    });
</script>
@endpush
