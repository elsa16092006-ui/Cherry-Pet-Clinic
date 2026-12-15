<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMutasiStokRequest;
use App\Models\Barang;
use App\Models\MutasiStok;
use App\Services\StokKasirService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use InvalidArgumentException;

class MutasiStokController extends Controller
{
    public function __construct(private readonly StokKasirService $stokKasirService)
    {
    }

    public function index(): View
    {
        $mutasis = MutasiStok::query()
            ->with('barang')
            ->latest('waktu')
            ->latest('id_mutasi')
            ->get();

        $barangs = Barang::query()->orderBy('nama_barang')->get();

        return view('stok-kasir.mutasi.index', [
            'mutasis' => $mutasis,
            'barangs' => $barangs,
        ]);
    }

    public function store(StoreMutasiStokRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            DB::transaction(function () use ($data) {
                $barang = Barang::query()
                    ->lockForUpdate()
                    ->findOrFail($data['id_barang']);

                $saldoSesudah = $this->stokKasirService->hitungSaldoMutasi(
                    $barang,
                    $data['tipe'],
                    (int) $data['jumlah']
                );

                MutasiStok::create([
                    'id_barang' => $barang->id_barang,
                    'tipe' => $data['tipe'],
                    'jumlah' => (int) $data['jumlah'],
                    'saldo_akhir' => $saldoSesudah,
                    'ref_tipe' => $data['ref_tipe'] ?? 'manual',
                    'ref_id' => isset($data['ref_id']) && $data['ref_id'] !== null ? (string) $data['ref_id'] : null,
                    'waktu' => now(),
                ]);

                $barang->update([
                    'stok_saat_ini' => $saldoSesudah,
                ]);
            });
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['jumlah' => $e->getMessage()]);
        }

        return redirect()
            ->route('stok-kasir.mutasi.index')
            ->with('success', 'Mutasi stok berhasil dicatat.');
    }
}