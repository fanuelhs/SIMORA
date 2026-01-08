<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PeminjamanRuangan;

class PeminjamanRuanganSeeder extends Seeder
{
    public function run()
    {
        PeminjamanRuangan::create([
            'nip_pegawai' => '197201182001121001',  // Gunakan angka yang sesuai dengan nip_pegawai yang ada
            'id_ruangan' => 1,   // Gunakan ID ruangan yang sesuai dengan data yang ada
            'tujuan_peminjaman' => 'Rapat Proyek',
            'disetujui_oleh' => '197407271993022003',  // ID pegawai yang menyetujui
            'penanggung_jawab' => 'Sukirman', // Sama dengan disetujui_oleh
            'tanggal_pinjam' => '2025-09-05 10:00:00',  // Menambahkan waktu pada tanggal
            'tanggal_kembali' => '2025-09-05 15:00:00', // Menambahkan waktu pada tanggal
            'status_peminjaman' => 'Dikembalikan',
            'status_persetujuan' => 'Menunggu',
            'surat_izin' => 'surat_izin_rapat_proyek.pdf', // Nama file PDF yang diunggah
        ]);
    }
}
