<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDetailObatRequest;
use App\Http\Requests\StoreDetailTindakanRequest;
use App\Http\Requests\StoreTagihanRequest;
use App\Models\Barang;
use App\Models\DetailObat;
use App\Models\DetailTindakan;
use App\Models\Tagihan;
use App\Services\StokKasirService;
use App\Support\StokKasirStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TagihanController extends Controller
{
    public function __construct(private readonly StokKasirService $stokKasirService)
    {
    }

    public function index(): View
    {
        $tagihans = Tagihan::query()
            ->with(['pembayaran'])
            ->latest('tgl_dibuat')
            ->get();

        return view('stok-kasir.tagihan.index', [
            'tagihans' => $tagihans,
            'service' => $this->stokKasirService,
        ]);
    }

    public function show(Tagihan $tagihan): View
    {
        $tagihan->load(['detailTindakan', 'detailObat.barang', 'pembayaran', 'pengirimanStruk']);
        $barangs = Barang::query()->orderBy('nama_barang')->get();

        return view('stok-kasir.tagihan.show', [
            'tagihan' => $tagihan,
            'barangs' => $barangs,
            'service' => $this->stokKasirService,
        ]);
    }

    public function store(StoreTagihanRequest $request): RedirectResponse
    {
        $tagihan = Tagihan::create($request->validated());

        return redirect()
            ->route('stok-kasir.tagihan.show', $tagihan)
            ->with('success', 'Tagihan berhasil dibuat.');
    }

    public function cancel(Tagihan $tagihan): RedirectResponse
    {
        if ($tagihan->status_tagihan === StokKasirStatus::TAGIHAN_LUNAS) {
            return back()->withErrors(['tagihan' => 'Tagihan yang sudah lunas tidak bisa dibatalkan.']);
        }

        $tagihan->update([
            'status_tagihan' => StokKasirStatus::TAGIHAN_DIBATALKAN,
        ]);

        return back()->with('success', 'Tagihan berhasil dibatalkan.');
    }

    public function storeTindakan(StoreDetailTindakanRequest $request, Tagihan $tagihan): RedirectResponse
    {
        DB::transaction(function () use ($request, $tagihan) {
            $data = $request->validated();

            DetailTindakan::create([
                'id_tagihan' => $tagihan->id_tagihan,
                'id_layanan' => $data['id_layanan'],
                'jumlah' => (int) $data['jumlah'],
                'harga' => (float) $data['harga'],
            ]);

            $tagihan->refresh();
            $tagihan->update([
                'total_tagihan' => $this->stokKasirService->hitungTotalTagihan($tagihan),
            ]);
        });

        return back()->with('success', 'Detail tindakan berhasil ditambahkan.');
    }

   public function storeObat(StoreDetailObatRequest $request, Tagihan $tagihan): RedirectResponse
    {
    try {
        DB::transaction(function () use ($request, $tagihan) {
            $data = $request->validated();
            $jumlah = (int) $data['jumlah'];

            $barang = Barang::query()
                ->lockForUpdate()
                ->findOrFail($data['id_barang']);

            $saldoSesudah = $this->stokKasirService->hitungSaldoMutasi(
                $barang,
                'keluar',
                $jumlah
            );

            DetailObat::create([
                'id_tagihan' => $tagihan->id_tagihan,
                'id_barang' => $barang->id_barang,
                'jumlah' => $jumlah,
                'harga_satuan' => (float) $data['harga_satuan'],
            ]);

            MutasiStok::create([
                'id_barang' => $barang->id_barang,
                'id_staff' => null,
                'tipe' => 'keluar',
                'jumlah' => $jumlah,
                'saldo_sesudah' => $saldoSesudah,
                'keterangan' => 'Pemakaian obat tagihan ' . $tagihan->kode_tagihan,
            ]);

            $barang->update([
                'stok_saat_ini' => $saldoSesudah,
            ]);

            $tagihan->refresh();
            $tagihan->update([
                'total_tagihan' => $this->stokKasirService->hitungTotalTagihan($tagihan),
            ]);
        });
    } catch (\InvalidArgumentException $e) {
        return back()
            ->withInput()
            ->withErrors(['jumlah' => $e->getMessage()]);
    }

    return back()->with('success', 'Detail obat berhasil ditambahkan dan stok diperbarui.');
    }
}