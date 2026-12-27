<?php

namespace Database\Seeders;

use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\Hewan;
use App\Models\KontrolUlang;
use App\Models\Layanan;
use App\Models\LogTindakLanjut;
use App\Models\Pendaftaran;
use App\Models\Pemilik;
use App\Models\Pemeriksaan;
use App\Models\Pengingat;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KontrolUlangSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        // ===== 1. MASTER DATA (FirstOrCreate - AMAN, TIDAK MENGHAPUS DATA TEMAN) =====
        $drEndah    = Dokter::firstOrCreate(['nama_dokter' => 'Drh. Endah'],    ['spesialisasi' => 'Dokter Hewan']);
        $drYosephin = Dokter::firstOrCreate(['nama_dokter' => 'Drh. Yosephin'], ['spesialisasi' => 'Dokter Hewan']);

        $admin = Staff::firstOrCreate(
            ['email' => 'admin@cherrypetclinic.com'],
            [
                'nama_staff' => 'Admin Klinik',
                'password_hash' => bcrypt('password123'),
                'role' => 'admin',
                'email_terverifikasi' => 1,
            ]
        );

        $layanan = Layanan::first() ?? Layanan::create([
            'nama_layanan' => 'Pemeriksaan Umum',
            'deskripsi' => 'Konsultasi kesehatan hewan',
            'harga' => 50000
        ]);

        // ===== 2. TRUNCATE HANYA TABEL MODUL KONTROL ULANG =====
        // ⚠️ JANGAN truncate Hewan/Pemilik/Dokter/Pendaftaran - itu punya teman!
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        LogTindakLanjut::truncate();
        Pengingat::truncate();
        KontrolUlang::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ===== 3. DATA HEWAN + PEMILIK + RANTAI PENDAFTARAN =====
        $dataHewan = [
            ['nama' => 'Kopi',  'pemilik' => 'Ibu Lia',   'jenis' => 'Kucing', 'ras' => 'Domestik'],
            ['nama' => 'Nino',  'pemilik' => 'Pak Eko',   'jenis' => 'Kucing', 'ras' => 'Domestik'],
            ['nama' => 'Tom',   'pemilik' => 'Ibu Yuni',  'jenis' => 'Kucing', 'ras' => 'Domestik'],
            ['nama' => 'Molly', 'pemilik' => 'Ibu Rina',  'jenis' => 'Kucing', 'ras' => 'Persia'],
            ['nama' => 'Choco', 'pemilik' => 'Pak Dedi',  'jenis' => 'Anjing', 'ras' => 'Domestik'],
            ['nama' => 'Simba', 'pemilik' => 'Ibu Wati',  'jenis' => 'Kucing', 'ras' => 'Domestik'],
            ['nama' => 'Luna',  'pemilik' => 'Pak Budi',  'jenis' => 'Kucing', 'ras' => 'Domestik'],
            ['nama' => 'Bruno', 'pemilik' => 'Ibu Ani',   'jenis' => 'Anjing', 'ras' => 'Domestik'],
            ['nama' => 'Rio',   'pemilik' => 'Pak Andi',  'jenis' => 'Kucing', 'ras' => 'Domestik'],
            ['nama' => 'Cleo',  'pemilik' => 'Ibu Ratna', 'jenis' => 'Kucing', 'ras' => 'Domestik'],
            ['nama' => 'Daisy', 'pemilik' => 'Pak Rudi',  'jenis' => 'Kucing', 'ras' => 'Domestik'],
            ['nama' => 'Oscar', 'pemilik' => 'Ibu Fitri', 'jenis' => 'Kucing', 'ras' => 'Domestik'],
            ['nama' => 'Mochi', 'pemilik' => 'Ibu Sari',  'jenis' => 'Kucing', 'ras' => 'Persia'],
        ];

        $pemeriksaanList = [];
        $hpPemilik = '6285722050591';

        foreach ($dataHewan as $i => $d) {
            // A. Pemilik & Hewan
            $pemilik = Pemilik::firstOrCreate(
                ['nama_pemilik' => $d['pemilik']],
                ['no_hp' => '085722050591']
            );
            
            $hewan = Hewan::firstOrCreate(
                ['nama_hewan' => $d['nama'], 'id_pemilik' => $pemilik->id_pemilik],
                [
                    'jenis' => $d['jenis'], 'ras' => $d['ras'],
                    'jenis_kelamin' => 'L', 'tgl_lahir' => '2024-01-01'
                ]
            );

            // B. Pendaftaran (Gunakan kode_reservasi sebagai kunci unik)
            $kodeDaftar = 'KU-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);
            $pendaftaran = Pendaftaran::firstOrCreate(
                ['kode_reservasi' => $kodeDaftar],
                [
                    'id_hewan' => $hewan->id_hewan,
                    'id_dokter' => $drEndah->id_dokter,
                    'id_layanan' => $layanan->id_layanan,
                    'id_staff' => $admin->id_staff,
                    'tgl_kunjungan' => $today->copy()->subDays(30)->format('Y-m-d'),
                    'jam_kunjungan' => '09:00:00',
                    'keluhan' => 'Kontrol rutin',
                    'sumber' => 'admin',
                    'status' => 'selesai',
                ]
            );

            // C. Antrian
            $antrean = Antrian::firstOrCreate(
                ['id_pendaftaran' => $pendaftaran->id_pendaftaran],
                [
                    'nomor_antrean' => 'A' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                    'status_antrean' => 'selesai'
                ]
            );

            // D. Pemeriksaan
            $pemeriksaan = Pemeriksaan::firstOrCreate(
                ['id_antrean' => $antrean->id_antrean],
                [
                    'nomor_rekam_medis' => 'RM-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                    'diagnosis' => 'Kondisi stabil',
                    'catatan' => 'Perlu kontrol ulang',
                    'waktu_selesai' => $today->copy()->subDays(30)->setTime(10, 0),
                    'perlu_kontrol' => true,
                    'interval_kontrol_hari' => 14,
                    'status' => 'selesai',
                ]
            );

            $pemeriksaanList[$d['nama']] = $pemeriksaan;
        }

        // ===== 4. KONTROL ULANG (13 Data) =====
        $jadwalKontrol = [
            // HARI INI
            ['nama' => 'Kopi',  'dokter' => $drEndah,    'tgl' => $today,                'jam' => '10:00:00', 'alasan' => 'Cek hasil pengobatan kutu',                 'status' => 'belum_datang', 'kode' => 'RES-20261111-001'],
            ['nama' => 'Nino',  'dokter' => $drEndah,    'tgl' => $today,                'jam' => '11:00:00', 'alasan' => 'Suntik vaksin lanjutan',                   'status' => 'belum_datang', 'kode' => 'RES-20261111-002'],
            ['nama' => 'Tom',   'dokter' => $drEndah,    'tgl' => $today,                'jam' => '13:00:00', 'alasan' => 'Cek luka operasi',                         'status' => 'belum_datang', 'kode' => 'RES-20261111-003'],
            // TERLAMBAT
            ['nama' => 'Molly', 'dokter' => $drEndah,    'tgl' => $today->copy()->subDays(12), 'jam' => '10:30:00', 'alasan' => 'Evaluasi pascabedah dan lepas jahitan', 'status' => 'terlambat',  'kode' => 'RES-20261030-004'],
            ['nama' => 'Choco', 'dokter' => $drYosephin, 'tgl' => $today->copy()->subDays(8),  'jam' => '10:30:00', 'alasan' => 'Suntik vaksin lanjutan',               'status' => 'terlambat',  'kode' => 'RES-20261103-005', 'hubungi' => $today->copy()->subDay()],
            ['nama' => 'Simba', 'dokter' => $drEndah,    'tgl' => $today->copy()->subDays(6),  'jam' => '14:00:00', 'alasan' => 'Kontrol rutin',                        'status' => 'terlambat',  'kode' => 'RES-20261105-006'],
            ['nama' => 'Luna',  'dokter' => $drEndah,    'tgl' => $today->copy()->subDays(5),  'jam' => '10:00:00', 'alasan' => 'Kontrol rutin',                        'status' => 'terlambat',  'kode' => 'RES-20261106-007'],
            ['nama' => 'Bruno', 'dokter' => $drEndah,    'tgl' => $today->copy()->subDays(3),  'jam' => '11:00:00', 'alasan' => 'Kontrol rutin',                        'status' => 'terlambat',  'kode' => 'RES-20261108-008'],
            // MENDATANG
            ['nama' => 'Rio',   'dokter' => $drEndah,    'tgl' => $today->copy()->addDay(),    'jam' => '09:00:00', 'alasan' => 'Cek hasil pengobatan',                 'status' => 'terjadwal',  'kode' => 'RES-20261112-009'],
            ['nama' => 'Cleo',  'dokter' => $drEndah,    'tgl' => $today->copy()->addDays(2),  'jam' => '10:30:00', 'alasan' => 'Suntik vaksin lanjutan',               'status' => 'terjadwal',  'kode' => 'RES-20261113-010'],
            ['nama' => 'Daisy', 'dokter' => $drEndah,    'tgl' => $today->copy()->addDays(3),  'jam' => '09:30:00', 'alasan' => 'Cek luka operasi',                     'status' => 'terjadwal',  'kode' => 'RES-20261114-011'],
            ['nama' => 'Oscar', 'dokter' => $drEndah,    'tgl' => $today->copy()->addDays(4),  'jam' => '13:00:00', 'alasan' => 'Cek hasil lab',                        'status' => 'terjadwal',  'kode' => 'RES-20261116-012'],
            ['nama' => 'Mochi', 'dokter' => $drEndah,    'tgl' => $today->copy()->addDays(5),  'jam' => '10:30:00', 'alasan' => 'Evaluasi pascabedah dan lepas jahitan', 'status' => 'terjadwal',  'kode' => 'RES-20261117-013'],
        ];

        $kontrolList = [];
        foreach ($jadwalKontrol as $j) {
            $kontrolList[$j['nama']] = KontrolUlang::create([
                'id_pemeriksaan'    => $pemeriksaanList[$j['nama']]->id_pemeriksaan,
                'id_dokter'         => $j['dokter']->id_dokter,
                'id_staff'          => $admin->id_staff,
                'tgl_kontrol'       => $j['tgl'],
                'jam_kontrol'       => $j['jam'],
                'alasan'            => $j['alasan'],
                'status_kontrol'    => $j['status'],
                'no_hp_pemilik'     => $hpPemilik,
                'kode_reservasi'    => $j['kode'],
                'sumber'            => 'admin',
                'terakhir_dihubungi'=> $j['hubungi'] ?? null,
            ]);
        }

        // ===== 5. PENGINGAT =====
        Pengingat::create([
            'id_kontrol' => $kontrolList['Rio']->id_kontrol,
            'saluran' => 'whatsapp',
            'jadwal_kirim' => $today->copy()->subDay()->setTime(9, 0),
            'status_kirim' => 'terkirim',
            'isi_pesan' => 'Halo Pak Andi, Rio dijadwalkan kontrol besok.',
            'waktu_terkirim' => $today->copy()->subDay()->setTime(9, 0),
            'jumlah_retry' => 0,
        ]);

        Pengingat::create([
            'id_kontrol' => $kontrolList['Cleo']->id_kontrol,
            'saluran' => 'whatsapp',
            'jadwal_kirim' => $today->copy()->addDay()->setTime(9, 0),
            'status_kirim' => 'terjadwal',
            'isi_pesan' => 'Halo Ibu Ratna, Cleo dijadwalkan kontrol besok.',
            'jumlah_retry' => 0,
        ]);

        Pengingat::create([
            'id_kontrol' => $kontrolList['Daisy']->id_kontrol,
            'saluran' => 'whatsapp',
            'jadwal_kirim' => $today->copy()->addDays(2)->setTime(9, 0),
            'status_kirim' => 'terjadwal',
            'isi_pesan' => 'Halo Pak Rudi, Daisy dijadwalkan kontrol besok.',
            'jumlah_retry' => 0,
        ]);

        // ===== 6. LOG TINDAK LANJUT =====
        LogTindakLanjut::create([
            'id_kontrol' => $kontrolList['Choco']->id_kontrol,
            'id_staff' => $admin->id_staff,
            'hasil' => 'tidak_diangkat',
            'catatan' => 'Halo Pak Dedi, Choco dijadwalkan kontrol...',
            'waktu' => $today->copy()->subDay(),
            'jenis_tindakan' => 'hubungi_whatsapp',
            'petugas' => 'Admin',
        ]);
    }
}