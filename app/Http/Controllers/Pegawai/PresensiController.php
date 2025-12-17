<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Presensi;
use App\Models\Izin;
use Carbon\Carbon;

class PresensiController extends Controller
{
    /**
     * Halaman presensi (scan QR)
     */
    public function index()
    {
        return view('pegawai.presensi.index');
    }

    /**
     * Simpan presensi
     */
    public function store(Request $request)
    {
        $request->validate([
            'aksi'    => 'required|in:masuk,istirahat,pulang',
            'qr_code' => 'required'
        ]);

        /* =========================
         * CEK HARI LIBUR
         * ========================= */
        $hari = Carbon::now()->dayOfWeek; // 0=minggu,6=sabtu
        if ($hari === 0 || $hari === 6) {
            return back()->with('error', 'Hari ini libur, presensi tidak tersedia.');
        }

        $pegawai = auth()->user();
        if (!$pegawai) {
            return back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        /* =========================
         * VALIDASI QR CODE
         * ========================= */
        if ($request->qr_code !== $pegawai->qr_code) {
            return back()->with('error', 'QR Code tidak valid.');
        }

        $tanggal = now()->toDateString();

        /* =========================
         * CEK IZIN / SAKIT
         * ========================= */
        $izin = Izin::where('pegawai_id', $pegawai->id)
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_selesai', '>=', $tanggal)
            ->first();

        if ($izin) {
            Presensi::updateOrCreate(
                [
                    'pegawai_id' => $pegawai->id,
                    'tanggal'    => $tanggal,
                ],
                [
                    'status_kehadiran' => $izin->jenis_izin, // izin / sakit
                    'keterangan'       => 'Presensi otomatis karena izin',
                ]
            );

            return back()->with('success', 'Hari ini Anda izin.');
        }

        /* =========================
         * AMBIL / BUAT PRESENSI HARI INI
         * ========================= */
        $presensi = Presensi::firstOrCreate(
            [
                'pegawai_id' => $pegawai->id,
                'tanggal'    => $tanggal,
            ],
            [
                'status_kehadiran' => 'hadir',
            ]
        );

        /* =========================
         * VALIDASI URUTAN PRESENSI
         * ========================= */
        if ($request->aksi === 'istirahat' && !$presensi->jam_masuk) {
            return back()->with('error', 'Anda belum presensi masuk.');
        }

        if ($request->aksi === 'pulang' && !$presensi->jam_masuk) {
            return back()->with('error', 'Anda belum presensi masuk.');
        }

        if ($request->aksi === 'pulang' && !$presensi->jam_istirahat) {
            return back()->with('error', 'Anda belum presensi istirahat.');
        }

        /* =========================
         * SIMPAN JAM PRESENSI
         * ========================= */
        if ($request->aksi === 'masuk') {

            if ($presensi->jam_masuk) {
                return back()->with('error', 'Presensi masuk sudah dilakukan.');
            }

            $jamMasuk = now()->format('H:i:s');
            $presensi->jam_masuk = $jamMasuk;

            // hitung terlambat otomatis (08:00)
            if ($jamMasuk > '08:00:00') {
                $presensi->status_kehadiran = 'terlambat';
            } else {
                $presensi->status_kehadiran = 'hadir';
            }
        }

        if ($request->aksi === 'istirahat') {

            if ($presensi->jam_istirahat) {
                return back()->with('error', 'Presensi istirahat sudah dilakukan.');
            }

            $presensi->jam_istirahat = now()->format('H:i:s');
        }

        if ($request->aksi === 'pulang') {

            if ($presensi->jam_keluar) {
                return back()->with('error', 'Presensi pulang sudah dilakukan.');
            }

            $presensi->jam_keluar = now()->format('H:i:s');
        }

        $presensi->save();

        return back()->with('success', 'Presensi berhasil dicatat.');
    }

    /**
     * Riwayat presensi pegawai
     */
    public function riwayat()
    {
        $data = Presensi::where('pegawai_id', auth()->user()->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('pegawai.presensi.riwayat', compact('data'));
    }
}
