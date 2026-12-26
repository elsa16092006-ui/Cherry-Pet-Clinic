<?php

namespace App\Http\Controllers;

use App\Models\KontrolUlang;
use App\Models\Dokter;
use App\Models\Hewan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KontrolUlangController extends Controller
{
    public function index()
    {
        $hariIni = KontrolUlang::hariIni()->with(['hewan', 'pemilik', 'dokter'])->orderBy('jam_kontrol')->get();
        $terlambat = KontrolUlang::terlambat()->with(['hewan', 'pemilik', 'dokter'])->orderByDesc('tanggal_kontrol')->get();
        $mendatang = KontrolUlang::mendatang()->with(['hewan', 'pemilik', 'pengingats'])
            ->orderBy('tanggal_kontrol')->orderBy('jam_kontrol')->get();

        return view('kontrol-ulang.index', compact('hariIni', 'terlambat', 'mendatang'));
    }
    
    public function create()
    {
        return $this->form(new KontrolUlang());
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data, $request) {
            $jadwal = KontrolUlang::create($data + ['status' => 'terjadwal']);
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

        public function destroy(KontrolUlang $kontrolUlang)
    {
        DB::transaction(function () use ($kontrolUlang) {
            $kontrolUlang->pengingats()->where('status', 'terjadwal')
                ->update(['status' => 'dibatalkan']);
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
        $data = $request->validate([
            'hewan_id' => 'required|exists:hewan,id_hewan',
            'dokter_id' => 'required|exists:dokter,id_dokter',
            'tanggal_kontrol' => 'required|date|after:today',
            'jam_kontrol' => 'required|date_format:H:i',
            'alasan_kontrol' => 'required|string|max:500',
        ]);

        $pemilik = Hewan::with('pemilik')->findOrFail($data['hewan_id'])->pemilik;
        $data['pemilik_id'] = $pemilik->id_pemilik;
        $data['no_hp_pemilik'] = preg_replace('/^0/', '62', preg_replace('/\D/', '', $pemilik->no_hp));

        return $data;
    }

    private function aturPengingat(KontrolUlang $jadwal, Request $request): void
    {
        $pilihan = [
            'h_minus_1' => [$request->boolean('ingat_h1'), $jadwal->tanggal_kontrol->copy()->subDay()->setTime(9, 0)],
            'hari_h_pagi' => [$request->boolean('ingat_hari_h'), $jadwal->tanggal_kontrol->copy()->setTime(7, 0)],
        ];

        foreach ($pilihan as $jenis => [$aktif, $waktu]) {
            if (! $aktif) {
                $jadwal->pengingats()->where('jenis', $jenis)->where('status', 'terjadwal')
                    ->update(['status' => 'dibatalkan']);
                continue;
            }

            $terkirim = $jadwal->pengingats()->where('jenis', $jenis)->where('status', 'terkirim')->exists();
            if ($terkirim && ! $jadwal->wasChanged('tanggal_kontrol')) {
                continue;
            }

            $pengingat = $jadwal->pengingats()->where('jenis', $jenis)->where('status', '!=', 'terkirim')->first()
                ?? $jadwal->pengingats()->make(['jenis' => $jenis]);

            $pengingat->fill(['status' => 'terjadwal', 'waktu_terjadwal' => $waktu])->save();
        }
    }
}