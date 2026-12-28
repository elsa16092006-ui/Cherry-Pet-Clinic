<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Pemeriksaan;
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

        $pemeriksaan = Pemeriksaan::firstOrCreate(
            ['id_antrean' => $antrian->id_antrean],
            [
                'id_dokter'     => $antrian->pendaftaran?->id_dokter ?? 1,
                'diagnosis'     => '-',
                'catatan'       => 'Otomatis dibuat saat antrean selesai',
                'waktu_selesai' => now(),
            ]
        );
        if (is_null($pemeriksaan->waktu_selesai)) {
            $pemeriksaan->update(['waktu_selesai' => now()]);
        }

        return back()->with('success', "Antrean {$antrian->nomor_antrean} telah selesai dan masuk ke daftar perlu dibuat tagihan.");
    }

    if (in_array($status, ['sedang diperiksa', 'sedang_diperiksa', 'diperiksa'], true)) {
        $antrian->update(['status_antrean' => 'Selesai']);
        $antrian->pendaftaran?->update(['status' => 'Selesai']);
        return back()->with('success', "Antrean {$antrian->nomor_antrean} telah selesai.");
    }
    Pemeriksaan::firstOrCreate(
                ['id_antrean' => $antrian->id_antrean],
                [
                    'id_dokter' => $antrian->pendaftaran?->id_dokter ?? 1,
                    'diagnosis' => '-',
                    'catatan'   => 'Otomatis dibuat saat antrean selesai',
                ]
            );

    return back();
}

}