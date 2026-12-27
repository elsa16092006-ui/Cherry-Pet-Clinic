<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Layanan;

class LayananApiController extends Controller
{
    public function index()
    {
        $data = Layanan::select('id_layanan', 'nama_layanan', 'deskripsi', 'harga')->get();
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar seluruh layanan',
            'data' => $data
        ], 200);
    }

    public function show($id)
    {
        $data = Layanan::where('id_layanan', $id)->first();

        if (!$data) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data layanan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail layanan',
            'data' => $data
        ], 200);
    }
}