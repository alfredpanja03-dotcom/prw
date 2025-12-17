<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AturanJadwal extends Model
{
    protected $table = 'aturan_jadwal';
    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'status_hari',
        'jam_masuk',
        'jam_pulang',
        'keterangan'
    ];
}
