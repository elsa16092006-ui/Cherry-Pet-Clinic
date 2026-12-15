<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Services\StokKasirService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function __construct(private readonly StokKasirService $stokKasirService)
    {
    }

    public function store(StorePembayaranRequest $request, Tagihan $tagihan): RedirectResponse
    {
        DB::transaction(function () use ($request, $tagihan) {
            $data = $request->validated();

            $noTransaksi = $data['no_transaksi']
                ?? ('TRX-' . $tagihan->id_tagihan . '-' . now()->format('YmdHis') . '-' . random_int(10, 99));

            Pembayaran::create([
                'id_tagihan' => $tagihan->id_tagihan,
                'id_staff' => $data['id_staff'] ?? null,
                'no_transaksi' => $noTransaksi,
                'metode' => strtolower(trim($data['metode_bayar'])),
                'nominal' => (float) $data['nominal'],
                'waktu_bayar' => $data['waktu_bayar'] ?? now(),
            ]);

            $tagihan->refresh();
            $tagihan->update([
                'status_tagihan' => $this->stokKasirService->tentukanStatusTagihan($tagihan),
            ]);
        });

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }
}