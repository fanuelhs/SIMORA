<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanMobil extends Model
{
    protected $table = 'peminjaman_mobil';
    protected $primaryKey = 'id_peminjaman_mobil';

    protected $fillable = [
        'nip_pegawai',
        'id_mobil',
        'tujuan_peminjaman',
        'disetujui_oleh',
        'penanggung_jawab',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status_peminjaman',
        'status_persetujuan',
        'alasan_penolakan',
        'jenis_perjalanan',
        'subsidi_bbm',
        'lokasi_tujuan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'datetime', // Menggunakan datetime untuk tanggal dan waktu
        'tanggal_kembali' => 'datetime', // Menggunakan datetime untuk tanggal dan waktu
    ];

    // Relasi ke pegawai yang meminjam
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'nip_pegawai', 'nip_pegawai');
    }

    // Relasi ke mobil yang dipinjam
    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'id_mobil', 'id_mobil');
    }

    // Relasi ke pegawai yang menyetujui
    public function disetujuiOleh()
    {
        return $this->belongsTo(Pegawai::class, 'disetujui_oleh', 'nip_pegawai');
    }

    // Relasi ke penanggung jawab (pegawai)
    public function penanggungJawab()
    {
        return $this->belongsTo(Pegawai::class, 'penanggung_jawab', 'nip_pegawai');
    }
}
