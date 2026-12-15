<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengirimanStrukRequest;
use App\Models\Pembayaran;
use App\Models\PengirimanStruk;
use App\Models\Tagihan;
use App\Support\StokKasirStatus;
use Illuminate\Http\RedirectResponse;

class PengirimanStrukController extends Controller
{
    public function store(StorePengirimanStrukRequest $request, Tagihan $tagihan): RedirectResponse
    {
        $data = $request->validated();

        $idPembayaran = $data['id_pembayaran']
            ?? Pembayaran::query()
                ->where('id_tagihan', $tagihan->id_tagihan)
                ->latest('id_pembayaran')
                ->value('id_pembayaran');

        if (! $idPembayaran) {
            return back()->withErrors([
                'struk' => 'Catat pembayaran terlebih dahulu sebelum mengirim struk.',
            ]);
        }

        PengirimanStruk::create([
            'id_pembayaran' => $idPembayaran,
            'saluran' => strtolower(trim($data['kanal'])),
            'status_kirim' => $data['status_kirim'] ?? StokKasirStatus::STRUK_TERKIRIM,
            'waktu_kirim' => $data['waktu_kirim'] ?? now(),
        ]);

        return back()->with('success', 'Log pengiriman struk berhasil disimpan.');
    }
}