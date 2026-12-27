<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Antrian;

class AntrianApiController extends Controller
{
    public function index()
    {
        $data = Antrian::with(['pendaftaran.hewan.pemilik', 'pendaftaran.dokter', 'pendaftaran.layanan'])->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh antrean',
            'data'    => $data
        ], 200);
    }

    public function show($id)
    {
        $data = Antrian::with(['pendaftaran.hewan.pemilik', 'pendaftaran.dokter', 'pendaftaran.layanan'])->find($id);

        if (!$data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data antrean tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail antrean',
            'data'    => $data
        ], 200);
    }
}
