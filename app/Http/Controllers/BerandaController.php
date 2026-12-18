<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;
use App\Models\Dokter;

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

        $testimoni = collect([
            ['nama'=>'Nama Pemilik','hewan'=>'Pemilik kucing','isi'=>'Dokternya sabar dan menjelaskan kondisi hewan saya dengan jelas, jadi saya tidak bingung.'],
            ['nama'=>'Nama Pemilik','hewan'=>'Pemilik anjing','isi'=>'Daftar online mudah, nomor antrean langsung muncul, jadi tidak perlu menunggu lama.'],
            ['nama'=>'Nama Pemilik','hewan'=>'Pemilik kucing','isi'=>'Pengingat jadwal kontrol lewat WhatsApp sangat membantu, saya jadi tidak lupa.'],
        ])->map(fn($t) => (object) $t);

        $layanan = Layanan::all()->map(fn($l) => (object) [
            'nama'      => $l->nama_layanan,
            'deskripsi' => $l->deskripsi,
            'ikon'      => $this->ikonLayanan($l->nama_layanan),
        ]);

        $dokter = Dokter::with('jadwal')->get()->map(function ($d) {
            $jadwal = $d->jadwal;
            $jamMulai = $jadwal->first()?->jam_mulai;
            $jamSelesai = $jadwal->first()?->jam_selesai;
            return (object) [
                'nama'         => $d->nama_dokter,
                'foto'         => $d->foto,
                'spesialisasi' => $d->spesialisasi,
                'hari'         => $this->formatHari($jadwal->pluck('hari')->all()),
                'jam'          => $jamMulai
                    ? $this->formatJam($jamMulai) . ' – ' . $this->formatJam($jamSelesai) . ' WIB'
                    : '-',
            ];
        });

        return view('beranda', compact('klinik', 'layanan', 'dokter', 'testimoni'));
    }

    private function ikonLayanan(string $nama): string
    {
        $map = [
            'Konsultasi & Pemeriksaan Rutin' => 'stethoscope',
            'Rawat Inap & ICU'               => 'bed',
            'Vaksinasi & Sterilisasi'        => 'syringe',
            'Operasi Bedah & Emergency Care' => 'cross',
            'X-Ray'                          => 'scan',
            'Dental Scaling'                 => 'sparkles',
            'Obat Lengkap'                   => 'pill',
            'Laboratorium & Diagnostik'      => 'flask-conical',
            'USG'                            => 'audio-waveform',
        ];
        return $map[$nama] ?? 'circle';
    }

    private function formatJam(string $time): string
    {
        return str_replace(':', '.', substr($time, 0, 5));
    }

    private function formatHari(array $hari): string
    {
        $urutan = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
        $idx = collect($hari)->map(fn($h) => array_search($h, $urutan))->sort()->values();
        $kontinu = $idx->every(fn($v, $i) => $i === 0 || $v === $idx[$i - 1] + 1);
        return $kontinu
            ? $urutan[$idx->first()] . ' – ' . $urutan[$idx->last()]
            : $idx->map(fn($i) => $urutan[$i])->implode(', ');
    }
}