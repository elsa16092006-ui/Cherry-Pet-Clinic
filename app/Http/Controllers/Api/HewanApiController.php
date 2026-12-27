<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hewan;

class HewanApiController extends Controller
{
    public function index()
    {
        $data = Hewan::with('pemilik')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh data hewan',
            'data'    => $data
        ], 200);
    }

    public function show($id)
    {
        $data = Hewan::with(['pemilik', 'pendaftaran'])->find($id);

        if (!$data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data hewan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail data hewan',
            'data'    => $data
        ], 200);
    }
}
