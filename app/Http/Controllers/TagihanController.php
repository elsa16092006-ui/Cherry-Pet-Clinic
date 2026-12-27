<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Pemeriksaan;
use App\Models\PengirimanStruk;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'perlu_dibuat');
        $q = trim((string) $request->get('q', ''));

        $filterNama = function ($query) use ($q) {
            if ($q === '') {
                return;
            }
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('antrian.pendaftaran.hewan', fn ($h) => $h->where('nama_hewan', 'like', "%{$q}%"))
                    ->orWhereHas('antrian.pendaftaran.hewan.pemilik', fn ($p) => $p->where('nama_pemilik', 'like', "%{$q}%"));
            });
        };

        $perluDibuat = Pemeriksaan::with([
            'antrian.pendaftaran.hewan.pemilik',
            'antrian.pendaftaran.dokter',
            'antrian.pendaftaran.layanan',
        ])
            ->whereNotNull('waktu_selesai')
            ->whereDoesntHave('tagihan')
            ->tap($filterNama)
            ->latest('waktu_selesai')
            ->get();

        $baseTagihan = Tagihan::with([
            'pemeriksaan.antrian.pendaftaran.hewan.pemilik',
            'pemeriksaan.antrian.pendaftaran.dokter',
            'pembayaran',
        ]);

        if ($q !== '') {
            $baseTagihan->where(function ($sub) use ($q) {
                $sub->where('kode_pembayaran', 'like', "%{$q}%")
                    ->orWhereHas('pemeriksaan.antrian.pendaftaran.hewan', fn ($h) => $h->where('nama_hewan', 'like', "%{$q}%"))
                    ->orWhereHas('pemeriksaan.antrian.pendaftaran.hewan.pemilik', fn ($p) => $p->where('nama_pemilik', 'like', "%{$q}%"));
            });
        }

        $menungguBayar = (clone $baseTagihan)
            ->where('status_tagihan', 'menunggu_bayar')
            ->latest('id_tagihan')
            ->get();

        $lunasHariIni = (clone $baseTagihan)
            ->where('status_tagihan', 'lunas')
            ->whereDate('tgl_dibuat', today())
            ->latest('id_tagihan')
            ->get();

        $layananList = Layanan::orderBy('nama_layanan')->get();
        $barangList = Barang::where('stok_saat_ini', '>', 0)->orderBy('nama_barang')->get();

        return view('stok-kasir.tagihan.index', compact(
            'tab',
            'q',
            'perluDibuat',
            'menungguBayar',
            'lunasHariIni',
            'layananList',
            'barangList'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pemeriksaan' => ['required', 'exists:pemeriksaan,id_pemeriksaan'],
            'diagnosis' => ['nullable', 'string'],
            'layanan_ids' => ['nullable', 'array'],
            'layanan_ids.*' => ['exists:layanan,id_layanan'],
            'obat' => ['nullable', 'array'],
            'obat.*.id_barang' => ['required_with:obat', 'exists:barang,id_barang'],
            'obat.*.jumlah' => ['required_with:obat', 'integer', 'min:0'],
        ]);

        $tagihan = DB::transaction(function () use ($data) {
            $pemeriksaan = Pemeriksaan::with('antrian.pendaftaran.layanan')->findOrFail($data['id_pemeriksaan']);

            if (!empty($data['diagnosis'])) {
                $pemeriksaan->update(['diagnosis' => $data['diagnosis']]);
            }

            $kode = 'CPC-' . now()->format('Ymd') . '-' . str_pad((string) (Tagihan::max('id_tagihan') + 1), 3, '0', STR_PAD_LEFT);

            $tagihan = Tagihan::create([
                'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan,
                'id_staff' => auth()->id() ?? DB::table('staff')->value('id_staff'),
                'kode_pembayaran' => $kode,
                'total_tagihan' => 0,
                'status_tagihan' => 'menunggu_bayar',
                'tgl_dibuat' => today(),
            ]);

            $total = 0;

            $layananIds = collect($data['layanan_ids'] ?? []);
            if ($layananIds->isEmpty() && $pemeriksaan->antrian?->pendaftaran?->id_layanan) {
                $layananIds = collect([$pemeriksaan->antrian->pendaftaran->id_layanan]);
            }

            foreach (Layanan::whereIn('id_layanan', $layananIds)->get() as $layanan) {
                $tagihan->detailTindakan()->create([
                    'id_layanan' => $layanan->id_layanan,
                    'jumlah' => 1,
                    'harga' => $layanan->harga,
                ]);
                $total += (float) $layanan->harga;
            }

            foreach ($data['obat'] ?? [] as $item) {
                $jumlahInput = (int) ($item['jumlah'] ?? 0);
                if ($jumlahInput <= 0) {
                    continue;
                }

                $barang = Barang::lockForUpdate()->findOrFail($item['id_barang']);
                $qty = min($jumlahInput, (int) $barang->stok_saat_ini);
                if ($qty <= 0) {
                    continue;
                }

                $tagihan->detailObat()->create([
                    'id_barang' => $barang->id_barang,
                    'jumlah' => $qty,
                    'harga_satuan' => $barang->harga_jual,
                ]);

                $saldoBaru = (int) $barang->stok_saat_ini - $qty;
                $barang->update(['stok_saat_ini' => $saldoBaru]);

                DB::table('mutasi_stok')->insert([
                    'id_barang' => $barang->id_barang,
                    'tipe' => 'keluar',
                    'jumlah' => $qty,
                    'saldo_akhir' => $saldoBaru,
                    'ref_tipe' => 'tagihan',
                    'ref_id' => (string) $tagihan->id_tagihan,
                    'waktu' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $total += $qty * (float) $barang->harga_jual;
            }

            $tagihan->update(['total_tagihan' => $total]);

            return $tagihan;
        });

        return redirect()
            ->route('stok-kasir.tagihan.show', $tagihan)
            ->with('sukses', 'Tagihan berhasil dibuat.');
    }

   public function show(Tagihan $tagihan)
    {
        $tagihan->load([
            'pemeriksaan.antrian.pendaftaran.hewan.pemilik',
            'pemeriksaan.antrian.pendaftaran.dokter',
            'detailTindakan.layanan',
            'detailObat.barang',
            'pembayaran.pengirimanStruk',
        ]);

        $barangs = Barang::orderBy('nama_barang')->get();

        return view('stok-kasir.tagihan.show', compact('tagihan', 'barangs'));
    }

    public function storeObat(Request $request, Tagihan $tagihan)
    {
        $data = $request->validate([
        'id_barang' => ['required', 'exists:barang,id_barang'],
        'jumlah' => ['required', 'integer', 'min:1'],
        'harga_satuan' => ['nullable', 'numeric', 'min:0'],
    ]);

    DB::transaction(function () use ($data, $tagihan) {
        $tagihan->refresh();

        $barang = Barang::lockForUpdate()->findOrFail($data['id_barang']);
        $qty = min((int) $data['jumlah'], (int) $barang->stok_saat_ini);

        if ($qty <= 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'jumlah' => 'Stok obat tidak mencukupi.',
            ]);
        }

        $hargaSatuan = isset($data['harga_satuan'])
            ? (float) $data['harga_satuan']
            : (float) $barang->harga_jual;

        $tagihan->detailObat()->create([
            'id_barang' => $barang->id_barang,
            'jumlah' => $qty,
            'harga_satuan' => $hargaSatuan,
        ]);

        $saldoBaru = (int) $barang->stok_saat_ini - $qty;
        $barang->update(['stok_saat_ini' => $saldoBaru]);

        DB::table('mutasi_stok')->insert([
            'id_barang' => $barang->id_barang,
            'tipe' => 'keluar',
            'jumlah' => $qty,
            'saldo_akhir' => $saldoBaru,
            'ref_tipe' => 'tagihan',
            'ref_id' => (string) $tagihan->id_tagihan,
            'waktu' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tagihan->increment('total_tagihan', $qty * $hargaSatuan);
    });

    return redirect()
        ->route('stok-kasir.tagihan.show', $tagihan)
        ->with('sukses', 'Obat berhasil ditambahkan ke tagihan.');
    }

    public function cancel(Tagihan $tagihan)
    {
     DB::transaction(function () use ($tagihan) {
        $tagihan->refresh();
        $tagihan->load('detailObat', 'pembayaran');

        if (strtolower((string) $tagihan->status_tagihan) === 'lunas' || $tagihan->pembayaran->isNotEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'status_tagihan' => 'Tagihan yang sudah memiliki pembayaran atau lunas tidak bisa dibatalkan.',
            ]);
        }

        foreach ($tagihan->detailObat as $item) {
            $qty = (int) $item->jumlah;
            if ($qty <= 0) {
                continue;
            }

            $barang = Barang::lockForUpdate()->find($item->id_barang);
            if ($barang) {
                $saldoBaru = (int) $barang->stok_saat_ini + $qty;
                $barang->update(['stok_saat_ini' => $saldoBaru]);

                DB::table('mutasi_stok')->insert([
                    'id_barang' => $barang->id_barang,
                    'tipe' => 'masuk',
                    'jumlah' => $qty,
                    'saldo_akhir' => $saldoBaru,
                    'ref_tipe' => 'tagihan_batal',
                    'ref_id' => (string) $tagihan->id_tagihan,
                    'waktu' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $tagihan->update(['status_tagihan' => 'dibatalkan']);
    });

    return redirect()
        ->route('stok-kasir.tagihan.index', ['tab' => 'perlu_dibuat'])
        ->with('sukses', 'Tagihan berhasil dibatalkan.');
    }
}