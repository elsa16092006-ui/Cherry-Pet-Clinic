<?php

namespace App\Http\Controllers;

use App\Models\KontrolUlang;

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
}