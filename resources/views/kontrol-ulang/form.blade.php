@extends('layouts.admin')

@section('judul', $jadwal->exists ? 'Ubah Jadwal Kontrol' : 'Atur Jadwal Kontrol')

@section('isi')
@php
    $jamTerpilih = old('jam_kontrol', substr($jadwal->jam_kontrol ?? '', 0, 5));
    $daftarJam = collect(range(16, 41))->map(fn ($i) => sprintf('%02d:%02d', intdiv($i, 2), ($i % 2) * 30));
    if ($jamTerpilih && ! $daftarJam->contains($jamTerpilih)) {
        $daftarJam = $daftarJam->push($jamTerpilih)->sort();
    }
    $aktif = fn ($jenis) => ! $jadwal->exists
        || $jadwal->pengingats->where('jenis', $jenis)->where('status', '!=', 'dibatalkan')->isNotEmpty();
    $ingatH1 = $errors->any() ? (bool) old('ingat_h1') : $aktif('h_minus_1');
    $ingatHariH = $errors->any() ? (bool) old('ingat_hari_h') : $aktif('hari_h_pagi');
@endphp

<a href="{{ url('/kontrol-ulang') }}" class="fj-kembali"><i data-lucide="chevron-left"></i> Kembali ke daftar</a>

<div class="fj-judul">
    <h2>{{ $jadwal->exists ? 'Ubah Jadwal Kontrol' : 'Atur Jadwal Kontrol' }}</h2>
    <p>Pemilik akan diingatkan otomatis lewat WhatsApp</p>
</div>

