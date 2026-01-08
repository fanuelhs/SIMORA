<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    // Menampilkan daftar mobil
    public function index()
    {
        $mobils = Mobil::all();
        return view('admin.mobil.index_mobil', compact('mobils'));
    }

    // Menampilkan form tambah mobil
    public function create()
    {
        return view('admin.mobil.tambah_mobil');
    }

    // Menyimpan data mobil baru
    public function store(Request $request)
    {
        $request->validate([
            'merk' => 'required|string|max:50',
            'nama' => 'nullable|string|max:50',
            'plat_nomor' => 'required|string|max:20|unique:mobil,plat_nomor',
        ]);

        Mobil::create($request->all());

        return redirect()->route('mobil')->with('success', 'Mobil berhasil ditambahkan!');
    }

    // Menampilkan form edit mobil
    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);
        return view('admin.mobil.edit_mobil', compact('mobil'));
    }

    // Memperbarui data mobil
    public function update(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $request->validate([
            'merk' => 'required|string|max:50',
            'nama' => 'nullable|string|max:50',
            'plat_nomor' => 'required|string|max:20|unique:mobil,plat_nomor,' . $mobil->id_mobil . ',id_mobil',
        ]);

        $mobil->update($request->all());

        return redirect()->route('mobil')->with('success', 'Data mobil berhasil diperbarui!');
    }

    // Menghapus data mobil
    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);
        $mobil->delete();

        return redirect()->route('mobil')->with('success', 'Mobil berhasil dihapus!');
    }
}
