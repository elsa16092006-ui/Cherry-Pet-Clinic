<?php

namespace App\Http\Controllers;

use App\Models\KontrolUlang;
use Illuminate\Http\Request;

class CekJadwalController extends Controller
{
    public function cek(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode_reservasi')));
        $noHp = (string) $request->query('nomor_hp');

        $jadwal = ($kode !== '' && $noHp !== '')
            ? KontrolUlang::verifikasi($kode, $noHp)->first()
            : null;

        session(['cek_jadwal_id' => $jadwal?->id]);

        return redirect('/kontrol-ulang/hasil');
    }

    public function hasil()
    {
        $jadwal = $this->jadwalTerverifikasi();

        return view('kontrol-ulang.hasil', compact('jadwal'));
    }

    // Hanya jadwal yang lolos verifikasi di session ini yang boleh dilihat
    private function jadwalTerverifikasi(): ?KontrolUlang
    {
        $id = session('cek_jadwal_id');

        return $id ? KontrolUlang::with(['hewan', 'pemilik', 'dokter'])->find($id) : null;
    }
}