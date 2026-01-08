<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';
    protected $primaryKey = 'id_ruangan';

    protected $fillable = [
        'nama_ruangan',
        'lokasi',
        'kapasitas',
    ];

    // Relasi ruangan ke peminjaman ruangan
    public function peminjamanRuangan()
    {
        return $this->hasMany(PeminjamanRuangan::class, 'id_ruangan', 'id_ruangan');
    }
}
