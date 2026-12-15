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

        $drEndah = Dokter::create(['nama_dokter' => 'Drh. Endah', 'spesialisasi' => 'Umum']);
        $drYosephin = Dokter::create(['nama_dokter' => 'Drh. Yosephin', 'spesialisasi' => 'Bedah']);

        $ibuRina = Pemilik::create(['nama_pemilik' => 'Ibu Rina', 'no_hp' => '081234567801']);
        $molly = Hewan::create(['nama' => 'Molly', 'id_pemilik' => $ibuRina->id_pemilik, 'jenis' => 'Kucing']);

        $pakDedi = Pemilik::create(['nama_pemilik' => 'Pak Dedi', 'no_hp' => '081234567802']);
        $choco = Hewan::create(['nama' => 'Choco', 'id_pemilik' => $pakDedi->id_pemilik, 'jenis' => 'Anjing']);

        $ibuLia = Pemilik::create(['nama_pemilik' => 'Ibu Lia', 'no_hp' => '081234567806']);
        $kopi = Hewan::create(['nama' => 'Kopi', 'id_pemilik' => $ibuLia->id_pemilik, 'jenis' => 'Kucing']);

        $pakAndi = Pemilik::create(['nama_pemilik' => 'Pak Andi', 'no_hp' => '081234567807']);
        $rio = Hewan::create(['nama' => 'Rio', 'id_pemilik' => $pakAndi->id_pemilik, 'jenis' => 'Kucing']);

        $ibuSari = Pemilik::create(['nama_pemilik' => 'Ibu Sari', 'no_hp' => '081234567811']);
        $mochi = Hewan::create(['nama' => 'Mochi', 'id_pemilik' => $ibuSari->id_pemilik, 'jenis' => 'Kucing', 'ras' => 'Persia']);

        KontrolUlang::create([
            'hewan_id' => $kopi->id_hewan,
            'pemilik_id' => $ibuLia->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today,
            'jam_kontrol' => '10:00',
            'alasan_kontrol' => 'Cek hasil pengobatan kutu',
            'status' => 'belum_datang',
            'no_hp_pemilik' => '081234567806',
        ]);

        $mollyJadwal = KontrolUlang::create([
            'hewan_id' => $molly->id_hewan,
            'pemilik_id' => $ibuRina->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->subDays(12),
            'jam_kontrol' => '09:00',
            'alasan_kontrol' => 'Cek hasil pengobatan',
            'status' => 'terlambat',
            'no_hp_pemilik' => '081234567801',
        ]);

        $chocoJadwal = KontrolUlang::create([
            'hewan_id' => $choco->id_hewan,
            'pemilik_id' => $pakDedi->id_pemilik,
            'dokter_id' => $drYosephin->id_dokter,
            'tanggal_kontrol' => $today->copy()->subDays(8),
            'jam_kontrol' => '10:30',
            'alasan_kontrol' => 'Suntik vaksin lanjutan',
            'status' => 'terlambat',
            'no_hp_pemilik' => '081234567802',
            'terakhir_dihubungi' => $today->copy()->subDay(),
        ]);

        LogTindakLanjut::create([
            'kontrol_ulang_id' => $chocoJadwal->id,
            'jenis_tindakan' => 'hubungi_whatsapp',
            'hasil_kontak' => 'tidak_diangkat',
            'catatan' => 'Halo Pak Dedi, Choco dijadwalkan kontrol...',
            'petugas' => 'Admin',
        ]);

        $rioJadwal = KontrolUlang::create([
            'hewan_id' => $rio->id_hewan,
            'pemilik_id' => $pakAndi->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->addDay(),
            'jam_kontrol' => '09:00',
            'alasan_kontrol' => 'Cek hasil pengobatan',
            'status' => 'terjadwal',
            'no_hp_pemilik' => '081234567807',
        ]);

        Pengingat::create([
            'kontrol_ulang_id' => $rioJadwal->id,
            'jenis' => 'h_minus_1',
            'status' => 'terkirim',
            'isi_pesan' => 'Halo Pak Andi, Rio dijadwalkan kontrol besok.',
        ]);

        KontrolUlang::create([
            'hewan_id' => $mochi->id_hewan,
            'pemilik_id' => $ibuSari->id_pemilik,
            'dokter_id' => $drEndah->id_dokter,
            'tanggal_kontrol' => $today->copy()->addDays(5),
            'jam_kontrol' => '10:30',
            'alasan_kontrol' => 'Evaluasi pascabedah dan lepas jahitan',
            'status' => 'terjadwal',
            'no_hp_pemilik' => '081234567811',
        ]);
    }
}