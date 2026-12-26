<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Pemilik;
use App\Models\Hewan;
use App\Models\KontrolUlang;
use App\Models\Pengingat;
use App\Models\LogTindakLanjut;
use App\Models\PermintaanJadwalUlang;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class KontrolUlangSeeder extends Seeder
{
    public function run()
    {
        LogTindakLanjut::truncate();
        PermintaanJadwalUlang::truncate();
        Pengingat::truncate();
        KontrolUlang::truncate();
        Hewan::truncate();
        Pemilik::truncate();
        Dokter::truncate();

        $today = Carbon::today();

        // ===== DOKTER =====
        $drEndah = Dokter::create(['nama_dokter' => 'Drh. Endah', 'spesialisasi' => 'Umum']);
        $drYosephin = Dokter::create(['nama_dokter' => 'Drh. Yosephin', 'spesialisasi' => 'Bedah']);

        // ========================================
        // TAB HARI INI (3 data) - 001, 002, 003
        // ========================================

        // 1. Kopi - Ibu Lia
        $ibuLia = Pemilik::create(['nama_pemilik' => 'Ibu Lia', 'no_hp' => '085722050591']);
        $kopi = Hewan::create(['nama' => 'Kopi', 'id_pemilik' => $ibuLia->id_pemilik, 'jenis' => 'Kucing']);
        
        KontrolUlang::create([
            'hewan_id' => $kopi->id_hewan,
            'pemilik_id' => $ibuLia->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today,
            'jam_kontrol' => '10:00',
            'alasan_kontrol' => 'Cek hasil pengobatan kutu',
            'status' => 'belum_datang',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261111-001',
        ]);

        // 2. Nino - Pak Eko
        $pakEko = Pemilik::create(['nama_pemilik' => 'Pak Eko', 'no_hp' => '085722050591']);
        $nino = Hewan::create(['nama' => 'Nino', 'id_pemilik' => $pakEko->id_pemilik, 'jenis' => 'Kucing']);
        
        KontrolUlang::create([
            'hewan_id' => $nino->id_hewan,
            'pemilik_id' => $pakEko->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today,
            'jam_kontrol' => '11:00',
            'alasan_kontrol' => 'Suntik vaksin lanjutan',
            'status' => 'belum_datang',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261111-002',
        ]);

        // 3. Tom - Ibu Yuni
        $ibuYuni = Pemilik::create(['nama_pemilik' => 'Ibu Yuni', 'no_hp' => '085722050591']);
        $tom = Hewan::create(['nama' => 'Tom', 'id_pemilik' => $ibuYuni->id_pemilik, 'jenis' => 'Kucing']);
        
        KontrolUlang::create([
            'hewan_id' => $tom->id_hewan,
            'pemilik_id' => $ibuYuni->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today,
            'jam_kontrol' => '13:00',
            'alasan_kontrol' => 'Cek luka operasi',
            'status' => 'belum_datang',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261111-003',
        ]);

        // ========================================
        // TAB TERLAMBAT (5 data) - 004, 005, 006, 007, 008
        // ========================================

        // 4. Molly - Ibu Rina (12 hari terlambat)
        $ibuRina = Pemilik::create(['nama_pemilik' => 'Ibu Rina', 'no_hp' => '085722050591']);
        $molly = Hewan::create(['nama' => 'Molly', 'id_pemilik' => $ibuRina->id_pemilik, 'jenis' => 'Kucing', 'ras' => 'Persia']);
        
        $mollyJadwal = KontrolUlang::create([
            'hewan_id' => $molly->id_hewan,
            'pemilik_id' => $ibuRina->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->subDays(12),
            'jam_kontrol' => '10:30',
            'alasan_kontrol' => 'Evaluasi pascabedah dan lepas jahitan',
            'status' => 'terlambat',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261030-004',
        ]);

        // 5. Choco - Pak Dedi (8 hari terlambat)
        $pakDedi = Pemilik::create(['nama_pemilik' => 'Pak Dedi', 'no_hp' => '085722050591']);
        $choco = Hewan::create(['nama' => 'Choco', 'id_pemilik' => $pakDedi->id_pemilik, 'jenis' => 'Anjing']);
        
        $chocoJadwal = KontrolUlang::create([
            'hewan_id' => $choco->id_hewan,
            'pemilik_id' => $pakDedi->id_pemilik,
            'dokter_id' => $drYosephin->id_dokter,
            'tanggal_kontrol' => $today->copy()->subDays(8),
            'jam_kontrol' => '10:30',
            'alasan_kontrol' => 'Suntik vaksin lanjutan',
            'status' => 'terlambat',
            'no_hp_pemilik' => '085722050591',
            'terakhir_dihubungi' => $today->copy()->subDay(),
            'kode_reservasi' => 'RES-20261103-005',
        ]);

        LogTindakLanjut::create([
            'kontrol_ulang_id' => $chocoJadwal->id,
            'jenis_tindakan' => 'hubungi_whatsapp',
            'hasil_kontak' => 'tidak_diangkat',
            'catatan' => 'Halo Pak Dedi, Choco dijadwalkan kontrol...',
            'petugas' => 'Admin',
        ]);

        // 6. Simba - Ibu Wati (6 hari terlambat)
        $ibuWati = Pemilik::create(['nama_pemilik' => 'Ibu Wati', 'no_hp' => '085722050591']);
        $simba = Hewan::create(['nama' => 'Simba', 'id_pemilik' => $ibuWati->id_pemilik, 'jenis' => 'Kucing']);
        
        KontrolUlang::create([
            'hewan_id' => $simba->id_hewan,
            'pemilik_id' => $ibuWati->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->subDays(6),
            'jam_kontrol' => '14:00',
            'alasan_kontrol' => 'Kontrol rutin',
            'status' => 'terlambat',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261105-006',
        ]);

        // 7. Luna - Pak Budi (5 hari terlambat)
        $pakBudi = Pemilik::create(['nama_pemilik' => 'Pak Budi', 'no_hp' => '085722050591']);
        $luna = Hewan::create(['nama' => 'Luna', 'id_pemilik' => $pakBudi->id_pemilik, 'jenis' => 'Kucing']);
        
        KontrolUlang::create([
            'hewan_id' => $luna->id_hewan,
            'pemilik_id' => $pakBudi->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->subDays(5),
            'jam_kontrol' => '10:00',
            'alasan_kontrol' => 'Kontrol rutin',
            'status' => 'terlambat',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261106-007',
        ]);

        // 8. Bruno - Ibu Ani (3 hari terlambat)
        $ibuAni = Pemilik::create(['nama_pemilik' => 'Ibu Ani', 'no_hp' => '085722050591']);
        $bruno = Hewan::create(['nama' => 'Bruno', 'id_pemilik' => $ibuAni->id_pemilik, 'jenis' => 'Anjing']);
        
        KontrolUlang::create([
            'hewan_id' => $bruno->id_hewan,
            'pemilik_id' => $ibuAni->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->subDays(3),
            'jam_kontrol' => '11:00',
            'alasan_kontrol' => 'Kontrol rutin',
            'status' => 'terlambat',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261108-008',
        ]);

        // ========================================
        // TAB MENDATANG (5 data) - 009, 010, 011, 012, 013
        // ========================================

        // 9. Rio - Pak Andi (1 hari lagi)
        $pakAndi = Pemilik::create(['nama_pemilik' => 'Pak Andi', 'no_hp' => '085722050591']);
        $rio = Hewan::create(['nama' => 'Rio', 'id_pemilik' => $pakAndi->id_pemilik, 'jenis' => 'Kucing']);
        
        $rioJadwal = KontrolUlang::create([
            'hewan_id' => $rio->id_hewan,
            'pemilik_id' => $pakAndi->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->addDay(),
            'jam_kontrol' => '09:00',
            'alasan_kontrol' => 'Cek hasil pengobatan',
            'status' => 'terjadwal',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261112-009',
        ]);

        Pengingat::create([
            'kontrol_ulang_id' => $rioJadwal->id,
            'jenis' => 'h_minus_1',
            'status' => 'terkirim',
            'isi_pesan' => 'Halo Pak Andi, Rio dijadwalkan kontrol besok.',
        ]);

        // 10. Cleo - Ibu Ratna (2 hari lagi)
        $ibuRatna = Pemilik::create(['nama_pemilik' => 'Ibu Ratna', 'no_hp' => '085722050591']);
        $cleo = Hewan::create(['nama' => 'Cleo', 'id_pemilik' => $ibuRatna->id_pemilik, 'jenis' => 'Kucing']);
        
        KontrolUlang::create([
            'hewan_id' => $cleo->id_hewan,
            'pemilik_id' => $ibuRatna->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->addDays(2),
            'jam_kontrol' => '10:30',
            'alasan_kontrol' => 'Suntik vaksin lanjutan',
            'status' => 'terjadwal',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261113-010',
        ]);

        // 11. Daisy - Pak Rudi (3 hari lagi)
        $pakRudi = Pemilik::create(['nama_pemilik' => 'Pak Rudi', 'no_hp' => '085722050591']);
        $daisy = Hewan::create(['nama' => 'Daisy', 'id_pemilik' => $pakRudi->id_pemilik, 'jenis' => 'Kucing']);
        
        KontrolUlang::create([
            'hewan_id' => $daisy->id_hewan,
            'pemilik_id' => $pakRudi->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->addDays(3),
            'jam_kontrol' => '09:30',
            'alasan_kontrol' => 'Cek luka operasi',
            'status' => 'terjadwal',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261114-011',
        ]);

        // 12. Oscar - Ibu Fitri (4 hari lagi)
        $ibuFitri = Pemilik::create(['nama_pemilik' => 'Ibu Fitri', 'no_hp' => '085722050591']);
        $oscar = Hewan::create(['nama' => 'Oscar', 'id_pemilik' => $ibuFitri->id_pemilik, 'jenis' => 'Kucing']);
        
        KontrolUlang::create([
            'hewan_id' => $oscar->id_hewan,
            'pemilik_id' => $ibuFitri->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->addDays(4),
            'jam_kontrol' => '13:00',
            'alasan_kontrol' => 'Cek hasil lab',
            'status' => 'terjadwal',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261116-012',
        ]);

        // 13. Mochi - Ibu Sari (5 hari lagi)
        $ibuSari = Pemilik::create(['nama_pemilik' => 'Ibu Sari', 'no_hp' => '085722050591']);
        $mochi = Hewan::create(['nama' => 'Mochi', 'id_pemilik' => $ibuSari->id_pemilik, 'jenis' => 'Kucing', 'ras' => 'Persia']);
        
        KontrolUlang::create([
            'hewan_id' => $mochi->id_hewan,
            'pemilik_id' => $ibuSari->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->addDays(5),
            'jam_kontrol' => '10:30',
            'alasan_kontrol' => 'Evaluasi pascabedah dan lepas jahitan',
            'status' => 'terjadwal',
            'no_hp_pemilik' => '085722050591',
            'kode_reservasi' => 'RES-20261117-013',
        ]);
    }
}