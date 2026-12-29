<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\Hewan;
use App\Models\KontrolUlang;
use App\Models\Pemeriksaan;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KontrolUlangController extends Controller
{
    public function index()
    {
        $hariIni = KontrolUlang::hariIni()
            ->with(['pemeriksaan.antrean.pendaftaran.hewan.pemilik', 'dokter'])
            ->orderBy('jam_kontrol')
            ->get();

        $terlambat = KontrolUlang::terlambat()
            ->with(['pemeriksaan.antrean.pendaftaran.hewan.pemilik', 'dokter'])
            ->orderByDesc('tgl_kontrol')
            ->get();

        $mendatang = KontrolUlang::mendatang()
            ->with(['pemeriksaan.antrean.pendaftaran.hewan.pemilik', 'pengingats'])
            ->orderBy('tgl_kontrol')
            ->orderBy('jam_kontrol')
            ->get();

        return view('kontrol-ulang.index', compact('hariIni', 'terlambat', 'mendatang'));
    }

    public function create()
    {
        return $this->form(new KontrolUlang());
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['status_kontrol'] = 'terjadwal';

        DB::transaction(function () use ($data, $request) {
            $jadwal = KontrolUlang::create($data);
            $this->aturPengingat($jadwal, $request);
        });

        return redirect('/kontrol-ulang')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(KontrolUlang $kontrolUlang)
    {
        return $this->form($kontrolUlang);
    }

    public function update(Request $request, KontrolUlang $kontrolUlang)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data, $request, $kontrolUlang) {
            $kontrolUlang->update($data);
            $this->aturPengingat($kontrolUlang, $request);
        });

        return redirect('/kontrol-ulang')->with('success', 'Jadwal berhasil diubah.');
    }

    // Dipakai popup "Ubah Jadwal Kontrol" di tab Terlambat
    public function jadwalUlang(Request $request, KontrolUlang $kontrolUlang)
    {
        $data = $request->validate([
            'tgl_kontrol' => 'required|date|after:today',
            'jam_kontrol' => 'required|date_format:H:i',
        ]);

        $lama = $kontrolUlang->tgl_kontrol->locale('id')->isoFormat('D MMM YYYY');

        DB::transaction(function () use ($data, $kontrolUlang) {
            $kontrolUlang->update($data + ['status_kontrol' => 'terjadwal']);

            // Jadwal berubah, jadi pengingat perlu dikirim lagi
            $kontrolUlang->pengingats()
                ->where('status_kirim', 'terkirim')
                ->update(['status_kirim' => 'terjadwal', 'waktu_terkirim' => null]);

            // Geser waktu pengingat yang belum terkirim ke jadwal baru
            $waktuPengingat = [
                'h_minus_1' => $kontrolUlang->tgl_kontrol->copy()->subDay()->setTime(9, 0),
                'hari_h_pagi' => $kontrolUlang->tgl_kontrol->copy()->setTime(7, 0),
            ];

            foreach ($waktuPengingat as $saluran => $waktu) {
                $kontrolUlang->pengingats()
                    ->where('saluran', $saluran)
                    ->where('status_kirim', 'terjadwal')
                    ->update(['jadwal_kirim' => $waktu]);
            }
        });

        return redirect('/kontrol-ulang')->with('ubah', [
            'pasien' => $kontrolUlang->hewan->nama_hewan . ' · ' . $kontrolUlang->pemilik->nama_pemilik,
            'lama' => $lama,
            'baru' => $data['tgl_kontrol'],
            'jam' => $data['jam_kontrol'],
        ]);
    }

    // Dipanggil saat tombol WhatsApp di popup "Hubungi" diklik
    public function dihubungi(KontrolUlang $kontrolUlang)
    {
        DB::transaction(function () use ($kontrolUlang) {
            $kontrolUlang->update(['terakhir_dihubungi' => now()]);

            // Tandai pengingat yang masih terjadwal sebagai terkirim
            $jumlah = $kontrolUlang->pengingats()
                ->where('status_kirim', 'terjadwal')
                ->update(['status_kirim' => 'terkirim', 'waktu_terkirim' => now()]);

            // Kalau belum punya pengingat sama sekali, buat catatannya
            if ($jumlah === 0 && !$kontrolUlang->pengingats()->where('status_kirim', 'terkirim')->exists()) {
                $kontrolUlang->pengingats()->create([
                    'saluran' => 'whatsapp',
                    'jadwal_kirim' => now(),
                    'status_kirim' => 'terkirim',
                    'waktu_terkirim' => now(),
                ]);
            }
        });

        return response()->json(['ok' => true]);
    }

    public function destroy(KontrolUlang $kontrolUlang)
    {
        DB::transaction(function () use ($kontrolUlang) {
            $kontrolUlang->pengingats()
                ->where('status_kirim', 'terjadwal')
                ->update(['status_kirim' => 'dibatalkan']);
            $kontrolUlang->delete();
        });

        return redirect('/kontrol-ulang')->with('success', 'Jadwal berhasil dihapus.');
    }

    private function form(KontrolUlang $jadwal)
    {
        return view('kontrol-ulang.form', [
            'jadwal' => $jadwal,
            'daftarHewan' => Hewan::with('pemilik')->orderBy('nama_hewan')->get(),
            'daftarDokter' => Dokter::orderBy('nama_dokter')->get(),
        ]);
    }

    private function validasi(Request $request): array
    {
        $validated = $request->validate([
            'hewan_id' => 'required|exists:hewan,id_hewan',
            'dokter_id' => 'required|exists:dokter,id_dokter',
            'tgl_kontrol' => 'required|date|after:today',
            'jam_kontrol' => 'required|date_format:H:i',
            'alasan' => 'required|string|max:500',
        ]);

        // Cari pemeriksaan terakhir dari hewan ini
        $pemeriksaan = Pemeriksaan::whereHas('antrean.pendaftaran', function ($q) use ($validated) {
            $q->where('id_hewan', $validated['hewan_id']);
        })->latest('id_pemeriksaan')->first();

        // Kalau belum pernah ada, buatkan otomatis dari antrean terakhir hewan tsb
        if (!$pemeriksaan) {
            $antrean = Antrian::whereHas('pendaftaran', function ($q) use ($validated) {
                $q->where('id_hewan', $validated['hewan_id']);
            })->latest('id_antrean')->first()
                ?? Antrian::latest('id_antrean')->first();

            if (!$antrean) {
                throw ValidationException::withMessages([
                    'hewan_id' => 'Belum ada data antrean. Silakan daftarkan hewan di menu Pendaftaran terlebih dahulu.',
                ]);
            }

            $pemeriksaan = Pemeriksaan::create([
                'id_antrean'        => $antrean->id_antrean,
                'nomor_rekam_medis' => 'RM-' . now()->format('Ymd') . '-' . $antrean->id_antrean,
                'diagnosis'         => '-',
                'catatan'           => 'Otomatis dibuat saat tambah jadwal kontrol ulang',
            ]);
        }

        // Ambil no_hp pemilik dari hewan
        $hewan = Hewan::with('pemilik')->findOrFail($validated['hewan_id']);
        $noHp = preg_replace('/^0/', '62', preg_replace('/\D/', '', $hewan->pemilik->no_hp));

        // Ambil staff admin pertama sebagai default
        $staff = Staff::first();

        return [
            'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan,
            'id_dokter' => $validated['dokter_id'],
            'id_staff' => $staff?->id_staff ?? 1,
            'tgl_kontrol' => $validated['tgl_kontrol'],
            'jam_kontrol' => $validated['jam_kontrol'],
            'alasan' => $validated['alasan'],
            'no_hp_pemilik' => $noHp,
            'sumber' => 'admin',
        ];
    }

    private function aturPengingat(KontrolUlang $jadwal, Request $request): void
    {
        $pilihan = [
            'h_minus_1' => [
                $request->boolean('ingat_h1'),
                $jadwal->tgl_kontrol->copy()->subDay()->setTime(9, 0),
            ],
            'hari_h_pagi' => [
                $request->boolean('ingat_hari_h'),
                $jadwal->tgl_kontrol->copy()->setTime(7, 0),
            ],
        ];

        foreach ($pilihan as $saluran => [$aktif, $waktu]) {
            if (!$aktif) {
                $jadwal->pengingats()
                    ->where('saluran', $saluran)
                    ->where('status_kirim', 'terjadwal')
                    ->update(['status_kirim' => 'dibatalkan']);
                continue;
            }

            $terkirim = $jadwal->pengingats()
                ->where('saluran', $saluran)
                ->where('status_kirim', 'terkirim')
                ->exists();

            if ($terkirim && !$jadwal->wasChanged('tgl_kontrol')) {
                continue;
            }

            $pengingat = $jadwal->pengingats()
                ->where('saluran', $saluran)
                ->where('status_kirim', '!=', 'terkirim')
                ->first()
                ?? $jadwal->pengingats()->make(['saluran' => $saluran]);

            $pengingat->fill([
                'status_kirim' => 'terjadwal',
                'jadwal_kirim' => $waktu,
            ])->save();
        }
    }
}