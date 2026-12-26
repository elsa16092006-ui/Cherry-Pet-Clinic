@extends('layouts.admin')

@section('judul', 'Kontrol Ulang')

@section('isi')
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
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Kopi</span>
                            <span class="pet-owner">Ibu Lia</span>
                        </div>
                    </div>
                </td>
                <td><b>10.00</b></td>
                <td>Cek hasil pengobatan kutu</td>
                <td><span class="badge badge-gray">Belum datang</span></td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                            data-nama-pemilik="Ibu Lia"
                            data-nama-hewan="Kopi"
                            data-nomor-hp="085722050591"
                            data-kode-reservasi="RES-20261111-001"
                            data-waktu="hari ini jam 10.00"
                            data-alasan="Cek hasil pengobatan kutu">
                            <i data-lucide="phone"></i> Hubungi
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Nino</span>
                            <span class="pet-owner">Pak Eko</span>
                        </div>
                    </div>
                </td>
                <td><b>11.00</b></td>
                <td>Suntik vaksin lanjutan</td>
                <td><span class="badge badge-gray">Belum datang</span></td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                            data-nama-pemilik="Pak Eko"
                            data-nama-hewan="Nino"
                            data-nomor-hp="085722050591"
                            data-kode-reservasi="RES-20261111-002"
                            data-waktu="hari ini jam 11.00"
                            data-alasan="Suntik vaksin lanjutan">
                            <i data-lucide="phone"></i> Hubungi
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Tom</span>
                            <span class="pet-owner">Ibu Yuni</span>
                        </div>
                    </div>
                </td>
                <td><b>13.00</b></td>
                <td>Cek luka operasi</td>
                <td><span class="badge badge-gray">Belum datang</span></td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                            data-nama-pemilik="Ibu Yuni"
                            data-nama-hewan="Tom"
                            data-nomor-hp="085722050591"
                            data-kode-reservasi="RES-20261111-003"
                            data-waktu="hari ini jam 13.00"
                            data-alasan="Cek luka operasi">
                            <i data-lucide="phone"></i> Hubungi
                        </button>
                    </div>
                </td>
            </tr>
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
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Molly</span>
                            <span class="pet-owner">Ibu Rina</span>
                        </div>
                    </div>
                </td>
                <td>30 Okt 2026</td>
                <td><span class="badge badge-danger">Terlambat 12 hari</span></td>
                <td>Belum pernah</td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                            data-nama-pemilik="Ibu Rina"
                            data-nama-hewan="Molly"
                            data-nomor-hp="085722050591"
                            data-kode-reservasi="RES-20261030-004"
                            data-waktu="30 Okt 2026"
                            data-terlambat="12 hari">
                            <i data-lucide="phone"></i> Hubungi
                        </button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Molly" data-pemilik="Ibu Rina" data-tanggal="30 Okt 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Choco</span>
                            <span class="pet-owner">Pak Dedi</span>
                        </div>
                    </div>
                </td>
                <td>3 Nov 2026</td>
                <td><span class="badge badge-danger">Terlambat 8 hari</span></td>
                <td>Kemarin, tidak diangkat</td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                            data-nama-pemilik="Pak Dedi"
                            data-nama-hewan="Choco"
                            data-nomor-hp="085722050591"
                            data-kode-reservasi="RES-20261103-005"
                            data-waktu="3 Nov 2026"
                            data-terlambat="8 hari">
                            <i data-lucide="phone"></i> Hubungi
                        </button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Choco" data-pemilik="Pak Dedi" data-tanggal="3 Nov 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Simba</span>
                            <span class="pet-owner">Ibu Wati</span>
                        </div>
                    </div>
                </td>
                <td>5 Nov 2026</td>
                <td><span class="badge badge-danger">Terlambat 6 hari</span></td>
                <td>Belum pernah</td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                            data-nama-pemilik="Ibu Wati"
                            data-nama-hewan="Simba"
                            data-nomor-hp="085722050591"
                            data-kode-reservasi="RES-20261105-006"
                            data-waktu="5 Nov 2026"
                            data-terlambat="6 hari">
                            <i data-lucide="phone"></i> Hubungi
                        </button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Simba" data-pemilik="Ibu Wati" data-tanggal="5 Nov 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Luna</span>
                            <span class="pet-owner">Pak Budi</span>
                        </div>
                    </div>
                </td>
                <td>6 Nov 2026</td>
                <td><span class="badge badge-danger">Terlambat 5 hari</span></td>
                <td>Belum pernah</td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                            data-nama-pemilik="Pak Budi"
                            data-nama-hewan="Luna"
                            data-nomor-hp="085722050591"
                            data-kode-reservasi="RES-20261106-007"
                            data-waktu="6 Nov 2026"
                            data-terlambat="5 hari">
                            <i data-lucide="phone"></i> Hubungi
                        </button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Luna" data-pemilik="Pak Budi" data-tanggal="6 Nov 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Bruno</span>
                            <span class="pet-owner">Ibu Ani</span>
                        </div>
                    </div>
                </td>
                <td>8 Nov 2026</td>
                <td><span class="badge badge-danger">Terlambat 3 hari</span></td>
                <td>Belum pernah</td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-hubungi" onclick="bukaModalHubungi(this)"
                            data-nama-pemilik="Ibu Ani"
                            data-nama-hewan="Bruno"
                            data-nomor-hp="085722050591"
                            data-kode-reservasi="RES-20261108-008"
                            data-waktu="8 Nov 2026"
                            data-terlambat="3 hari">
                            <i data-lucide="phone"></i> Hubungi
                        </button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Bruno" data-pemilik="Ibu Ani" data-tanggal="8 Nov 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- ==================== TAB MENDATANG ==================== -->
