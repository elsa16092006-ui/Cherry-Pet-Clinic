@extends('layouts.admin')

@section('title', 'Kontrol Ulang')

@section('content')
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
                        <button class="btn-hubungi" onclick="bukaModalHubungi()"><i data-lucide="phone"></i> Hubungi</button>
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
                        <button class="btn-hubungi" onclick="bukaModalHubungi()"><i data-lucide="phone"></i> Hubungi</button>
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
                        <button class="btn-hubungi" onclick="bukaModalHubungi()"><i data-lucide="phone"></i> Hubungi</button>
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
                        <button class="btn-hubungi" onclick="bukaModalHubungi()"><i data-lucide="phone"></i> Hubungi</button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Molly"
                            data-pemilik="Ibu Rina"
                            data-tanggal="30 Okt 2026">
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
                        <button class="btn-hubungi" onclick="bukaModalHubungi()"><i data-lucide="phone"></i> Hubungi</button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Choco"
                            data-pemilik="Pak Dedi"
                            data-tanggal="3 Nov 2026">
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
                        <button class="btn-hubungi" onclick="bukaModalHubungi()"><i data-lucide="phone"></i> Hubungi</button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Simba"
                            data-pemilik="Ibu Wati"
                            data-tanggal="5 Nov 2026">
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
                        <button class="btn-hubungi" onclick="bukaModalHubungi()"><i data-lucide="phone"></i> Hubungi</button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Luna"
                            data-pemilik="Pak Budi"
                            data-tanggal="6 Nov 2026">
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
                        <button class="btn-hubungi" onclick="bukaModalHubungi()"><i data-lucide="phone"></i> Hubungi</button>
                        <button class="btn-ubah" onclick="bukaModalUbah(this)"
                            data-nama="Bruno"
                            data-pemilik="Ibu Ani"
                            data-tanggal="8 Nov 2026">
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
                            data-nama="Rio"
                            data-pemilik="Pak Andi"
                            data-tanggal="Kamis, 12 Nov 2026">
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
                            data-nama="Cleo"
                            data-pemilik="Ibu Ratna"
                            data-tanggal="Jumat, 13 Nov 2026">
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
                            data-nama="Daisy"
                            data-pemilik="Pak Rudi"
                            data-tanggal="Sabtu, 14 Nov 2026">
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
                            data-nama="Oscar"
                            data-pemilik="Ibu Fitri"
                            data-tanggal="Senin, 16 Nov 2026">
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
                            data-nama="Pepper"
                            data-pemilik="Pak Hasan"
                            data-tanggal="Selasa, 17 Nov 2026">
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

<script>
    // =========================================
    // DESKRIPSI DINAMIS PER TAB
    // =========================================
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
    // MODAL HUBUNGI
    // =========================================
    function bukaModalHubungi() {
        document.getElementById('modal-hubungi').style.display = 'flex';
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

        dataUbahSementara = {
            nama: nama,
            pemilik: pemilik,
            tanggalLama: tanggal
        };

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

        const tanggalFormatted = tanggalBaru
            ? formatTanggal(tanggalBaru)
            : 'Kamis, 12 Nov 2026';

        document.getElementById('sukses-pasien').textContent =
            dataUbahSementara.nama + ' · ' + dataUbahSementara.pemilik;
        document.getElementById('sukses-lama').textContent =
            dataUbahSementara.tanggalLama;
        document.getElementById('sukses-baru').textContent =
            tanggalFormatted + ' · ' + jamBaru;

        tutupModalUbah();
        document.getElementById('modal-sukses-ubah').style.display = 'flex';
        lucide.createIcons();
    }

    function formatTanggal(tanggalStr) {
        const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                       'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
        const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu',
                      'Kamis', 'Jumat', 'Sabtu'];
        const d = new Date(tanggalStr);
        return hari[d.getDay()] + ', ' + d.getDate() + ' ' +
               bulan[d.getMonth()] + ' ' + d.getFullYear();
    }

    // =========================================
    // MODAL SUKSES & NAVIGASI
    // =========================================
    function tutupSemuaModal() {
        document.getElementById('modal-ubah').style.display = 'none';
        document.getElementById('modal-sukses-ubah').style.display = 'none';
        document.getElementById('modal-hubungi').style.display = 'none';
    }

    function lihatMendatang() {
        tutupSemuaModal();
        const tabMendatang = document.querySelector('.tab-btn[onclick*="mendatang"]');
        if (tabMendatang) {
            switchTab('mendatang', tabMendatang);
        }
    }
</script>
@endsection