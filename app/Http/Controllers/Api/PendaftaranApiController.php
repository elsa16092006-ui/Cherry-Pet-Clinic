<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;

class PendaftaranApiController extends Controller
{
    public function index()
    {
        $data = Pendaftaran::with(['hewan.pemilik', 'dokter', 'layanan', 'antrian'])->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh pendaftaran',
            'data'    => $data,
        ], 200);
    }

    public function show($id)
    {
        $data = Pendaftaran::with(['hewan.pemilik', 'dokter', 'layanan', 'antrian'])->find($id);

        if (!$data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data pendaftaran tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail pendaftaran',
            'data'    => $data,
        ], 200);
    }
}
