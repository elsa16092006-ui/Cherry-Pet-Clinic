@extends('layouts.admin')

@section('judul', 'Kontrol Ulang')

@section('isi')
<style>
    .page-header, .tabs-row, .tab-content { zoom: 0.8; }
    .tab-content { overflow-x: auto; }
</style>
<div class="page-header">
    <div>
        <h2>Kontrol Ulang</h2>
        <p id="page-description">Jadwal kontrol yang akan datang</p>
    </div>
</div>

<div class="tabs-row">
    <div class="tabs">
        <button class="tab-btn" onclick="switchTab('hari_ini', this)">Hari ini</button>
        <button class="tab-btn" onclick="switchTab('terlambat', this)">Terlambat</button>
        <button class="tab-btn active" onclick="switchTab('mendatang', this)">Mendatang</button>
    </div>
    <a href="/kontrol-ulang/create" class="btn-primary">
        <i data-lucide="plus"></i> Atur Jadwal Baru
    </a>
</div>

<!-- ==================== TAB HARI INI ==================== -->
<div id="tab-hari_ini" class="tab-content" style="display: none;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Jam</th>
                <th>Alasan kontrol</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($hariIni as $item)
                <tr>
                    <td>
                        <div class="pet-info">
                            <div class="pet-avatar"><i data-lucide="user"></i></div>
                            <div>
                                <span class="pet-name">{{ $item->hewan->nama_hewan }}</span>
                                <span class="pet-owner">{{ $item->pemilik->nama_pemilik }}</span>
                            </div>
                        </div>
                    </td>
                    <td><b>{{ \Carbon\Carbon::parse($item->jam_kontrol)->format('H.i') }}</b></td>
                    <td>{{ $item->alasan }}</td>
                    <td><span class="badge badge-gray">{{ ucfirst(str_replace('_', ' ', $item->status_kontrol)) }}</span></td>
                    <td style="text-align: right;">
                        <div class="aksi-group">
                            <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                                data-id="{{ $item->id_kontrol }}"
                                data-nama-pemilik="{{ $item->pemilik->nama_pemilik }}"
                                data-nama-hewan="{{ $item->hewan->nama_hewan }}"
                                data-nomor-hp="{{ $item->no_hp_pemilik }}"
                                data-kode-reservasi="{{ $item->kode_reservasi }}"
                                data-waktu="hari ini jam {{ \Carbon\Carbon::parse($item->jam_kontrol)->format('H.i') }}"
                                data-alasan="{{ $item->alasan }}">
                                <i data-lucide="phone"></i> Hubungi
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada jadwal hari ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ==================== TAB TERLAMBAT ==================== -->
<div id="tab-terlambat" class="tab-content" style="display: none;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Jadwal kontrol</th>
                <th>Keterangan</th>
                <th>Terakhir dihubungi</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($terlambat as $item)
                <tr>
                    <td>
                        <div class="pet-info">
                            <div class="pet-avatar"><i data-lucide="user"></i></div>
                            <div>
                                <span class="pet-name">{{ $item->hewan->nama_hewan }}</span>
                                <span class="pet-owner">{{ $item->pemilik->nama_pemilik }}</span>
                            </div>
                        </div>
                    </td>
                    <td>{{ $item->tgl_kontrol->locale('id')->isoFormat('D MMM YYYY') }}</td>
                    <td><span class="badge badge-danger">Terlambat {{ abs($item->hari_terlambat) }} hari</span></td>
                    <td>{{ $item->terakhir_dihubungi ? $item->terakhir_dihubungi->locale('id')->diffForHumans() : 'Belum pernah' }}</td>
                    <td style="text-align: right;">
                        <div class="aksi-group">
                            <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                                data-id="{{ $item->id_kontrol }}"
                                data-nama-pemilik="{{ $item->pemilik->nama_pemilik }}"
                                data-nama-hewan="{{ $item->hewan->nama_hewan }}"
                                data-nomor-hp="{{ $item->no_hp_pemilik }}"
                                data-kode-reservasi="{{ $item->kode_reservasi }}"
                                data-waktu="{{ $item->tgl_kontrol->locale('id')->isoFormat('D MMM YYYY') }}"
                                data-terlambat="{{ abs($item->hari_terlambat) }} hari">
                                <i data-lucide="phone"></i> Hubungi
                            </button>
                            <button class="btn-ubah" onclick="bukaModalUbah(this)"
                                data-id="{{ $item->id_kontrol }}"
                                data-nama="{{ $item->hewan->nama_hewan }}"
                                data-pemilik="{{ $item->pemilik->nama_pemilik }}"
                                data-tanggal="{{ $item->tgl_kontrol->locale('id')->isoFormat('D MMM YYYY') }}">
                                Ubah
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada jadwal terlambat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ==================== TAB MENDATANG ==================== -->
<div id="tab-mendatang" class="tab-content">
    @if (session('success'))
        <p><span class="badge badge-success">{{ session('success') }}</span></p>
    @endif

    <table class="data-table">
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Alasan kontrol</th>
                <th>Pengingat</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mendatang as $item)
                @php $pengingat = $item->pengingats->sortByDesc('id_pengingat')->first(); @endphp
                <tr>
                    <td>
                        <div class="pet-info">
                            <div class="pet-avatar"><i data-lucide="user"></i></div>
                            <div>
                                <span class="pet-name">{{ $item->hewan->nama_hewan }}</span>
                                <span class="pet-owner">{{ $item->pemilik->nama_pemilik }}</span>
                            </div>
                        </div>
                    </td>
                    <td>{{ $item->tanggal_formatted }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->jam_kontrol)->format('H.i') }}</td>
                    <td>{{ $item->alasan }}</td>
                    <td>
                        <span class="badge {{ $pengingat?->status_kirim === 'terkirim' ? 'badge-success' : 'badge-gray' }}">
                            {{ $pengingat ? 'Pengingat ' . $pengingat->status_kirim : 'Belum ada pengingat' }}
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <div class="aksi-group">
                            <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                                data-id="{{ $item->id_kontrol }}"
                                data-nama-pemilik="{{ $item->pemilik->nama_pemilik }}"
                                data-nama-hewan="{{ $item->hewan->nama_hewan }}"
                                data-nomor-hp="{{ $item->no_hp_pemilik }}"
                                data-kode-reservasi="{{ $item->kode_reservasi }}"
                                data-waktu="{{ $item->tanggal_formatted }} jam {{ \Carbon\Carbon::parse($item->jam_kontrol)->format('H.i') }}"
                                data-alasan="{{ $item->alasan }}">
                                <i data-lucide="phone"></i> Hubungi
                            </button>
                            <a href="{{ url('/kontrol-ulang/' . $item->id_kontrol . '/edit') }}"
                               class="btn-ubah" style="text-decoration: none;">Ubah</a>
                            <form method="POST" action="{{ url('/kontrol-ulang/' . $item->id_kontrol) }}"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-ubah">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada jadwal mendatang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <p style="color: var(--text-muted); font-size: 13px; margin-top: 15px;">
        Menampilkan {{ $mendatang->count() }} jadwal
    </p>
