<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\Hewan;
use App\Models\Layanan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    // --- BAGIAN WEB VIEW (CRUD & ALUR VERIFIKASI) ---

    public function index(Request $request)
    {
        $tab = $request->query('tab', 'semua');
        $search = $request->query('search');

        $query = Pendaftaran::with(['hewan.pemilik', 'dokter', 'layanan', 'antrian'])
            ->orderBy('id_pendaftaran', 'desc');

        if ($tab === 'perlu_diterima') {
            $query->where('status', 'Menunggu Verifikasi');
        } elseif ($tab === 'antrean') {
            $query->where('status', 'Diterima');
        } elseif ($tab === 'selesai') {
            $query->whereIn('status', ['Selesai', 'Ditolak']);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_reservasi', 'like', "%{$search}%")
                  ->orWhereHas('hewan', function ($qh) use ($search) {
                      $qh->where('nama_hewan', 'like', "%{$search}%")
                         ->orWhereHas('pemilik', function ($qp) use ($search) {
                             $qp->where('nama_pemilik', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $pendaftaran = $query->get();

        return view('pendaftaran.index', compact('pendaftaran', 'tab', 'search'));
    }

    public function create()
    {
        $hewan = Hewan::with('pemilik')->orderBy('nama_hewan', 'asc')->get();
        $dokter = Dokter::orderBy('nama_dokter', 'asc')->get();
        $layanan = Layanan::orderBy('nama_layanan', 'asc')->get();

        return view('pendaftaran.create', compact('hewan', 'dokter', 'layanan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_hewan'      => 'required|exists:hewan,id_hewan',
            'id_dokter'     => 'required|exists:dokter,id_dokter',
            'id_layanan'    => 'required|exists:layanan,id_layanan',
            'tgl_kunjungan' => 'required|date',
            'jam_kunjungan' => 'required',
            'keluhan'       => 'nullable|string|max:500',
            'sumber'        => 'required|in:online,langsung',
        ], [
            'id_hewan.required'      => 'Pasien hewan wajib dipilih.',
            'id_dokter.required'     => 'Dokter tujuan wajib dipilih.',
            'id_layanan.required'    => 'Jenis layanan wajib dipilih.',
            'tgl_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'jam_kunjungan.required' => 'Jam kunjungan wajib diisi.',
            'sumber.required'        => 'Sumber pendaftaran wajib dipilih.',
        ]);

        $kodeReservasi = 'RSV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        $isLangsung = $validated['sumber'] === 'langsung';

        $pendaftaran = Pendaftaran::create([
            'id_hewan'       => $validated['id_hewan'],
            'id_dokter'      => $validated['id_dokter'],
            'id_layanan'     => $validated['id_layanan'],
            'id_staff'       => $isLangsung ? 1 : null,
            'kode_reservasi' => $kodeReservasi,
            'tgl_kunjungan'  => $validated['tgl_kunjungan'],
            'jam_kunjungan'  => $validated['jam_kunjungan'],
            'keluhan'        => $validated['keluhan'],
            'sumber'         => $validated['sumber'],
            'status'         => $isLangsung ? 'Diterima' : 'Menunggu Verifikasi',
        ]);

        // Jika pasien daftar langsung (walk-in), otomatis buat nomor antrean
        if ($isLangsung) {
            $nomorAntrean = $this->generateNomorAntrean($validated['tgl_kunjungan']);
            Antrian::create([
                'id_pendaftaran'   => $pendaftaran->id_pendaftaran,
                'nomor_antrean'    => $nomorAntrean,
                'status_antrean'   => 'Menunggu',
                'estimasi_layanan' => $validated['jam_kunjungan'],
            ]);

            return redirect()->route('pendaftaran.index')
                             ->with('success', "Pasien langsung terdaftar dengan Nomor Antrean {$nomorAntrean}!");
        }

        return redirect()->route('pendaftaran.index')
                         ->with('success', "Pendaftaran online ({$kodeReservasi}) berhasil masuk dan menunggu verifikasi.");
    }

    public function periksa(Pendaftaran $pendaftaran)
    {
        $pendaftaran->load(['hewan.pemilik', 'dokter', 'layanan']);
        $dokter = Dokter::orderBy('nama_dokter', 'asc')->get();
        $layanan = Layanan::orderBy('nama_layanan', 'asc')->get();

        return view('pendaftaran.periksa', compact('pendaftaran', 'dokter', 'layanan'));
    }

    public function terima(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'id_dokter'     => 'required|exists:dokter,id_dokter',
            'id_layanan'    => 'required|exists:layanan,id_layanan',
            'tgl_kunjungan' => 'required|date',
            'jam_kunjungan' => 'required',
            'keluhan'       => 'nullable|string|max:500',
        ]);

        $pendaftaran->update([
            'id_dokter'     => $validated['id_dokter'],
            'id_layanan'    => $validated['id_layanan'],
            'tgl_kunjungan' => $validated['tgl_kunjungan'],
            'jam_kunjungan' => $validated['jam_kunjungan'],
            'keluhan'       => $validated['keluhan'],
            'id_staff'      => 1,
            'status'        => 'Diterima',
            'alasan_tolak'  => null,
        ]);

        $antrian = Antrian::where('id_pendaftaran', $pendaftaran->id_pendaftaran)->first();
        if (!$antrian) {
            $nomorAntrean = $this->generateNomorAntrean($validated['tgl_kunjungan']);
            $antrian = Antrian::create([
                'id_pendaftaran'   => $pendaftaran->id_pendaftaran,
                'nomor_antrean'    => $nomorAntrean,
                'status_antrean'   => 'Menunggu',
                'estimasi_layanan' => $validated['jam_kunjungan'],
            ]);
        }

        return redirect()->route('pendaftaran.index')
                         ->with('success', "Pendaftaran diterima! Nomor Antrean: {$antrian->nomor_antrean}");
    }

    public function tolak(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'alasan_tolak' => 'required|string|max:255',
        ], [
            'alasan_tolak.required' => 'Alasan penolakan wajib dipilih atau diisi.',
        ]);

        $pendaftaran->update([
            'id_staff'     => 1,
            'status'       => 'Ditolak',
            'alasan_tolak' => $validated['alasan_tolak'],
        ]);

        return redirect()->route('pendaftaran.index')
                         ->with('success', 'Pendaftaran telah ditolak dan dipindahkan ke tab Selesai.');
    }

    public function edit(Pendaftaran $pendaftaran)
    {
        $hewan = Hewan::with('pemilik')->orderBy('nama_hewan', 'asc')->get();
        $dokter = Dokter::orderBy('nama_dokter', 'asc')->get();
        $layanan = Layanan::orderBy('nama_layanan', 'asc')->get();

        return view('pendaftaran.edit', compact('pendaftaran', 'hewan', 'dokter', 'layanan'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'id_hewan'      => 'required|exists:hewan,id_hewan',
            'id_dokter'     => 'required|exists:dokter,id_dokter',
            'id_layanan'    => 'required|exists:layanan,id_layanan',
            'tgl_kunjungan' => 'required|date',
            'jam_kunjungan' => 'required',
            'keluhan'       => 'nullable|string|max:500',
            'status'        => 'required|in:Menunggu Verifikasi,Diterima,Ditolak,Selesai',
        ]);

        $pendaftaran->update($validated);

        return redirect()->route('pendaftaran.index')
                         ->with('success', 'Data pendaftaran berhasil diperbarui!');
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        $pendaftaran->delete();

        return redirect()->route('pendaftaran.index')
                         ->with('success', 'Data pendaftaran berhasil dihapus!');
    }

    private function generateNomorAntrean(string $tglKunjungan): string
    {
        $jumlahHariIni = Antrian::whereHas('pendaftaran', function ($q) use ($tglKunjungan) {
            $q->whereDate('tgl_kunjungan', $tglKunjungan);
        })->count();

        return 'A-' . str_pad($jumlahHariIni + 1, 3, '0', STR_PAD_LEFT);
    }

    // --- BAGIAN REST API (GET ONLY) ---

    public function apiIndex()
    {
        $data = Pendaftaran::with(['hewan.pemilik', 'dokter', 'layanan', 'antrian'])->get();
        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh pendaftaran',
            'data'    => $data
        ], 200);
    }

    public function apiShow($id)
    {
        $data = Pendaftaran::with(['hewan.pemilik', 'dokter', 'layanan', 'antrian'])->find($id);

        if (!$data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data pendaftaran tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail pendaftaran',
            'data'    => $data
        ], 200);
    }
}