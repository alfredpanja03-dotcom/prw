<?php

namespace Database\Seeders;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pegawai::create([
            'nik' => 'MNG001',
            'nama' => 'Manajerial',
            'email' => 'manajer@rumputlaut.id',
            'password' => Hash::make('password'),
            'role' => 'manajerial',
            'status_akun' => 'aktif'
        ]);

        Pegawai::create([
            'nik' => 'HRD001',
            'nama' => 'HRD',
            'email' => 'hrd@rumputlaut.id',
            'password' => Hash::make('password'),
            'role' => 'hrd',
            'status_akun' => 'aktif'
        ]);

        Pegawai::create([
            'nik' => 'PGW001',
            'nama' => 'Karyawan',
            'email' => 'pegawai@rumputlaut.id',
            'password' => Hash::make('password'),
            'role' => 'pegawai',
            'status_akun' => 'aktif'
        ]);
    }
}
