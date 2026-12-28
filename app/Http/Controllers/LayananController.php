<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::orderBy('id_layanan')->get();
        return view('admin.layanan.index', compact('layanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'deskripsi'    => 'required|string',
            'harga'        => 'required|numeric|min:1',
        ]);

        $layanan = Layanan::create($request->all());

        return redirect()->route('admin.layanan.index')->with('notifikasi', [
            'title'   => 'Layanan berhasil ditambahkan',
            'message' => '"' . $layanan->nama_layanan . '" telah tampil di website.',
        ]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.layanan.index');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'deskripsi'    => 'required|string',
            'harga'        => 'required|numeric|min:1',
        ]);

        $layanan = Layanan::findOrFail($id);
        $layanan->update($request->all());

        return redirect()->route('admin.layanan.index')->with('notifikasi', [
            'title'   => 'Perubahan berhasil disimpan',
            'message' => '"' . $layanan->nama_layanan . '" telah diperbarui.',
        ]);
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $nama = $layanan->nama_layanan;
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('notifikasi', [
            'title'   => 'Layanan berhasil dihapus',
            'message' => '"' . $nama . '" telah dihapus.',
        ]);
    }
}