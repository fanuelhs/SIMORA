<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanRuangan extends Model
{
    protected $table = 'peminjaman_ruangan';
    protected $primaryKey = 'id_peminjaman_ruangan';

    protected $fillable = [
        'nip_pegawai',
        'id_ruangan',
        'tujuan_peminjaman',
        'disetujui_oleh',
        'penanggung_jawab', // Menambahkan penanggung_jawab
        'tanggal_pinjam',
        'tanggal_kembali',
        'status_peminjaman',
        'status_persetujuan',
        'alasan_penolakan',
        'surat_izin', // Menambahkan surat_izin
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

    // Relasi ke ruangan yang dipinjam
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'id_ruangan', 'id_ruangan');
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
