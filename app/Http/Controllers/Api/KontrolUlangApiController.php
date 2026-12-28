<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KontrolUlang;

class KontrolUlangApiController extends Controller
{
    private const RELASI = [
        'pemeriksaan.antrean.pendaftaran.hewan.pemilik',
        'dokter',
        'pengingats',
    ];

    private const APPENDS = [
        'hewan',
        'pemilik',
        'hari_terlambat',
        'tanggal_formatted',
    ];

    public function index()
    {
        $data = KontrolUlang::with(self::RELASI)
            ->orderBy('tgl_kontrol')
            ->orderBy('jam_kontrol')
            ->get();

        $data->each(fn ($item) => $item->append(self::APPENDS));

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh jadwal kontrol ulang',
            'count'   => $data->count(),
            'data'    => $data,
        ], 200);
    }

    public function show($id)
    {
        $data = KontrolUlang::with(self::RELASI)->find($id);

        if (! $data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data kontrol ulang tidak ditemukan',
            ], 404);
        }

        $data->append(self::APPENDS);

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail jadwal kontrol ulang',
            'data'    => $data,
        ], 200);
    }
}