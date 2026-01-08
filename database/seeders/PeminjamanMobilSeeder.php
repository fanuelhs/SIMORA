<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PeminjamanMobil;

class PeminjamanMobilSeeder extends Seeder
{
    public function run()
    {
        PeminjamanMobil::create([
            'nip_pegawai' => '197502201996021001',  // Gunakan angka yang sesuai dengan nip_pegawai yang ada
            'id_mobil' => 1,      // Gunakan ID mobil yang sesuai dengan data yang ada
            'tujuan_peminjaman' => 'Kunjungan klien',
            'disetujui_oleh' => '197407271993022003',  // ID pegawai yang menyetujui
            'penanggung_jawab' => '198009142005011007', // Sama dengan disetujui_oleh
            'tanggal_pinjam' => '2025-09-01 09:00:00',  // Menambahkan waktu pada tanggal
            'tanggal_kembali' => '2025-09-03 17:00:00', // Menambahkan waktu pada tanggal
            'status_peminjaman' => 'Dikembalikan',
            'status_persetujuan' => 'Menunggu',
            'jenis_perjalanan' => 'Dalam Kota',  // Bisa 'Dalam Kota' atau 'Luar Kota'
            'lokasi_tujuan' => 'Kantor PT ABC, Jl. Raya No. 10', // Lokasi tujuan bisa ditulis bebas
        ]);
    }
}
