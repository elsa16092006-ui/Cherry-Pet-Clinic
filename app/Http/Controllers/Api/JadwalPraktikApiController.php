<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class JadwalPraktikApiController extends Controller
{
    public function index()
    {
        $data = DB::table('jadwal_praktik')
            ->join('dokter', 'jadwal_praktik.id_dokter', '=', 'dokter.id_dokter')
            ->select(
                'jadwal_praktik.id_jadwal',
                'jadwal_praktik.id_dokter',
                'dokter.nama_dokter',
                'jadwal_praktik.hari',
                'jadwal_praktik.jam_mulai',
                'jadwal_praktik.jam_selesai'
            )
            ->orderBy('jadwal_praktik.id_dokter')
            ->orderBy('jadwal_praktik.hari')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar seluruh jadwal praktik',
            'data' => $data
        ], 200);
    }

    public function show($id)
    {
        $data = DB::table('jadwal_praktik')
            ->join('dokter', 'jadwal_praktik.id_dokter', '=', 'dokter.id_dokter')
            ->select(
                'jadwal_praktik.id_jadwal',
                'jadwal_praktik.id_dokter',
                'dokter.nama_dokter',
                'jadwal_praktik.hari',
                'jadwal_praktik.jam_mulai',
                'jadwal_praktik.jam_selesai'
            )
            ->where('jadwal_praktik.id_jadwal', $id)
            ->first();

        if (!$data) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data jadwal tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail jadwal praktik',
            'data' => $data
        ], 200);
    }
}