<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobil';
    protected $primaryKey = 'id_mobil';

    protected $fillable = [
        'merk',
        'nama',
        'plat_nomor',
    ];

    // Relasi mobil ke peminjaman mobil
    public function peminjamanMobil()
    {
        return $this->hasMany(PeminjamanMobil::class, 'id_mobil', 'id_mobil');
    }
}
