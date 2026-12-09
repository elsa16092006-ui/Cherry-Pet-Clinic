<?php

namespace App\Http\Controllers;

use App\Models\Pemilik;
use Illuminate\Http\Request;

class PemilikController extends Controller
{
    // --- BAGIAN WEB VIEW (CRUD) ---

    public function index()
    {
        $pemilik = Pemilik::orderBy('id_pemilik', 'desc')->get();
        return view('pemilik.index', compact('pemilik'));
    }

    public function create()
    {
        return view('pemilik.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemilik' => 'required|string|max:100',
            'no_hp'        => 'required|string|max:15|regex:/^[0-9+\-\s]+$/',
            'email'        => 'nullable|email|max:100',
            'alamat'       => 'nullable|string',
        ], [
            'nama_pemilik.required' => 'Nama pemilik wajib diisi.',
            'no_hp.required'        => 'Nomor HP wajib diisi.',
            'no_hp.regex'           => 'Format nomor HP hanya boleh berisi angka, +, -, atau spasi.',
            'no_hp.max'             => 'Nomor HP maksimal 15 karakter.',
            'email.email'           => 'Format email tidak valid.',
        ]);

        Pemilik::create($validated);

        return redirect()->route('pemilik.index')
                         ->with('success', 'Data pemilik berhasil ditambahkan!');
    }

    public function edit(Pemilik $pemilik)
    {
        return view('pemilik.edit', compact('pemilik'));
    }

    public function update(Request $request, Pemilik $pemilik)
    {
        $validated = $request->validate([
            'nama_pemilik' => 'required|string|max:100',
            'no_hp'        => 'required|string|max:15|regex:/^[0-9+\-\s]+$/',
            'email'        => 'nullable|email|max:100',
            'alamat'       => 'nullable|string',
        ], [
            'nama_pemilik.required' => 'Nama pemilik wajib diisi.',
            'no_hp.required'        => 'Nomor HP wajib diisi.',
            'no_hp.regex'           => 'Format nomor HP hanya boleh berisi angka, +, -, atau spasi.',
            'email.email'           => 'Format email tidak valid.',
        ]);

        $pemilik->update($validated);

        return redirect()->route('pemilik.index')
                         ->with('success', 'Data pemilik berhasil diperbarui!');
    }

    public function destroy(Pemilik $pemilik)
    {
        $pemilik->delete();

        return redirect()->route('pemilik.index')
                         ->with('success', 'Data pemilik berhasil dihapus!');
    }

    // --- BAGIAN REST API (GET ONLY) ---

    public function apiIndex()
    {
        $data = Pemilik::with('hewan')->get();
        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar seluruh pemilik hewan',
            'data'    => $data
        ], 200);
    }

    public function apiShow($id)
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