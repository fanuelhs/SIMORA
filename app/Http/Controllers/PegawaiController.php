<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::all();

        return view('admin.pegawai.pegawai', compact('pegawais'));
    }

    public function create()
    {
        return view('admin.pegawai.tambah_pegawai');
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nip_pegawai' => 'required|numeric|unique:pegawai,nip_pegawai',
            'nama_pegawai' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'role' => 'required|in:user,admin',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'email' => 'required|email|unique:pegawai,email',
            'password' => 'required|string|min:6|confirmed',
            'no_telepon' => 'required|string|max:20',
        ]);

        $validatedData['password'] = bcrypt($validatedData['password']);

        Pegawai::create($validatedData);

        return redirect()->route('pegawai')->with('success', 'Pegawai berhasil ditambahkan.');
    }
     public function edit($id)
    {
        $pegawai = Pegawai::where('nip_pegawai', $id)->first();

        if (!$pegawai) {
            return redirect()->route('pegawai')->with('error', 'Pegawai tidak ditemukan.');
        }

        return view('admin.pegawai.edit_pegawai', compact('pegawai'));
    }

    // Menyimpan perubahan pegawai
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::where('nip_pegawai', $id)->first();

        if (!$pegawai) {
            return redirect()->route('pegawai')->with('error', 'Pegawai tidak ditemukan.');
        }

        $isChangingOwnData = auth()->user()->nip_pegawai == $id;

        $oldNip = $pegawai->nip_pegawai;
        $oldRole = $pegawai->role;
        
        // Validasi input
        $validatedData = $request->validate([
            'nip_pegawai' => 'required|numeric|unique:pegawai,nip_pegawai,' . $pegawai->nip_pegawai . ',nip_pegawai',  // Update dengan pengecualian yang benar
            'nama_pegawai' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'role' => 'required|in:user,admin',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'email' => 'required|email|unique:pegawai,email,' . $pegawai->email . ',email',  // Update dengan pengecualian yang benar
            'no_telepon' => 'required|string|max:20',
        ]);

        // Jika password diubah, hash password baru
        if ($request->password) {
            $validatedData['password'] = bcrypt($request->password);
        } else {
            // Jika tidak diubah, simpan password lama
            unset($validatedData['password']);
        }

        // Update pegawai
        $pegawai->update($validatedData);

        $hasNipChange = $request->nip_pegawai != $oldNip;
        $hasRoleChange = $request->role != $oldRole;
        
        // Jika user mengubah NIP atau role miliknya sendiri, update dulu lalu logout
        if ($isChangingOwnData && ($hasNipChange || $hasRoleChange)) {
            // Logout dan arahkan ke login
            auth()->logout();
            return redirect()->route('login')->with('success', 'Anda telah mengubah data Anda (NIP atau role), silakan login kembali.');
        }

        return redirect()->route('pegawai')->with('success', 'Data pegawai berhasil diperbarui.');
    }
    public function destroy($id)
    {
        // Cari pegawai berdasarkan nip_pegawai
        $pegawai = Pegawai::where('nip_pegawai', $id)->first();

        if (!$pegawai) {
            return redirect()->route('pegawai')->with('error', 'Pegawai tidak ditemukan.');
        }

        // Hapus data pegawai
        $pegawai->delete();

        return redirect()->route('pegawai')->with('success', 'Pegawai berhasil dihapus.');
    }
}
