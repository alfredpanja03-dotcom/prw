<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Izin;

class IzinController extends Controller
{
    /**
     * Form pengajuan izin
     */
    public function index()
    {
        return view('pegawai.izin.index');
    }

    /**
     * Simpan pengajuan izin
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_izin'      => 'required',
            'alasan'          => 'nullable|string'
        ]);

        Izin::create([
            'pegawai_id'      => auth()->user()->id,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jenis_izin'      => $request->jenis_izin,
            'alasan'          => $request->alasan,
            'status'          => 'menunggu'
        ]);

        return redirect('/pegawai/izin')
            ->with('success', 'Pengajuan izin berhasil dikirim.');
    }
}

