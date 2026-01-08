<?php

use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PeminjamanMobilController;
use App\Http\Controllers\PeminjamanRuanganController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\RuanganController;

Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Autentikasi
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard dan Profile
Route::middleware('auth:pegawai')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/beranda', [DashboardController::class, 'dashboard'])->name('beranda');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::get('/ubah_kata_sandi', [DashboardController::class, 'ubahkatasandiform'])->name('tampilan_sandi');
    Route::post('/ubah_kata_sandi', [DashboardController::class, 'ubahkatasandi'])->name('ubah_kata_sandi');
});

// Grup Peminjaman Mobil
Route::prefix('peminjaman_mobil')->middleware('auth:pegawai')->group(function () {
    Route::get('/', [PeminjamanMobilController::class, 'index'])->name('peminjaman_mobil');
    Route::get('/riwayat', [PeminjamanMobilController::class, 'riwayat'])->name('riwayat_peminjaman_mobil');
    Route::get('/formulir', [PeminjamanMobilController::class, 'formulir'])->name('formulir_peminjaman_mobil');
    Route::get('/ketersediaan-mobil', [PeminjamanMobilController::class, 'getAvailableMobils'])->name('mobils.available');
    Route::get('/riwayat_mobil/{id}', [PeminjamanMobilController::class, 'riwayatMobil'])->name('riwayat_mobil');
    Route::post('/store', [PeminjamanMobilController::class, 'store'])->name('peminjaman_mobil.store');
});

// Grup Peminjaman Ruangan
Route::prefix('peminjaman_ruangan')->middleware('auth:pegawai')->group(function () {
    Route::get('/', [PeminjamanRuanganController::class, 'index'])->name('peminjaman_ruangan');
    Route::get('/riwayat', [PeminjamanRuanganController::class, 'riwayat'])->name('riwayat_peminjaman_ruangan');
    Route::get('/formulir', [PeminjamanRuanganController::class, 'formulir'])->name('formulir_peminjaman_ruangan');
    Route::get('/ketersediaan-ruangan', [PeminjamanRuanganController::class, 'getAvailableRuangans'])->name('ruangans.available');
    Route::get('/riwayat_ruangan/{id}', [PeminjamanRuanganController::class, 'riwayatRuangan'])->name('riwayat_ruangan');
    Route::post('/store', [PeminjamanRuanganController::class, 'store'])->name('peminjaman_ruangan.store');
});

Route::middleware(['auth:pegawai', 'admin.only'])->group(function () {
    Route::get('/dashboard_admin', [DashboardController::class, 'admin'])->name('dashboard_admin');

    Route::prefix('peminjaman_mobil')->group(function () {
        Route::get('/admin', [PeminjamanMobilController::class, 'admin'])->name('peminjaman_mobil_admin');
        Route::get('/pengajuan', [PeminjamanMobilController::class, 'pengajuan'])->name('pengajuan_mobil');
        Route::get('/riwayat_pengajuan', [PeminjamanMobilController::class, 'riwayat_pengajuan'])->name('riwayat_pengajuan_mobil');
        Route::get('/pengajuan/{id}', [PeminjamanMobilController::class, 'show'])->name('detail_pengajuan_mobil');
        Route::put('/pengajuan/{id}/approve', [PeminjamanMobilController::class, 'approve'])->name('approve_pengajuan_mobil');
        Route::put('/pengajuan/{id}/reject', [PeminjamanMobilController::class, 'reject'])->name('reject_pengajuan_mobil');
        Route::get('/pengembalian', [PeminjamanMobilController::class, 'pengembalian'])->name('pengembalian_mobil');
        Route::get('/pengembalian/{id}', [PeminjamanMobilController::class, 'detailPengembalian'])->name('detail_pengembalian_mobil');
        Route::put('/pengembalian/{id}/konfirmasi', [PeminjamanMobilController::class, 'konfirmasiPengembalian'])->name('kembalikan_mobil');

        Route::prefix('mobil')->group(function () {
            Route::get('/', [MobilController::class, 'index'])->name('mobil');
            Route::get('/create', [MobilController::class, 'create'])->name('mobil.create');
            Route::post('/store', [MobilController::class, 'store'])->name('mobil.store');
            Route::get('/{id}', [MobilController::class, 'edit'])->name('mobil.edit');
            Route::put('/{id}/edit', [MobilController::class, 'update'])->name('mobil.update');
            Route::delete('delete/{id}', [MobilController::class, 'destroy'])->name('mobil.destroy');
        });
    });

    Route::prefix('peminjaman_ruangan')->group(function () {
        Route::get('/admin', [PeminjamanRuanganController::class, 'admin'])->name('peminjaman_ruangan_admin');
        Route::get('/pengajuan', [PeminjamanRuanganController::class, 'pengajuan'])->name('pengajuan_ruangan');
        Route::get('/riwayat_pengajuan', [PeminjamanRuanganController::class, 'riwayat_pengajuan'])->name('riwayat_pengajuan_ruangan');
        Route::get('/pengajuan/{id}', [PeminjamanRuanganController::class, 'show'])->name('detail_pengajuan_ruangan');
        Route::put('/pengajuan/{id}/approve', [PeminjamanRuanganController::class, 'approve'])->name('approve_pengajuan_ruangan');
        Route::put('/pengajuan/{id}/reject', [PeminjamanRuanganController::class, 'reject'])->name('reject_pengajuan_ruangan');
        Route::get('/pengembalian', [PeminjamanRuanganController::class, 'pengembalian'])->name('pengembalian_ruangan');
        Route::get('/pengembalian/{id}', [PeminjamanRuanganController::class, 'detailPengembalian'])->name('detail_pengembalian_ruangan');
        Route::put('/pengembalian/{id}/konfirmasi', [PeminjamanRuanganController::class, 'konfirmasiPengembalian'])->name('kembalikan_ruangan');
    
        Route::prefix('ruangan')->group(function () {
            Route::get('/', [RuanganController::class, 'index'])->name('ruangan');
            Route::get('/create', [RuanganController::class, 'create'])->name('ruangan.create');
            Route::post('/store', [RuanganController::class, 'store'])->name('ruangan.store');
            Route::get('/{id}/edit', [RuanganController::class, 'edit'])->name('ruangan.edit');
            Route::put('/{id}', [RuanganController::class, 'update'])->name('ruangan.update');
            Route::delete('/{id}', [RuanganController::class, 'destroy'])->name('ruangan.destroy');
        });
    });

    Route::prefix('pegawai')->middleware('auth:pegawai')->group(function () {
        Route::get('/', [PegawaiController::class, 'index'])->name('pegawai');
        Route::get('/create', [PegawaiController::class, 'create'])->name('pegawai.create');
        Route::post('/store', [PegawaiController::class, 'store'])->name('pegawai.store');
        Route::get('/{id}', [PegawaiController::class, 'edit'])->name('pegawai.edit');
        Route::put('/{id}/edit', [PegawaiController::class, 'update'])->name('pegawai.update');
        Route::delete('delete/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
    });
});
