@extends('layouts.publik')
@section('judul', 'Tiket Antrean Digital - Cherry Pet Clinic')

@section('isi')
<div style="max-width: 960px; margin: 40px auto; padding: 0 20px; font-family: 'Poppins', sans-serif;">

    @if ($pendaftaran->status === 'Menunggu Verifikasi')
        {{-- KONDISI 1: Belum di-ACC Admin --}}
        <div style="background:#fff; border:1px solid #E2E8F0; border-radius:16px; padding:40px; text-align:center;">
            <h2 style="color:#A64B59; margin-bottom:8px;">Menunggu Verifikasi Admin</h2>
            <p style="color:#6B7A90; font-size:14px; margin-bottom:20px;">
                Reservasi Anda atas nama <strong>{{ $pendaftaran->hewan->nama_hewan ?? '-' }}</strong>
                sudah diterima sistem. Halaman ini akan otomatis diperbarui begitu admin mengonfirmasi.
            </p>
            <div style="display:inline-block; background:#FCECEF; color:#A64B59; padding:8px 18px; border-radius:999px; font-size:13px; font-weight:600;">
                Kode Reservasi: {{ $pendaftaran->kode_reservasi }}
            </div>
        </div>

        {{-- Auto-refresh tiap 5 detik selama belum di-ACC --}}
        <script>
            setTimeout(() => {
                window.location.reload();
            }, 5000);
        </script>

       @elseif (in_array($pendaftaran->status, ['Diterima', 'Selesai']))
        {{-- KONDISI 2: Sudah di-ACC Admin (Tiket Antrean Digital) --}}
        <h1 style="font-size:26px; font-weight:700; color:#243046; margin-bottom:6px;">Tiket Antrean Digital</h1>
        <p style="font-size:13px; color:#6B7A90; margin-bottom:24px;">
            Pantau status pendaftaran secara real-time. Tunjukkan tiket ini ke petugas saat tiba di klinik.
        </p>

        <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px; align-items:start;">
            <div style="background:#fff; border:1px solid #E2E8F0; border-radius:16px; overflow:hidden; display:grid; grid-template-columns:1fr 2fr;">
                <div style="background:#A64B59; color:#fff; padding:28px 20px; text-align:center; display:flex; flex-direction:column; justify-content:center;">
                    <div style="font-size:11px; letter-spacing:1px; opacity:.9;">NOMOR ANTREAN</div>
                    <div style="font-size:48px; font-weight:800; margin:8px 0;">
                        {{ $pendaftaran->antrian->nomor_antrean ?? '-' }}
                    </div>
                    <div style="font-size:12px; opacity:.9;">
                        Sedang dilayani: {{ $sedangDilayani->nomor_antrean ?? '-' }}
                    </div>
                </div>
                <div style="padding:24px;">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; font-size:13px;">
                        <div>
                            <div style="color:#6B7A90; font-size:11px;">Jam Kunjungan</div>
                            <strong>{{ $pendaftaran->jam_kunjungan ?? '-' }} WIB</strong>
                        </div>
                        <div>
                            <div style="color:#6B7A90; font-size:11px;">Dokter</div>
                            <strong>{{ $pendaftaran->dokter->nama_dokter ?? '-' }}</strong>
                        </div>
                        <div>
                            <div style="color:#6B7A90; font-size:11px;">Tanggal Kunjungan</div>
                            <strong>{{ \Carbon\Carbon::parse($pendaftaran->tgl_kunjungan)->translatedFormat('d F Y') }}</strong>
                        </div>
                        <div>
                            <div style="color:#6B7A90; font-size:11px;">Pasien</div>
                            <strong>{{ $pendaftaran->hewan->nama_hewan ?? '-' }} · {{ $pendaftaran->hewan->pemilik->nama_pemilik ?? '-' }}</strong>
                        </div>
                    </div>

                    <div style="margin-top:20px; background:#EDF2F7; padding:12px 16px; border-radius:10px; font-size:13px; color:#243046;">
                        <strong>Antrean Anda: {{ $sisaAntrean }} antrean lagi</strong>
                    </div>
                </div>
            </div>

            <div style="background:#fff; border:1px solid #E2E8F0; border-radius:16px; padding:20px; text-align:center;">
                <div style="font-weight:700; color:#243046; margin-bottom:12px;">Tiket QR</div>
                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($pendaftaran->kode_reservasi) }}"
                    alt="QR Code"
                    style="width:160px; height:160px; margin:0 auto 12px; display:block;"
                >
                <div style="font-size:12px; color:#6B7A90;">Kode Reservasi</div>
                <div style="font-weight:700; color:#A64B59; margin-top:4px;">
                    {{ $pendaftaran->kode_reservasi }}
                </div>
            </div>
        </div>

               <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:14px;">
            <a href="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($pendaftaran->kode_reservasi) }}"
               target="_blank" rel="noopener"
               style="display:flex; align-items:center; justify-content:center; padding:13px 20px; border-radius:10px; border:1.5px solid #A64B59; background:#fff; color:#A64B59; font-size:14px; font-weight:600; text-decoration:none;">
                Unduh / Lihat QR
            </a>

            @php
                $idTagihan = $pendaftaran->antrian?->pemeriksaan?->tagihan?->id_tagihan ?? null;
            @endphp

            @if ($idTagihan)
                <a href="{{ route('owner.pembayaran.show', $idTagihan) }}"
                   style="display:flex; align-items:center; justify-content:center; padding:13px 20px; border-radius:10px; border:1.5px solid #A64B59; background:#A64B59; color:#fff; font-size:14px; font-weight:600; text-decoration:none;">
                    Lakukan Pembayaran
                </a>
            @else
                <a href="javascript:void(0)"
                   onclick="alert('Tagihan belum dibuat oleh admin. Silakan tunggu hingga pemeriksaan selesai.')"
                   style="display:flex; align-items:center; justify-content:center; padding:13px 20px; border-radius:10px; border:1.5px solid #CBD6EA; background:#CBD6EA; color:#667388; font-size:14px; font-weight:600; text-decoration:none; cursor:not-allowed;">
                    Menunggu Tagihan
                </a>
            @endif
        </div>

    @else
        {{-- KONDISI 3: Ditolak / Status lain --}}
        <div style="background:#fff; border:1px solid #E2E8F0; border-radius:16px; padding:40px; text-align:center;">
            <h2 style="color:#243046; margin-bottom:8px;">Status Reservasi: {{ $pendaftaran->status }}</h2>
            @if ($pendaftaran->alasan_tolak)
                <p style="color:#A64B59; font-size:14px; margin-bottom:8px;">
                    Alasan: {{ $pendaftaran->alasan_tolak }}
                </p>
            @endif
            <p style="color:#6B7A90; font-size:14px;">Silakan hubungi admin klinik untuk informasi lebih lanjut.</p>
        </div>
    @endif

</div>
@endsection
