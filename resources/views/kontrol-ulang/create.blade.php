{{-- MOCKUP: tidak dipakai. Controller render form.blade.php untuk create/edit. --}}
@extends('layouts.admin')

@section('judul', 'Atur Jadwal Kontrol')

@section('isi')
<div class="page-header">
    <div>
        <a href="/kontrol-ulang" class="back-link">
            <i data-lucide="arrow-left"></i> Kembali ke daftar
        </a>
        <h2>Atur Jadwal Kontrol</h2>
        <p>Pemilik akan diingatkan otomatis lewat WhatsApp</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
    
    <!-- ==================== FORM KIRI ==================== -->
    <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid var(--border-color);">
        
        <!-- Pasien -->
        <div style="margin-bottom: 24px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                Pasien <span style="color: var(--danger-text);">*</span>
            </label>
            <select class="form-input" id="select-pasien" onchange="updatePreview()">
                <option value="Molly|Ibu Rina">Molly · Ibu Rina</option>
                <option value="Choco|Pak Dedi">Choco · Pak Dedi</option>
                <option value="Simba|Ibu Wati">Simba · Ibu Wati</option>
                <option value="Luna|Pak Budi">Luna · Pak Budi</option>
                <option value="Bruno|Ibu Ani">Bruno · Ibu Ani</option>
                <option value="Rio|Pak Andi">Rio · Pak Andi</option>
                <option value="Cleo|Ibu Ratna">Cleo · Ibu Ratna</option>
                <option value="Daisy|Pak Rudi">Daisy · Pak Rudi</option>
                <option value="Oscar|Ibu Fitri">Oscar · Ibu Fitri</option>
                <option value="Pepper|Pak Hasan">Pepper · Pak Hasan</option>
            </select>
        </div>

        <!-- Tanggal & Jam -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Tanggal kontrol <span style="color: var(--danger-text);">*</span>
                </label>
                <input type="date" class="form-input" id="input-tanggal" onchange="updatePreview()">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Jam <span style="color: var(--danger-text);">*</span>
                </label>
                <input type="time" class="form-input" id="input-jam" onchange="updatePreview()">
            </div>
        </div>

        <!-- Alasan kontrol -->
        <div style="margin-bottom: 28px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                Alasan kontrol <span style="color: var(--danger-text);">*</span>
            </label>
            <input type="text" class="form-input" id="input-alasan" placeholder="Cek hasil pengobatan kutu" oninput="updatePreview()">
        </div>

        <!-- Pengingat otomatis -->
        <h3 style="color: var(--primary); margin-bottom: 15px; font-size: 16px;">Pengingat otomatis</h3>

        <div class="pengingat-item">
            <span>Kirim 1 hari sebelum jadwal</span>
            <label class="toggle-switch">
                <input type="checkbox" checked>
                <span class="toggle-slider"></span>
            </label>
        </div>

        <div class="pengingat-item">
            <span>Kirim di hari kontrol, pagi hari</span>
            <label class="toggle-switch">
                <input type="checkbox" checked>
                <span class="toggle-slider"></span>
            </label>
        </div>

    </div>

    <!-- ==================== PREVIEW KANAN ==================== -->
    <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid var(--border-color); height: fit-content;">
        <h3 style="margin-top: 0; font-size: 16px; font-weight: 600;">Pesan pengingat</h3>

        <div style="background: var(--success-bg); padding: 20px; border-radius: 8px; color: var(--success-text); line-height: 1.6; font-size: 14px; margin-bottom: 20px;" id="preview-pesan">
            Halo Ibu Rina,<br><br>
            Molly dijadwalkan kontrol di Cherry Pet Clinic pada Kamis, 12 Nov 2026 pukul 09.00.<br><br>
            Sampai jumpa!
        </div>

        <button class="btn-primary" style="width: 100%; justify-content: center; margin-bottom: 12px;" onclick="simpanJadwal()">
            Simpan Jadwal
        </button>

        <button class="btn-outline" style="width: 100%; justify-content: center; text-align: center;" onclick="batalJadwal()">
            Batal
        </button>
    </div>

</div>

<!-- ==================== INCLUDE MODAL SUKSES ==================== -->
@include('kontrol-ulang.partials._modal-sukses')

<script>
    // =========================================
    // UPDATE PREVIEW PESAN SECARA DINAMIS
    // =========================================
    function updatePreview() {
        const selectPasien = document.getElementById('select-pasien').value;
        const [namaHewan, namaPemilik] = selectPasien.split('|');
        const tanggal = document.getElementById('input-tanggal').value;
        const jam = document.getElementById('input-jam').value;
        const alasan = document.getElementById('input-alasan').value || 'kontrol rutin';

        let tanggalFormatted = 'Kamis, 12 Nov 2026';
        if (tanggal) {
            const d = new Date(tanggal);
            const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
            tanggalFormatted = hari[d.getDay()] + ', ' + d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
        }

        let jamFormatted = '09.00';
        if (jam) {
            jamFormatted = jam.replace(':', '.');
        }

        const previewEl = document.getElementById('preview-pesan');
        previewEl.innerHTML = `Halo ${namaPemilik},<br><br>${namaHewan} dijadwalkan kontrol di Cherry Pet Clinic pada ${tanggalFormatted} pukul ${jamFormatted} untuk ${alasan}.<br><br>Sampai jumpa!`;
    }

    // =========================================
    // SIMPAN JADWAL (TAMPILKAN MODAL SUKSES)
    // =========================================
    function simpanJadwal() {
        const selectPasien = document.getElementById('select-pasien').value;
        const [namaHewan, namaPemilik] = selectPasien.split('|');
        const tanggal = document.getElementById('input-tanggal').value;
        const jam = document.getElementById('input-jam').value;
        const alasan = document.getElementById('input-alasan').value;

        // Validasi sederhana
        if (!tanggal || !jam || !alasan) {
            alert('Mohon lengkapi semua field yang wajib diisi (Tanggal, Jam, Alasan).');
            return;
        }

        // Update konten modal sukses
        document.getElementById('modal-sukses-title').textContent = 'Jadwal Berhasil Ditambahkan!';
        document.getElementById('modal-sukses-message').innerHTML = 
            `<strong>${namaHewan}</strong> (${namaPemilik}) telah dijadwalkan kontrol.<br>` +
            `Pengingat akan dikirim otomatis via WhatsApp.`;

        // Tampilkan modal
        document.getElementById('modal-sukses').style.display = 'flex';
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    // =========================================
    // BATAL - KEMBALI KE DAFTAR
    // =========================================
    function batalJadwal() {
        if (confirm('Yakin ingin membatalkan? Data yang sudah diisi akan hilang.')) {
            window.location.href = '/kontrol-ulang';
        }
    }

    // =========================================
    // TUTUP MODAL SUKSES
    // =========================================
    function tutupModalSukses() {
        document.getElementById('modal-sukses').style.display = 'none';
        // Redirect ke halaman index setelah tutup modal
        window.location.href = '/kontrol-ulang';
    }

    // Tutup modal saat klik di luar
    document.addEventListener('click', function(e) {
        const modalSukses = document.getElementById('modal-sukses');
        if (e.target === modalSukses) tutupModalSukses();
    });

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modalSukses = document.getElementById('modal-sukses');
            if (modalSukses.style.display === 'flex') tutupModalSukses();
        }
    });

    // Render ikon saat halaman pertama kali load
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
@endsection