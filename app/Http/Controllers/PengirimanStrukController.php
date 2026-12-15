<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengirimanStrukRequest;
use App\Models\PengirimanStruk;
use App\Models\Tagihan;
use App\Support\StokKasirStatus;
use Illuminate\Http\RedirectResponse;

class PengirimanStrukController extends Controller
{
    public function store(StorePengirimanStrukRequest $request, Tagihan $tagihan): RedirectResponse
    {
        $data = $request->validated();

        PengirimanStruk::create([
            'id_tagihan' => $tagihan->id_tagihan,
            'kanal' => $data['kanal'],
            'tujuan' => $data['tujuan'],
            'status_kirim' => $data['status_kirim'] ?? StokKasirStatus::STRUK_TERKIRIM,
            'dikirim_pada' => now(),
        ]);

        return back()->with('success', 'Log pengiriman struk berhasil disimpan.');
    }
}