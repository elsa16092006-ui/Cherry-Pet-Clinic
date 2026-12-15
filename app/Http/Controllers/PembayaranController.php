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

            Pembayaran::create([
                'id_tagihan' => $tagihan->id_tagihan,
                'metode_bayar' => $data['metode_bayar'],
                'nominal' => (float) $data['nominal'],
                'waktu_bayar' => $data['waktu_bayar'] ?? now(),
                'referensi' => $data['referensi'] ?? null,
            ]);

            $tagihan->refresh();
            $tagihan->update([
                'status_tagihan' => $this->stokKasirService->tentukanStatusTagihan($tagihan),
            ]);
        });

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }
}