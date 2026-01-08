<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    // Menampilkan daftar ruangan
    public function index()
    {
        $ruangans = Ruangan::all();
        return view('admin.ruangan.index_ruangan', compact('ruangans'));
    }

    // Menampilkan form tambah ruangan
    public function create()
    {
        return view('admin.ruangan.tambah_ruangan');
    }

    // Menyimpan ruangan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required|string|max:50',
            'lokasi' => 'nullable|string|max:100',
            'kapasitas' => 'nullable|integer|min:0',
        ]);

        Ruangan::create($request->all());

        return redirect()->route('ruangan')->with('success', 'Ruangan berhasil ditambahkan!');
    }

    // Menampilkan form edit ruangan
    public function edit($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        return view('admin.ruangan.edit_ruangan', compact('ruangan'));
    }

    // Memperbarui ruangan
    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $request->validate([
            'nama_ruangan' => 'required|string|max:50',
            'lokasi' => 'nullable|string|max:100',
            'kapasitas' => 'nullable|integer|min:0',
        ]);

        $ruangan->update($request->all());

        return redirect()->route('ruangan')->with('success', 'Ruangan berhasil diperbarui!');
    }

    // Menghapus ruangan
    public function destroy($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        $ruangan->delete();

        return redirect()->route('ruangan')->with('success', 'Ruangan berhasil dihapus!');
    }
}
