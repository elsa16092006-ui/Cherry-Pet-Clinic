<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PermintaanJadwalUlang;

class PermintaanJadwalApiController extends Controller
{
    private const RELASI = [
        'kontrolUlang.pemeriksaan.antrean.pendaftaran.hewan.pemilik',
        'dokter',
    ];

    public function index()
    {
        $data = PermintaanJadwalUlang::with(self::RELASI)
            ->orderBy('id_permintaan', 'desc')
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh permintaan jadwal ulang',
            'count'   => $data->count(),
            'data'    => $data,
        ], 200);
    }

    public function show($id)
    {
        $data = PermintaanJadwalUlang::with(self::RELASI)->find($id);

        if (! $data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data permintaan jadwal tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail permintaan jadwal ulang',
            'data'    => $data,
        ], 200);
    }
}