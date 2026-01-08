<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekRoleAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('pegawai')->user();

        // Cek apakah user role-nya admin
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Akses ditolak: Halaman hanya untuk Admin.');
        }

        return $next($request);
    }
}
