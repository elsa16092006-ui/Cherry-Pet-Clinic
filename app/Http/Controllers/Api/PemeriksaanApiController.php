<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemeriksaan;

class PemeriksaanApiController extends Controller
{
    private const RELASI = [
        'antrean.pendaftaran.hewan.pemilik',
        'kontrolUlangs',
    ];

    public function index()
    {
        $data = Pemeriksaan::with(self::RELASI)
            ->orderBy('id_pemeriksaan', 'desc')
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh pemeriksaan',
            'count'   => $data->count(),
            'data'    => $data,
        ], 200);
    }

    public function show($id)
    {
        $data = Pemeriksaan::with(self::RELASI)->find($id);

        if (! $data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data pemeriksaan tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail pemeriksaan',
            'data'    => $data,
        ], 200);
    }
}