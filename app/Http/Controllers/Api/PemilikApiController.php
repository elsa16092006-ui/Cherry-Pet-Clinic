<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemilik;

class PemilikApiController extends Controller
{
    public function index()
    {
        $data = Pemilik::with('hewan')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh pemilik hewan',
            'data'    => $data
        ], 200);
    }

    public function show($id)
    {
        $data = Pemilik::with('hewan')->find($id);

        if (!$data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data pemilik tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail pemilik hewan',
            'data'    => $data
        ], 200);
    }
}
