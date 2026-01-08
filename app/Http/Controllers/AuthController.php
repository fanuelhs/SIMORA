<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'nip_pegawai' => 'required',
            'password' => 'required'
        ]);

        // Ambil data input
        $credentials = $request->only('nip_pegawai', 'password');

        // Coba login pakai guard 'pegawai'
        if (Auth::guard('pegawai')->attempt($credentials)) {
            $request->session()->regenerate();
            
            // Setelah login berhasil, cek role pengguna dan arahkan ke dashboard yang sesuai
            $role = Auth::guard('pegawai')->user()->role;
            if ($role === 'admin') {
                return redirect()->route('dashboard_admin');
            } else {
                return redirect()->route('dashboard');
            }
        }

        // Gagal login
        return back()->withErrors([
            'nip_pegawai' => 'Maaf, NIP atau sandi salah.',
        ]);
    }
    public function logout(Request $request)
    {
        Auth::guard('pegawai')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Berhasil logout.');
    }

}
