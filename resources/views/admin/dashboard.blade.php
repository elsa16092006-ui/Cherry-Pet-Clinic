@extends('layouts.admin')

@section('judul', 'Dashboard - Cherry Pet Clinic')

@section('isi')
    <h1 class="dash-judul">Selamat pagi, Admin</h1>
    <p class="dash-tanggal">{{ now()->isoFormat('dddd, D MMMM Y') }}</p>

    <style>
        .dash-judul { font-size: 26px; font-weight: 700; color: #2F3B52; }
        .dash-tanggal { color: #667388; font-size: 14px; margin-bottom: 24px; }

        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 24px; }
        .stat-card { background: #fff; border: 1px solid #CBD6EA; border-radius: 14px; padding: 20px; }
        .stat-head { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
        .stat-ikon { width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .stat-ikon svg { width: 20px; height: 20px; }
        .stat-ikon.biru { background: #EAF0F7; color: #2F3B52; }
        .stat-ikon.kuning { background: #FBF0D6; color: #7A5A12; }
        .stat-ikon.merah { background: #FAEEF0; color: #9E2A3B; }
        .stat-judul { font-size: 14px; font-weight: 600; color: #2F3B52; }
        .stat-angka { font-size: 30px; font-weight: 700; color: #2F3B52; }
        .stat-sub { font-size: 12px; color: #667388; }

        .panel-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 18px; align-items: stretch; }
        .panel { background: #fff; border: 1px solid #CBD6EA; border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; }
        .panel-head { background: #EAF0F7; padding: 16px 20px; font-size: 16px; font-weight: 600; color: #2F3B52; flex-shrink: 0; }
        .panel-body { padding: 8px 20px; flex: 1; display: flex; flex-direction: column; justify-content: flex-start; }
        .antre-item { display: flex; align-items: center; gap: 14px; padding: 14px 0; border-bottom: 1px solid #EAF0F7; }
        .antre-item:last-child { border-bottom: none; }
        .antre-badge { background: #FAEEF0; color: #9E2A3B; font-weight: 600; font-size: 13px; padding: 10px 12px; border-radius: 10px; }
        .antre-info { flex: 1; }
        .antre-nama { font-weight: 600; font-size: 15px; color: #2F3B52; }
        .antre-detail { font-size: 13px; color: #667388; }
        .pill { font-size: 12px; padding: 6px 14px; border-radius: 20px; font-weight: 500; }
        .pill.biru { background: #D5E3F3; color: #456E9C; }
        .pill.kuning { background: #FBF0D6; color: #7A5A12; }

        .kerja-item { display: flex; align-items: center; gap: 12px; padding: 18px 0; border-bottom: 1px solid #EAF0F7; }
        .kerja-item:last-child { border-bottom: none; }
        .kerja-ikon { width: 38px; height: 38px; border-radius: 50%; background: #FAEEF0; color: #9E2A3B; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .kerja-ikon svg { width: 18px; height: 18px; }
        .kerja-info { flex: 1; }
        .kerja-judul { font-weight: 600; font-size: 14px; color: #2F3B52; }
        .kerja-sub { font-size: 12px; color: #667388; }
        .btn-lihat { background: #FAEEF0; color: #9E2A3B; border: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; transition: all .2s; }
        .btn-lihat:hover { background: #9E2A3B; color: #fff; }

        @media (max-width: 1000px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .panel-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-head">
                <div class="stat-ikon biru"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></div>
                <div class="stat-judul">Pendaftaran baru</div>
            </div>
            <div class="stat-angka">{{ $pendaftaranBaru }}</div>
            <div class="stat-sub">perlu diterima</div>
        </div>
        <div class="stat-card">
            <div class="stat-head">
                <div class="stat-ikon kuning"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg></div>
                <div class="stat-judul">Perlu dibuat tagihan</div>
            </div>
            <div class="stat-angka">{{ $perluDibuatTagihan ?? 0 }}</div>
            <div class="stat-sub">pasien selesai periksa</div>
        </div>
        <div class="stat-card">
            <div class="stat-head">
                <div class="stat-ikon merah"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg></div>
                <div class="stat-judul">Stok menipis</div>
            </div>
            <div class="stat-angka">{{ $stokMenipis ?? 0 }}</div>
            <div class="stat-sub">barang hampir habis</div>
        </div>
        <div class="stat-card">
            <div class="stat-head">
                <div class="stat-ikon merah"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg></div>
                <div class="stat-judul">Kontrol terlambat</div>
            </div>
            <div class="stat-angka">{{ $kontrolTerlambat ?? 0 }}</div>
            <div class="stat-sub">pasien perlu dihubungi</div>
        </div>
    </div>

    <div class="panel-grid">
        <div class="panel">
            <div class="panel-head">Antrean hari ini</div>
            <div class="panel-body">
                @forelse($antreanHariIni as $item)
                    @php
                        $statusAntrean = $item->antrian->status_antrean ?? 'Menunggu';
                        $pillClass = $statusAntrean === 'Menunggu' ? 'kuning' : 'biru';
                    @endphp
                    <div class="antre-item">
                        <div class="antre-badge">{{ $item->antrian->nomor_antrean ?? '-' }}</div>
                        <div class="antre-info">
                            <div class="antre-nama">{{ $item->hewan->nama_hewan ?? '-' }}</div>
                            <div class="antre-detail">
                                {{ $item->hewan->jenis ?? '-' }} · {{ $item->hewan->pemilik->nama_pemilik ?? '-' }}
                            </div>
                        </div>
                        <span class="pill {{ $pillClass }}">{{ $statusAntrean }}</span>
                    </div>
                @empty
                    <div class="antre-item">
                        <div class="antre-info">
                            <div class="antre-detail">Belum ada antrean hari ini.</div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">Perlu dikerjakan</div>
            <div class="panel-body">
                <div class="kerja-item">
                    <div class="kerja-ikon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></div>
                    <div class="kerja-info">
                        <div class="kerja-judul">Terima {{ $pendaftaranBaru }} pendaftaran baru</div>
                        <div class="kerja-sub">Dari formulir online</div>
                    </div>
                    <a href="{{ route('pendaftaran.index', ['tab' => 'perlu_diterima']) }}" class="btn-lihat" style="text-decoration:none;">Lihat</a>
                </div>
                <div class="kerja-item">
                    <div class="kerja-ikon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg></div>
                    <div class="kerja-info">
                        <div class="kerja-judul">{{ $perluDibuatTagihan ?? 0 }} Pasien perlu dibuat tagihan</div>
                        <div class="kerja-sub">Pemeriksaan sudah selesai</div>
                    </div>
                    <a href="{{ route('stok-kasir.tagihan.index', ['tab' => 'perlu_dibuat']) }}" class="btn-lihat" style="text-decoration:none;">Lihat</a>
                </div>
                <div class="kerja-item">
                    <div class="kerja-ikon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" x2="21" y1="6" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div>
                    <div class="kerja-info">
                        <div class="kerja-judul">Lihat Stok Barang Menipis</div>
                        <div class="kerja-sub">{{ $stokMenipis ?? 0 }} barang hampir habis</div>
                    </div>
                    <a href="{{ route('stok-kasir.barang.index') }}" class="btn-lihat" style="text-decoration:none;">Lihat</a>
                </div>
                <div class="kerja-item">
                    <div class="kerja-ikon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg></div>
                    <div class="kerja-info">
                        <div class="kerja-judul">Hubungi {{ $kontrolTerlambat ?? 0 }} pasien kontrol</div>
                        <div class="kerja-sub">Jadwal kontrol sudah lewat</div>
                    </div>
                    <a href="{{ url('/kontrol-ulang') }}" class="btn-lihat" style="text-decoration:none;">Lihat</a>
                </div>
            </div>
        </div>
    </div>
@endsection