<form method="POST" class="fj-grid"
      action="{{ url($jadwal->exists ? '/kontrol-ulang/' . $jadwal->id : '/kontrol-ulang') }}">
    @csrf
    @if ($jadwal->exists)
        @method('PUT')
    @endif

    <div class="fj-kartu">
        @foreach ($errors->all() as $error)
            <p class="fj-error">{{ $error }}</p>
        @endforeach

        <label for="hewan_id">Pasien <b>*</b></label>
        <select name="hewan_id" id="hewan_id" required>
            <option value="">Pilih pasien</option>
            @foreach ($daftarHewan as $hewan)
                <option value="{{ $hewan->id_hewan }}"
                        data-hewan="{{ $hewan->nama_hewan }}"
                        data-pemilik="{{ $hewan->pemilik->nama_pemilik }}"
                        @selected(old('hewan_id', $jadwal->hewan_id) == $hewan->id_hewan)>
                    {{ $hewan->nama_hewan }} · {{ $hewan->pemilik->nama_pemilik }}
                </option>
            @endforeach
        </select>

        <label for="dokter_id">Dokter <b>*</b></label>
        <select name="dokter_id" id="dokter_id" required>
            <option value="">Pilih dokter</option>
            @foreach ($daftarDokter as $dokter)
                <option value="{{ $dokter->id_dokter }}" @selected(old('dokter_id', $jadwal->dokter_id) == $dokter->id_dokter)>
                    {{ $dokter->nama_dokter }}
                </option>
            @endforeach
        </select>

        <div class="fj-dua">
            <div>
                <label for="tanggal_kontrol">Tanggal kontrol <b>*</b></label>
                <input type="date" name="tanggal_kontrol" id="tanggal_kontrol" required
                       min="{{ now()->addDay()->format('Y-m-d') }}"
                       value="{{ old('tanggal_kontrol', $jadwal->tanggal_kontrol?->format('Y-m-d')) }}">
            </div>
            <div>
                <label for="jam_kontrol">Jam <b>*</b></label>
                <select name="jam_kontrol" id="jam_kontrol" required>
                    <option value="">Pilih jam</option>
                    @foreach ($daftarJam as $jam)
                        <option value="{{ $jam }}" @selected($jamTerpilih === $jam)>{{ str_replace(':', '.', $jam) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <label for="alasan_kontrol">Alasan kontrol <b>*</b></label>
        <input type="text" name="alasan_kontrol" id="alasan_kontrol" maxlength="500" required
               value="{{ old('alasan_kontrol', $jadwal->alasan_kontrol) }}">

        <h3>Pengingat otomatis</h3>
        <label class="fj-saklar">
            <span>Kirim 1 hari sebelum jadwal</span>
            <input type="checkbox" name="ingat_h1" value="1" @checked($ingatH1)>
        </label>
        <label class="fj-saklar">
            <span>Kirim di hari kontrol, pagi hari</span>
            <input type="checkbox" name="ingat_hari_h" value="1" @checked($ingatHariH)>
        </label>
    </div>

    <div>
        <div class="fj-kartu">
            <h4>Pesan pengingat</h4>
            <div class="fj-pesan" id="pratinjau"></div>
        </div>
        <button type="submit" class="fj-simpan">Simpan Jadwal</button>
        <a href="{{ url('/kontrol-ulang') }}" class="fj-batal">Batal</a>
    </div>
</form>

<style>
    .fj-kembali { display: inline-flex; align-items: center; gap: 4px; color: #64748b; text-decoration: none; font-size: 14px; margin-bottom: 10px; }
    .fj-kembali svg { width: 16px; height: 16px; }
    .fj-judul { margin-bottom: 18px; }
    .fj-judul h2 { margin: 0 0 4px; font-size: 28px; color: #2b2b2b; }
    .fj-judul p { margin: 0; font-size: 14px; color: #64748b; }
    .fj-grid { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 20px; align-items: start; font-size: 14px; }
    .fj-kartu { background: #fff; border: 1px solid #cbd5e1; border-radius: 14px; padding: 24px 28px; }
    .fj-kartu label { display: block; margin: 12px 0 4px; font-size: 13px; }
    .fj-kartu label:first-of-type { margin-top: 0; }
    .fj-kartu label b { color: #c0392b; }
    .fj-kartu input[type=text], .fj-kartu input[type=date], .fj-kartu select {
        width: 100%; height: 44px; box-sizing: border-box; padding: 0 14px; font: inherit; font-size: 14px;
        background: #fff; border: 1px solid #cbd5e1; border-radius: 10px;
    }
    .fj-dua { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .fj-dua label { margin-top: 12px !important; }
    .fj-kartu h3 { color: #a02c40; font-size: 17px; margin: 28px 0 12px; }
    .fj-kartu h4 { margin: 0 0 12px; font-size: 17px; }
    .fj-kartu .fj-saklar {
        display: flex; justify-content: space-between; align-items: center; gap: 12px;
        background: #eaf0f8; border-radius: 10px; padding: 12px 18px; margin: 0 0 10px; font-size: 14px; cursor: pointer;
    }
    .fj-saklar input {
        appearance: none; flex: 0 0 44px; height: 24px; border-radius: 999px; background: #cbd5e1;
        position: relative; cursor: pointer; margin: 0;
    }
    .fj-saklar input::after {
        content: ""; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px;
        border-radius: 50%; background: #fff; transition: left .2s;
    }
    .fj-saklar input:checked { background: #4a6e9c; }
    .fj-saklar input:checked::after { left: 23px; }
    .fj-pesan { background: #e9f6ec; border-radius: 10px; padding: 16px 18px; min-height: 210px; line-height: 2; white-space: pre-line; }
    .fj-simpan, .fj-batal {
        display: block; width: 100%; box-sizing: border-box; text-align: center; border-radius: 10px;
        font: inherit; font-size: 14px; font-weight: 600; cursor: pointer;
    }
    .fj-simpan { background: #b05060; color: #fff; border: 0; padding: 16px; margin-top: 20px; }
    .fj-batal { background: #fff; border: 1px solid #cbd5e1; color: #1e293b; text-decoration: none; padding: 13px; margin-top: 12px; }
    .fj-error { color: #b00020; margin: 0 0 6px; }
    @media (max-width: 992px) { .fj-grid, .fj-dua { grid-template-columns: 1fr; } }
    .fj-kembali, .fj-judul, .fj-grid { zoom: 0.8; }
</style>

<script>
    (function () {
        const pasien = document.getElementById('hewan_id');
        const tanggal = document.getElementById('tanggal_kontrol');
        const jam = document.getElementById('jam_kontrol');

        function perbarui() {
            const p = pasien.selectedOptions[0];
            const tgl = tanggal.value
                ? new Date(tanggal.value + 'T00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' })
                : '(tanggal)';
            document.getElementById('pratinjau').textContent =
                'Halo ' + (p.dataset.pemilik || '(pemilik)') + ',\n' +
                (p.dataset.hewan || '(hewan)') + ' dijadwalkan kontrol di Cherry Pet Clinic pada ' +
                tgl + ' pukul ' + (jam.value ? jam.value.replace(':', '.') : '(jam)') + '.\nSampai jumpa!';
        }

        [pasien, tanggal, jam].forEach(el => el.addEventListener('change', perbarui));
        perbarui();
        if (window.lucide) lucide.createIcons();
    })();
</script>
@endsection