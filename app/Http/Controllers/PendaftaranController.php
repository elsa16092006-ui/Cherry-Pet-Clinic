<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\Hewan;
use App\Models\Layanan;
use App\Models\Pemilik;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'perlu_diterima');
        $search = $request->query('search');

        $query = Pendaftaran::with(['hewan.pemilik', 'dokter', 'layanan', 'antrian'])
            ->orderBy('id_pendaftaran', 'desc');

        if ($tab === 'selesai') {
            $query->where(function ($qs) {
                $qs->whereIn('status', ['Selesai', 'Ditolak'])
                   ->orWhereHas('antrian', function ($qa) {
                       $qa->where('status_antrean', 'Selesai');
                   });
            });
        } elseif (in_array($tab, ['antrean', 'diterima'], true)) {
            $query->where('status', 'Diterima')
                  ->whereHas('antrian', function ($qa) {
                      $qa->where('status_antrean', '!=', 'Selesai');
                  });
        } else {
            $query->where('sumber', 'online')
                  ->where('status', 'Menunggu Verifikasi');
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
        $nomorBerikutnya = $this->generateNomorAntrean(date('Y-m-d'));

        return view('pendaftaran.create', compact('hewan', 'dokter', 'layanan', 'nomorBerikutnya'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemilik'  => 'required|string|max:100',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'nullable|string|max:255',
            'nama_hewan'    => 'required|string|max:100',
            'jenis_hewan'   => 'required|string|max:50',
            'ras'           => 'nullable|string|max:50',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'id_dokter'     => 'required|exists:dokter,id_dokter',
            'id_layanan'    => 'required|exists:layanan,id_layanan',
            'tgl_kunjungan' => 'required|date',
            'jam_kunjungan' => 'required',
            'keluhan'       => 'nullable|string|max:500',
        ]);

        $pemilik = Pemilik::firstOrCreate(
            ['no_hp' => $validated['no_hp']],
            [
                'nama_pemilik' => $validated['nama_pemilik'],
                'alamat'       => $validated['alamat'] ?? '-',
            ]
        );

        $hewan = Hewan::firstOrCreate(
            ['id_pemilik' => $pemilik->id_pemilik, 'nama_hewan' => $validated['nama_hewan']],
            [
                'no_rekam_medis' => 'RM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'jenis'          => $validated['jenis_hewan'],
                'ras'            => $validated['ras'] ?? '-',
                'jenis_kelamin'  => $validated['jenis_kelamin'],
            ]
        );

        $pendaftaran = Pendaftaran::create([
            'id_hewan'       => $hewan->id_hewan,
            'id_dokter'      => $validated['id_dokter'],
            'id_layanan'     => $validated['id_layanan'],
            'id_staff'       => 1,
            'kode_reservasi' => 'RSV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'tgl_kunjungan'  => $validated['tgl_kunjungan'],
            'jam_kunjungan'  => $validated['jam_kunjungan'],
            'keluhan'        => $validated['keluhan'],
            'sumber'         => 'langsung',
            'status'         => 'Diterima',
        ]);

        $nomorAntrean = $this->generateNomorAntrean($validated['tgl_kunjungan']);
        Antrian::create([
            'id_pendaftaran'   => $pendaftaran->id_pendaftaran,
            'nomor_antrean'    => $nomorAntrean,
            'status_antrean'   => 'Menunggu',
            'estimasi_layanan' => $validated['jam_kunjungan'],
        ]);

        return redirect()->route('pendaftaran.index', ['tab' => 'diterima'])
                         ->with('success', "Pasien langsung terdaftar dengan Nomor Antrean {$nomorAntrean}!");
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

        $antrian = Antrian::firstOrCreate(
            ['id_pendaftaran' => $pendaftaran->id_pendaftaran],
            [
                'nomor_antrean'    => $this->generateNomorAntrean($validated['tgl_kunjungan']),
                'status_antrean'   => 'Menunggu',
                'estimasi_layanan' => $validated['jam_kunjungan'],
            ]
        );

        return back()->with('nomor_antrean', $antrian->nomor_antrean);
    }

    public function tolak(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'alasan_tolak' => 'required|string|max:255',
        ]);

        $pendaftaran->update([
            'id_staff'     => 1,
            'status'       => 'Ditolak',
            'alasan_tolak' => $validated['alasan_tolak'],
        ]);

        return redirect()->route('pendaftaran.index', ['tab' => 'selesai'])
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
        \Illuminate\Support\Facades\DB::transaction(function () use ($pendaftaran) {
            if ($pendaftaran->antrian) {
                $pendaftaran->antrian->delete();
            }
            $pendaftaran->delete();
        });

        return redirect()
            ->route('pendaftaran.index', ['tab' => 'selesai'])
            ->with('success', 'Pasien telah diselesaikan dan dihapus dari daftar.');
    }


    private function generateNomorAntrean(string $tglKunjungan): string
    {
        $jumlahHariIni = Antrian::whereHas('pendaftaran', function ($q) use ($tglKunjungan) {
            $q->whereDate('tgl_kunjungan', $tglKunjungan);
        })->count();

        return 'A-' . str_pad($jumlahHariIni + 1, 3, '0', STR_PAD_LEFT);
    }

    public function apiIndex()
    {
        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh pendaftaran',
            'data'    => Pendaftaran::with(['hewan.pemilik', 'dokter', 'layanan', 'antrian'])->get(),
        ], 200);
    }

    public function apiShow($id)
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
        public function formReservasi()
    {
        return view('reservasi.create', [
            'dokter'  => Dokter::orderBy('nama_dokter')->get(),
            'layanan' => Layanan::orderBy('nama_layanan')->get(),
        ]);
    }

    public function simpanReservasi(Request $request)
    {
        $data = $request->validate([
            'nama_pemilik'  => 'required|string|max:100',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'nullable|string|max:255',
            'nama_hewan'    => 'required|string|max:100',
            'jenis_hewan'   => 'required|string|max:50',
            'ras'           => 'nullable|string|max:50',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'id_dokter'     => 'required|exists:dokter,id_dokter',
            'id_layanan'    => 'required|exists:layanan,id_layanan',
            'tgl_kunjungan' => 'required|date',
            'jam_kunjungan' => 'required',
            'keluhan'       => 'nullable|string|max:500',
        ]);

        $pemilik = Pemilik::firstOrCreate(
            ['no_hp' => $data['no_hp']],
            ['nama_pemilik' => $data['nama_pemilik'], 'alamat' => $data['alamat'] ?? '-']
        );

        $hewan = Hewan::firstOrCreate(
            ['id_pemilik' => $pemilik->id_pemilik, 'nama_hewan' => $data['nama_hewan']],
            [
                'no_rekam_medis' => 'RM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'jenis'          => $data['jenis_hewan'],
                'ras'            => $data['ras'] ?? '-',
                'jenis_kelamin'  => $data['jenis_kelamin'],
            ]
        );

        $pendaftaran = Pendaftaran::create([
            'id_hewan'       => $hewan->id_hewan,
            'id_dokter'      => $data['id_dokter'],
            'id_layanan'     => $data['id_layanan'],
            'id_staff'       => null, // ubah ke 1 jika tidak boleh NULL
            'kode_reservasi' => 'RSV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'tgl_kunjungan'  => $data['tgl_kunjungan'],
            'jam_kunjungan'  => $data['jam_kunjungan'],
            'keluhan'        => $data['keluhan'] ?? null,
            'sumber'         => 'online',
            'status'         => 'Menunggu Verifikasi',
        ]);

        return back()->with('reservasi_berhasil', [
            'kode'          => $pendaftaran->kode_reservasi,
            'nama_hewan'    => $hewan->nama_hewan,
            'tgl_kunjungan' => $data['tgl_kunjungan'],
            'jam_kunjungan' => $data['jam_kunjungan'],
        ]);
    }

    public function cekDataPasien(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $hewan = Hewan::with('pemilik')
            ->where('no_rekam_medis', $q)
            ->orWhereHas('pemilik', fn ($p) => $p->where('no_hp', $q))
            ->latest('id_hewan')
            ->first();

        if (!$hewan) {
            return response()->json(['found' => false, 'message' => 'Data tidak ditemukan.']);
        }

        return response()->json([
            'found' => true,
            'data'  => [
                'nama_pemilik'  => $hewan->pemilik->nama_pemilik,
                'no_hp'         => $hewan->pemilik->no_hp,
                'alamat'        => $hewan->pemilik->alamat === '-' ? '' : $hewan->pemilik->alamat,
                'nama_hewan'    => $hewan->nama_hewan,
                'jenis_hewan'   => $hewan->jenis,
                'ras'           => $hewan->ras === '-' ? '' : $hewan->ras,
                'jenis_kelamin' => $hewan->jenis_kelamin,
            ],
        ]);
    }

}
