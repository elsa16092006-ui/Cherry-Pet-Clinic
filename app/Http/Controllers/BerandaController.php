<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index()
    {
        $klinik = (object) [
            'tagline' => 'Klinik Hewan Karang Kobar · Buka setiap hari',
            'jam_operasional' => 'Senin – Minggu, 08.00 – 21.00 WIB',
            'jam_buka' => '08.00–21.00',
            'telepon' => '081234567891',
            'email' => 'cherrypetclinickarangkobar@gmail.com',
            'alamat' => 'Jl. Karang Kobar, Glempang, Bancarkembar, Kec. Purwokerto Utara, Kabupaten Banyumas, Jawa Tengah 53115',
            'whatsapp' => '6281234567891',
            'peta_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.4713356667903!2d109.23517167476184!3d-7.412971092597424!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e655f65c1676241%3A0x5f96ef00cf519d77!2sCherry%20Pet%20Clinic%20Karang%20Kobar!5e0!3m2!1sen!2sid!4v1797604406558!5m2!1sen!2sid',
        ];

        $layanan = $this->objek([
            ['nama' => 'Konsultasi & Pemeriksaan Rutin', 'deskripsi' => 'Cek kesehatan berkala dan konsultasi langsung dengan dokter hewan.', 'ikon' => 'stethoscope'],
            ['nama' => 'Rawat Inap & ICU', 'deskripsi' => 'Perawatan intensif dengan pemantauan hewan sepanjang hari.', 'ikon' => 'bed'],
            ['nama' => 'Vaksinasi & Sterilisasi', 'deskripsi' => 'Vaksin lengkap dan sterilisasi yang aman untuk kucing dan anjing.', 'ikon' => 'syringe'],
            ['nama' => 'Operasi Bedah & Emergency Care', 'deskripsi' => 'Penanganan bedah dan kondisi darurat oleh dokter hewan.', 'ikon' => 'cross'],
            ['nama' => 'X-Ray', 'deskripsi' => 'Rontgen untuk melihat kondisi tulang dan organ dalam.', 'ikon' => 'scan-line'],
            ['nama' => 'Dental Scaling', 'deskripsi' => 'Pembersihan karang gigi agar mulut hewan tetap sehat.', 'ikon' => 'sparkles'],
            ['nama' => 'Obat Lengkap', 'deskripsi' => 'Obat dan vitamin hewan tersedia langsung di klinik.', 'ikon' => 'pill'],
            ['nama' => 'Laboratorium & Diagnostik', 'deskripsi' => 'Tes darah dan pemeriksaan penunjang untuk diagnosis yang tepat.', 'ikon' => 'flask-conical'],
            ['nama' => 'USG', 'deskripsi' => 'Pemeriksaan USG untuk kehamilan dan organ dalam.', 'ikon' => 'audio-waveform'],
        ]);

        $dokter = $this->objek([
            ['nama' => 'Drh. Endah', 'hari' => 'Senin – Jumat', 'jam' => '08.00 – 15.00 WIB', 'foto' => 'images/dokter.jpg'],
            ['nama' => 'Drh. Yosephin', 'hari' => 'Senin – Jumat', 'jam' => '14.00 – 21.00 WIB', 'foto' => 'images/dokter.jpg'],
            ['nama' => 'Drh. Eka', 'hari' => 'Sabtu & Minggu', 'jam' => '08.00 – 15.00 WIB', 'foto' => 'images/dokter.jpg'],
            ['nama' => 'Drh. Lidiana', 'hari' => 'Sabtu & Minggu', 'jam' => '14.00 – 21.00 WIB', 'foto' => 'images/dokter.jpg'],
            ['nama' => 'Drh. Nia', 'hari' => 'Rabu, Jumat, Minggu', 'jam' => '12.00 – 18.00 WIB', 'foto' => 'images/dokter.jpg'],
        ]);

        $testimoni = $this->objek([
            ['nama' => 'Nama Pemilik', 'hewan' => 'Pemilik kucing', 'isi' => 'Dokternya sabar dan menjelaskan kondisi hewan saya dengan jelas, jadi saya tidak bingung.'],
            ['nama' => 'Nama Pemilik', 'hewan' => 'Pemilik anjing', 'isi' => 'Daftar online mudah, nomor antrean langsung muncul, jadi tidak perlu menunggu lama.'],
            ['nama' => 'Nama Pemilik', 'hewan' => 'Pemilik kucing', 'isi' => 'Pengingat jadwal kontrol lewat WhatsApp sangat membantu, saya jadi tidak lupa.'],
        ]);

        return view('beranda', compact('klinik', 'layanan', 'dokter', 'testimoni'));
    }

    private function objek(array $baris)
    {
        return collect($baris)->map(fn($b) => (object) $b);
    }
}