<div id="tab-mendatang" class="tab-content">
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
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Rio</span>
                            <span class="pet-owner">Pak Andi</span>
                        </div>
                    </div>
                </td>
                <td>Kamis, 12 Nov 2026</td>
                <td>09.00</td>
                <td>Cek hasil pengobatan</td>
                <td><span class="badge badge-success">Pengingat terkirim</span></td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Rio" data-pemilik="Pak Andi" data-tanggal="Kamis, 12 Nov 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Cleo</span>
                            <span class="pet-owner">Ibu Ratna</span>
                        </div>
                    </div>
                </td>
                <td>Jumat, 13 Nov 2026</td>
                <td>10.30</td>
                <td>Suntik vaksin lanjutan</td>
                <td><span class="badge badge-gray">Pengingat terjadwal</span></td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Cleo" data-pemilik="Ibu Ratna" data-tanggal="Jumat, 13 Nov 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Daisy</span>
                            <span class="pet-owner">Pak Rudi</span>
                        </div>
                    </div>
                </td>
                <td>Sabtu, 14 Nov 2026</td>
                <td>09.30</td>
                <td>Cek luka operasi</td>
                <td><span class="badge badge-gray">Pengingat terjadwal</span></td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Daisy" data-pemilik="Pak Rudi" data-tanggal="Sabtu, 14 Nov 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Oscar</span>
                            <span class="pet-owner">Ibu Fitri</span>
                        </div>
                    </div>
                </td>
                <td>Senin, 16 Nov 2026</td>
                <td>13.00</td>
                <td>Cek hasil lab</td>
                <td><span class="badge badge-gray">Pengingat terjadwal</span></td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Oscar" data-pemilik="Ibu Fitri" data-tanggal="Senin, 16 Nov 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="pet-info">
                        <div class="pet-avatar"><i data-lucide="user"></i></div>
                        <div>
                            <span class="pet-name">Pepper</span>
                            <span class="pet-owner">Pak Hasan</span>
                        </div>
                    </div>
                </td>
                <td>Selasa, 17 Nov 2026</td>
                <td>11.00</td>
                <td>Cek hasil pengobatan</td>
                <td><span class="badge badge-gray">Pengingat terjadwal</span></td>
                <td style="text-align: right;">
                    <div class="aksi-group">
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Pepper" data-pemilik="Pak Hasan" data-tanggal="Selasa, 17 Nov 2026">
                            Ubah
                        </button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <p style="color: var(--text-muted); font-size: 13px; margin-top: 15px;">Menampilkan 5 dari 8 jadwal</p>
</div>

<!-- ==================== INCLUDE SEMUA MODAL ==================== -->
@include('kontrol-ulang.partials._modal-hubungi')
@include('kontrol-ulang.partials._modal-ubah')
@include('kontrol-ulang.partials._modal-sukses-ubah')
@include('kontrol-ulang.partials._modal-sukses')

<script>
    const descriptions = {
        'hari_ini': 'Pasien yang dijadwalkan kontrol hari ini, Rabu 11 November',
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
    function bukaModalHubungi(btn) {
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

        // Pesan otomatis menyesuaikan jenis tab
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
    }

    function tutupModalHubungi() {
        document.getElementById('modal-hubungi').style.display = 'none';
    }

    // =========================================
    // MODAL UBAH JADWAL
    // =========================================
    let dataUbahSementara = {};

    function bukaModalUbah(button) {
        const nama = button.getAttribute('data-nama');
        const pemilik = button.getAttribute('data-pemilik');
        const tanggal = button.getAttribute('data-tanggal');
        dataUbahSementara = { nama, pemilik, tanggalLama: tanggal };
        document.getElementById('modal-ubah-info').textContent =
            nama + ' · ' + pemilik + ' · jadwal lama ' + tanggal;
        document.getElementById('modal-ubah').style.display = 'flex';
        lucide.createIcons();
    }

    function tutupModalUbah() {
        document.getElementById('modal-ubah').style.display = 'none';
    }

    function simpanPerubahan() {
        const tanggalBaru = document.getElementById('modal-ubah-tanggal').value;
        const jamBaru = document.getElementById('modal-ubah-jam').value;
        const tanggalFormatted = tanggalBaru ? formatTanggal(tanggalBaru) : 'Kamis, 12 Nov 2026';
        document.getElementById('sukses-pasien').textContent = dataUbahSementara.nama + ' · ' + dataUbahSementara.pemilik;
        document.getElementById('sukses-lama').textContent = dataUbahSementara.tanggalLama;
        document.getElementById('sukses-baru').textContent = tanggalFormatted + ' · ' + jamBaru;
        tutupModalUbah();
        document.getElementById('modal-sukses-ubah').style.display = 'flex';
        lucide.createIcons();
    }

    function formatTanggal(tanggalStr) {
        const bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
        const hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const d = new Date(tanggalStr);
        return hari[d.getDay()] + ', ' + d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
    }

    // =========================================
    // MODAL SUKSES GENERIK (BARU)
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

    // Tutup modal saat klik di luar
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

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') tutupSemuaModal();
    });

    // Render ikon saat halaman pertama kali load
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
@endsection