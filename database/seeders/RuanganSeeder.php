<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ruangan;

class RuanganSeeder extends Seeder
{
    public function run()
    {
        Ruangan::create([
            'nama_ruangan' => 'Aula Besut',
            'lokasi' => 'Aula Diskominfo',
            'kapasitas' => 30,
        ]);

        Ruangan::create([
            'nama_ruangan' => 'Ruang Rapat Sekretariat',
            'lokasi' => 'Kantor Sekretariat Diskominfo',
            'kapasitas' => 10,
        ]);

        Ruangan::create([
            'nama_ruangan' => 'Ruang Rapat HKP',
            'lokasi' => 'Kantor Hubungan Masyarakat dan Komunikasi Publik Diskominfo',
            'kapasitas' => 9,
        ]);

        Ruangan::create([
            'nama_ruangan' => 'Ruang Rapat APTIKA',
            'lokasi' => 'Kantor Aplikasi dan Informatika Diskominfo',
            'kapasitas' => 9,
        ]);

        Ruangan::create([
            'nama_ruangan' => 'JCC Room',
            'lokasi' => 'Kantor Jombang Command Center (JCC) Pemerintah Kabupaten Jombang',
            'kapasitas' => 9,
        ]);
    }
}
