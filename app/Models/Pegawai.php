<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pegawai extends Authenticatable
{
    use Notifiable;

    protected $table = 'pegawai';  

    protected $primaryKey = 'nip_pegawai';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nip_pegawai',
        'nama_pegawai', 
        'jabatan', 
        'role',
        'alamat', 
        'tanggal_lahir', 
        'jenis_kelamin', 
        'email', 
        'password', 
        'no_telepon'
    ];

    protected $hidden = [
        'password',
    ];
}
