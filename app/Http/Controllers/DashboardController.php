<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Ruangan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        return view('user/dashboard');
    }

    public function admin()
    {
        return view('admin/dashboard');
    }

    public function dashboard()
    {
        $role = Auth::guard('pegawai')->user()->role;
            if ($role === 'admin') {
                return redirect()->route('dashboard_admin');
            } else {
                return redirect()->route('dashboard');
            }
    }
    public function profile()
    {
        $pegawai = auth()->user(); // jika pakai Auth
        return view('profile', compact('pegawai'));
    }
    public function ubahKataSandiForm()
    {
        return view('ubah_kata_sandi');
    }

    // Proses ubah kata sandi tanpa cek password lama
    public function ubahKataSandi(Request $request)
    {
        $pegawai = Auth::guard('pegawai')->user();

        // Validasi input password baru dan konfirmasi password
        $request->validate([
            'password' => ['required', 'min:6'],
            'password_confirmation' => ['required', 'same:password'],
        ]);


        // Update password baru
        $pegawai->password = Hash::make($request->password);
        $pegawai->save();

        return redirect()->route('profile')->with('success', 'Password berhasil diubah');
    }
}
