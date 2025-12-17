<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Presensi;
use Carbon\Carbon;

class RekapController extends Controller
{
    public function index()
    {
        $bulan = now()->month;
        $tahun = now()->year;

        $pegawai = Pegawai::with(['presensis' => function ($q) use ($bulan,$tahun) {
            $q->whereMonth('tanggal',$bulan)
              ->whereYear('tanggal',$tahun);
        }])->get();

        $data = [];

        foreach ($pegawai as $p) {

            $totalHariKerja = 22; // contoh
            $hadir = $p->presensis->whereIn('status_kehadiran',['hadir','terlambat'])->count();

            $persen = ($hadir / $totalHariKerja) * 100;

            if ($persen >= 80) $tunjangan = 100;
            elseif ($persen >= 50) $tunjangan = 70;
            else $tunjangan = 50;

            $data[] = [
                'nama' => $p->nama,
                'hadir' => $hadir,
                'persentase' => round($persen,1),
                'tunjangan' => $tunjangan
            ];
        }

        return view('hrd.rekap.index', compact('data'));
    }
}
