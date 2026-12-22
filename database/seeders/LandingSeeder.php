<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;
use App\Models\Dokter;
use App\Models\JadwalPraktik;

class LandingSeeder extends Seeder
{
    public function run()
    {
        // ===== Layanan (9) =====
        $layanan = [
            ['Konsultasi & Pemeriksaan Rutin', 'Cek kesehatan berkala dan konsultasi langsung dengan dokter hewan.', 50000],
            ['Rawat Inap & ICU', 'Perawatan intensif dengan pemantauan hewan sepanjang hari.', 150000],
            ['Vaksinasi & Sterilisasi', 'Vaksin lengkap dan sterilisasi yang aman untuk kucing dan anjing.', 100000],
            ['Operasi Bedah & Emergency Care', 'Penanganan bedah dan kondisi darurat oleh dokter hewan.', 500000],
            ['X-Ray', 'Rontgen untuk melihat kondisi tulang dan organ dalam.', 120000],
            ['Dental Scaling', 'Pembersihan karang gigi agar mulut hewan tetap sehat.', 80000],
            ['Obat Lengkap', 'Obat dan vitamin hewan tersedia langsung di klinik.', 50000],
            ['Laboratorium & Diagnostik', 'Tes darah dan pemeriksaan penunjang untuk diagnosis yang tepat.', 100000],
            ['USG', 'Pemeriksaan USG untuk kehamilan dan organ dalam.', 130000],
        ];
        foreach ($layanan as $l) {
            Layanan::create(['nama_layanan' => $l[0], 'deskripsi' => $l[1], 'harga' => $l[2]]);
        }

        // ===== Dokter (5) + jadwal atomic (17 baris) =====
        $dokter = [
            ['Drh. Endah',    'Dokter Hewan', 'images/dokter.jpg', ['Senin','Selasa','Rabu','Kamis','Jumat'], '08:00', '15:00'],
            ['Drh. Yosephin', 'Dokter Hewan', 'images/dokter.jpg', ['Senin','Selasa','Rabu','Kamis','Jumat'], '14:00', '21:00'],
            ['Drh. Eka',      'Dokter Hewan', 'images/dokter.jpg', ['Sabtu','Minggu'],                        '08:00', '15:00'],
            ['Drh. Lidiana',  'Dokter Hewan', 'images/dokter.jpg', ['Sabtu','Minggu'],                        '14:00', '21:00'],
            ['Drh. Nia',      'Dokter Hewan', 'images/dokter.jpg', ['Rabu','Jumat','Minggu'],                 '12:00', '18:00'],
        ];
        foreach ($dokter as $d) {
            $dok = Dokter::create([
                'nama_dokter'  => $d[0],
                'spesialisasi' => $d[1],
                'foto'         => $d[2],
            ]);
            foreach ($d[3] as $hari) {
                JadwalPraktik::create([
                    'id_dokter'    => $dok->id_dokter,
                    'hari'         => $hari,
                    'jam_mulai'    => $d[4],
                    'jam_selesai'  => $d[5],
                ]);
            }
        }
    }
}