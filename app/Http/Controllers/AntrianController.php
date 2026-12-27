<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function index()
    {
        $antrian = Antrian::with(['pendaftaran.hewan.pemilik', 'pendaftaran.dokter', 'pendaftaran.layanan'])
            ->orderBy('id_antrean', 'asc')
            ->get();

        return view('antrian.index', compact('antrian'));
    }

    public function updateStatus(Request $request, Antrian $antrian)
    {
        $validated = $request->validate([
            'status_antrean' => 'required|in:Menunggu,Dalam pemeriksaan,Selesai',
        ]);

        $antrian->update([
            'status_antrean' => $validated['status_antrean'],
        ]);

        if ($validated['status_antrean'] === 'Selesai' && $antrian->pendaftaran) {
            $antrian->pendaftaran->update(['status' => 'Selesai']);
        }

        return redirect()->route('antrian.index')
                         ->with('success', "Status antrean {$antrian->nomor_antrean} diubah menjadi {$validated['status_antrean']}.");
    }

    public function destroy(Antrian $antrian)
    {
        $antrian->delete();

        return redirect()->route('antrian.index')
                         ->with('success', 'Data antrean berhasil dihapus.');
    }

    // --- BAGIAN REST API (GET ONLY) ---

    public function apiIndex()
    {
        $data = Antrian::with(['pendaftaran.hewan.pemilik', 'pendaftaran.dokter', 'pendaftaran.layanan'])->get();
        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh antrean',
            'data'    => $data
        ], 200);
    }

    public function apiShow($id)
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
    public function lanjutkan(Antrian $antrian)
{
    $status = strtolower(trim((string) $antrian->status_antrean));

    if ($status === 'menunggu') {
        $antrian->update(['status_antrean' => 'Sedang diperiksa']);
        return back()->with('success', "Antrean {$antrian->nomor_antrean} sedang diperiksa.");
    }

    if (in_array($status, ['sedang diperiksa', 'sedang_diperiksa', 'diperiksa'], true)) {
        $antrian->update(['status_antrean' => 'Selesai']);
        $antrian->pendaftaran?->update(['status' => 'Selesai']);
        return back()->with('success', "Antrean {$antrian->nomor_antrean} telah selesai.");
    }

    return back();
}

}