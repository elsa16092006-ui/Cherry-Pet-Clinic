<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class HewanController extends Controller
{
    // --- BAGIAN WEB VIEW (CRUD) ---

    public function index()
    {
        $hewan = Hewan::with('pemilik')->orderBy('id_hewan', 'desc')->get();
        return view('hewan.index', compact('hewan'));
    }

    public function create()
    {
        $pemilik = Pemilik::orderBy('nama_pemilik', 'asc')->get();
        return view('hewan.create', compact('pemilik'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pemilik'     => 'required|exists:pemilik,id_pemilik',
            'no_rekam_medis' => 'required|string|max:20|unique:hewan,no_rekam_medis',
            'nama_hewan'     => 'required|string|max:100',
            'jenis'          => 'required|string|max:30',
            'ras'            => 'nullable|string|max:50',
            'jenis_kelamin'  => 'required|in:Jantan,Betina',
            'tgl_lahir'      => 'nullable|date|before_or_equal:today',
        ], [
            'id_pemilik.required'       => 'Pemilik hewan wajib dipilih.',
            'id_pemilik.exists'         => 'Data pemilik tidak valid.',
            'no_rekam_medis.required'   => 'Nomor rekam medis wajib diisi.',
            'no_rekam_medis.unique'     => 'Nomor rekam medis sudah digunakan hewan lain.',
            'nama_hewan.required'       => 'Nama hewan wajib diisi.',
            'jenis.required'            => 'Jenis/spesies hewan wajib diisi.',
            'jenis_kelamin.required'    => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'          => 'Jenis kelamin harus Jantan atau Betina.',
            'tgl_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ]);

        Hewan::create($validated);

        return redirect()->route('hewan.index')
                         ->with('success', 'Data hewan berhasil ditambahkan!');
    }

    public function edit(Hewan $hewan)
    {
        $pemilik = Pemilik::orderBy('nama_pemilik', 'asc')->get();
        return view('hewan.edit', compact('hewan', 'pemilik'));
    }

    public function update(Request $request, Hewan $hewan)
    {
        $validated = $request->validate([
            'id_pemilik'     => 'required|exists:pemilik,id_pemilik',
            'no_rekam_medis' => 'required|string|max:20|unique:hewan,no_rekam_medis,' . $hewan->id_hewan . ',id_hewan',
            'nama_hewan'     => 'required|string|max:100',
            'jenis'          => 'required|string|max:30',
            'ras'            => 'nullable|string|max:50',
            'jenis_kelamin'  => 'required|in:Jantan,Betina',
            'tgl_lahir'      => 'nullable|date|before_or_equal:today',
        ], [
            'id_pemilik.required'       => 'Pemilik hewan wajib dipilih.',
            'no_rekam_medis.required'   => 'Nomor rekam medis wajib diisi.',
            'no_rekam_medis.unique'     => 'Nomor rekam medis sudah digunakan hewan lain.',
            'nama_hewan.required'       => 'Nama hewan wajib diisi.',
            'jenis.required'            => 'Jenis/spesies hewan wajib diisi.',
            'jenis_kelamin.required'    => 'Jenis kelamin wajib dipilih.',
            'tgl_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ]);

        $hewan->update($validated);

        return redirect()->route('hewan.index')
                         ->with('success', 'Data hewan berhasil diperbarui!');
    }

    public function destroy(Hewan $hewan)
    {
        $hewan->delete();

        return redirect()->route('hewan.index')
                         ->with('success', 'Data hewan berhasil dihapus!');
    }

    // --- BAGIAN REST API (GET ONLY) ---

    public function apiIndex()
    {
        $data = Hewan::with('pemilik')->get();
        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh data hewan',
            'data'    => $data
        ], 200);
    }

    public function apiShow($id)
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