<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\MutasiStok;
use App\Models\Tagihan;
use Illuminate\Http\JsonResponse;

class StokKasirApiController extends Controller
{
    public function barangIndex(): JsonResponse
    {
        return response()->json([
            'data' => Barang::query()->orderBy('kode_barang')->get(),
        ]);
    }

    public function barangShow(Barang $barang): JsonResponse
    {
        return response()->json([
            'data' => $barang,
        ]);
    }

    public function mutasiIndex(): JsonResponse
    {
        return response()->json([
            'data' => MutasiStok::query()->latest('id_mutasi')->get(),
        ]);
    }

    public function mutasiShow(MutasiStok $mutasi): JsonResponse
    {
        return response()->json([
            'data' => $mutasi,
        ]);
    }

    public function tagihanIndex(): JsonResponse
    {
        return response()->json([
            'data' => Tagihan::query()
                ->with(['detailTindakan', 'detailObat', 'pembayaran'])
                ->latest('id_tagihan')
                ->get(),
        ]);
    }

    public function tagihanShow(Tagihan $tagihan): JsonResponse
    {
        $tagihan->load(['detailTindakan', 'detailObat', 'pembayaran']);

        return response()->json([
            'data' => $tagihan,
        ]);
    }
}