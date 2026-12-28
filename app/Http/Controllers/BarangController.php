<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Models\Barang;
use App\Services\StokKasirService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function __construct(private readonly StokKasirService $stokKasirService)
    {
    }

    public function index(): View
    {
        $barangs = Barang::query()->orderBy('nama_barang')->get();

        return view('stok-kasir.barang.index', [
            'barangs' => $barangs,
            'service' => $this->stokKasirService,
        ]);
    }

    public function store(StoreBarangRequest $request): RedirectResponse
    {
        Barang::create($request->validated());

        return redirect()
            ->route('stok-kasir.barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function update(StoreBarangRequest $request, Barang $barang): RedirectResponse
    {
        $barang->update($request->validated());

        return redirect()
            ->route('stok-kasir.barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $barang->delete();

        return redirect()
            ->route('stok-kasir.barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}