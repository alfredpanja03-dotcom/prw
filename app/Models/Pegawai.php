<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pegawai extends Authenticatable
{
    use HasFactory;

    protected $table = 'pegawai';

    protected $fillable = [
        'nik',
        'qr_code',
        'nama',
        'email',
        'password',
        'role',
        'status_akun',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'tanggal_masuk',
        'status_pegawai',
        'foto'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    // 🔗 RELASI
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'pegawai_id');
    }

    public function izin()
    {
        return $this->hasMany(Izin::class, 'pegawai_id');
    }

    public function penggajian()
    {
        return $this->hasMany(Penggajian::class, 'pegawai_id');
    }
}