</div>

<!-- ==================== INCLUDE SEMUA MODAL ==================== -->
@include('kontrol-ulang.partials._modal-hubungi')
@include('kontrol-ulang.partials._modal-ubah')
@include('kontrol-ulang.partials._modal-sukses-ubah')
@include('kontrol-ulang.partials._modal-sukses')

<!-- Form tersembunyi untuk menyimpan jadwal ulang -->
<form id="form-jadwal-ulang" method="POST" style="display: none;">
    @csrf
    @method('PATCH')
    <input type="hidden" name="tgl_kontrol">
    <input type="hidden" name="jam_kontrol">
</form>

@if ($errors->any())
    <script>alert(@json($errors->first()));</script>
@endif

<script>
    const descriptions = {
        'hari_ini': 'Pasien yang dijadwalkan kontrol hari ini',
        'terlambat': 'Pasien yang sudah lewat jadwal kontrol. Hubungi lewat WhatsApp atau telepon',
        'mendatang': 'Jadwal kontrol yang akan datang'
    };

    function switchTab(tabName, btnElement) {
        document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
        document.getElementById('tab-' + tabName).style.display = 'block';
        btnElement.classList.add('active');
        document.getElementById('page-description').textContent = descriptions[tabName];
    }

    // =========================================
    // MODAL HUBUNGI (DINAMIS PER BARIS)
    // =========================================
    let idHubungi = null;

    function bukaModalHubungi(btn) {
        idHubungi = btn.dataset.id;
        const pemilik  = btn.dataset.namaPemilik;
        const hewan    = btn.dataset.namaHewan;
        const nomor    = btn.dataset.nomorHp;
        const kode     = btn.dataset.kodeReservasi;
        const waktu    = btn.dataset.waktu;
        const alasan   = btn.dataset.alasan || '';
        const terlambat = btn.dataset.terlambat || '';

        document.getElementById('modal-title').textContent = 'Hubungi ' + pemilik;

        let subtitle = hewan + ' · kontrol ' + waktu;
        if (terlambat) subtitle += ' · terlambat ' + terlambat;
        document.getElementById('modal-subtitle').textContent = subtitle;

        document.getElementById('nomor-wa').textContent = nomor;
        document.getElementById('kode-reservasi-modal').textContent = kode;

        let pesan;
        if (terlambat) {
            pesan = 'Halo ' + pemilik + ', ' + hewan + ' sudah terlambat ' + terlambat +
                    ' untuk kontrol ulang di Cherry Pet Clinic. Mohon segera hubungi kami untuk menjadwalkan ulang. Kode reservasi Anda: ' + kode + '. Terima kasih.';
        } else {
            pesan = 'Halo ' + pemilik + ', ' + hewan + ' dijadwalkan kontrol di Cherry Pet Clinic pada ' +
                    waktu + ' untuk ' + alasan + '. Mohon konfirmasi kehadiran Anda. Kode reservasi Anda: ' + kode + '. Terima kasih.';
        }
        document.getElementById('pesan-wa').value = pesan;

        document.getElementById('modal-hubungi').style.display = 'flex';
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function kirimWhatsApp() {
        const nomor = document.getElementById('nomor-wa').textContent.trim();
        const pesan = document.getElementById('pesan-wa').value;
        const nomorFormat = nomor.replace(/[\s-]/g, '').replace(/^0/, '62');
        window.open('https://wa.me/' + nomorFormat + '?text=' + encodeURIComponent(pesan), '_blank');

        // Catat waktu terakhir dihubungi, lalu muat ulang tab yang sedang dibuka
        const tab = document.querySelector('.tab-btn.active').textContent.trim();
        fetch("{{ url('/kontrol-ulang') }}/" + idHubungi + '/dihubungi', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        }).then(function (res) {
            if (!res.ok) return alert('Gagal mencatat waktu dihubungi.');
            window.location.href = "{{ url('/kontrol-ulang') }}?tab=" + encodeURIComponent(tab);
        });
    }

    function tutupModalHubungi() {
        document.getElementById('modal-hubungi').style.display = 'none';
    }

    // =========================================
    // MODAL UBAH JADWAL
    // =========================================
    let dataUbahSementara = {};

    function bukaModalUbah(button) {
        const { id, nama, pemilik, tanggal } = button.dataset;
        dataUbahSementara = { id };
        document.getElementById('modal-ubah-info').textContent =
            nama + ' · ' + pemilik + ' · jadwal lama ' + tanggal;
        document.getElementById('modal-ubah').style.display = 'flex';
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function tutupModalUbah() {
        document.getElementById('modal-ubah').style.display = 'none';
    }

    function simpanPerubahan() {
        const tanggal = document.getElementById('modal-ubah-tanggal').value;
        const jam = document.getElementById('modal-ubah-jam').value.replace('.', ':');

        if (!tanggal || !jam) {
            alert('Tanggal dan jam wajib diisi.');
            return;
        }

        const form = document.getElementById('form-jadwal-ulang');
        form.action = "{{ url('/kontrol-ulang') }}/" + dataUbahSementara.id + '/jadwal-ulang';
        form.elements['tgl_kontrol'].value = tanggal;
        form.elements['jam_kontrol'].value = jam;
        form.submit();
    }

    function formatTanggal(tanggalStr) {
        const bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
        const hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const d = new Date(tanggalStr);
        return hari[d.getDay()] + ', ' + d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
    }

    // =========================================
    // MODAL SUKSES GENERIK
    // =========================================
    function tutupModalSukses() {
        document.getElementById('modal-sukses').style.display = 'none';
    }

    // =========================================
    // TUTUP SEMUA MODAL & NAVIGASI
    // =========================================
    function tutupSemuaModal() {
        document.getElementById('modal-ubah').style.display = 'none';
        document.getElementById('modal-sukses-ubah').style.display = 'none';
        document.getElementById('modal-hubungi').style.display = 'none';
        document.getElementById('modal-sukses').style.display = 'none';
    }

    function lihatMendatang() {
        tutupSemuaModal();
        const tabMendatang = document.querySelector('.tab-btn[onclick*="mendatang"]');
        if (tabMendatang) switchTab('mendatang', tabMendatang);
    }

    document.addEventListener('click', function(e) {
        const modalHubungi = document.getElementById('modal-hubungi');
        const modalUbah = document.getElementById('modal-ubah');
        const modalSuksesUbah = document.getElementById('modal-sukses-ubah');
        const modalSukses = document.getElementById('modal-sukses');

        if (e.target === modalHubungi) tutupModalHubungi();
        if (e.target === modalUbah) tutupModalUbah();
        if (e.target === modalSuksesUbah) tutupSemuaModal();
        if (e.target === modalSukses) tutupModalSukses();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') tutupSemuaModal();
    });

    if (typeof lucide !== 'undefined') lucide.createIcons();

    window.addEventListener('load', function () {
        const tab = new URLSearchParams(window.location.search).get('tab');
        if (!tab) return;

        const tombol = Array.from(document.querySelectorAll('button, a'))
            .find(el => el.textContent.trim().toLowerCase() === tab.toLowerCase());

        if (tombol) tombol.click();
    });

    // =========================================
    // POPUP SUKSES SETELAH DATA TERSIMPAN
    // =========================================
    const hasilUbah = @json(session('ubah'));
    if (hasilUbah) {
        document.getElementById('sukses-pasien').textContent = hasilUbah.pasien;
        document.getElementById('sukses-lama').textContent = hasilUbah.lama;
        document.getElementById('sukses-baru').textContent =
            formatTanggal(hasilUbah.baru) + ' · ' + hasilUbah.jam;
        document.getElementById('modal-sukses-ubah').style.display = 'flex';
    }
</script>
@endsection