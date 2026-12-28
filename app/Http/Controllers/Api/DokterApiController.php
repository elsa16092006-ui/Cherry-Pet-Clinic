<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dokter;

class DokterApiController extends Controller
{
    public function index()
    {
        $data = Dokter::with('jadwal')->get();
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar seluruh dokter',
            'data' => $data
        ], 200);
    }

    public function show($id)
    {
        $data = Dokter::with('jadwal')->find($id);

        if (!$data) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data dokter tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail dokter',
            'data' => $data
        ], 200);
    }
}