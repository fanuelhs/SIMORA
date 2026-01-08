<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mobil;

class MobilSeeder extends Seeder
{
    public function run()
    {
        Mobil::create([
            'merk' => 'Suzuki',
            'nama' => 'MPV',
            'plat_nomor' => 'S 1511 OP',
        ]);

        Mobil::create([
            'merk' => 'Daihatsu',
            'nama' => 'Terios',
            'plat_nomor' => 'S 1197 OP',
        ]);

        Mobil::create([
            'merk' => 'Toyota',
            'nama' => 'Kijang Innova',
            'plat_nomor' => 'S 1825 OP',
        ]);

        Mobil::create([
            'merk' => 'Toyota',
            'nama' => 'Kijang LGX',
            'plat_nomor' => 'S 1806 OP',
        ]);

        Mobil::create([
            'merk' => 'Isuzu',
            'nama' => 'Panther',
            'plat_nomor' => 'S 1082 WP',
        ]);

        Mobil::create([
            'merk' => 'Mitsubishi',
            'nama' => 'Xpander',
            'plat_nomor' => 'S 1409 OP',
        ]);

        Mobil::create([
            'merk' => 'Toyota',
            'nama' => 'Rush',
            'plat_nomor' => 'S 1207 OP',
        ]);
    }
}
