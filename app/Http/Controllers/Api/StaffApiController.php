<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Staff;

class StaffApiController extends Controller
{
    public function index()
    {
        $data = Staff::select('id_staff', 'nama_staff', 'email', 'role')->get();
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar seluruh staff',
            'data' => $data
        ], 200);
    }

    public function show($id)
    {
        $data = Staff::select('id_staff', 'nama_staff', 'email', 'role')
                     ->where('id_staff', $id)
                     ->first();

        if (!$data) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data staff tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail staff',
            'data' => $data
        ], 200);
    }
}