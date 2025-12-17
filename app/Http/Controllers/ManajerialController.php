<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;


class ManajerialController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:manajerial']);
    }

    // Tampilkan semua pegawai & QR
    public function index()
    {
        $pegawai = Pegawai::all();
        return view('manajerial.dashboard', compact('pegawai'));
    }

    // Form tambah pegawai
    public function create()
    {
        return view('manajerial.create');
    }

    // Simpan pegawai baru + generate QR otomatis
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:pegawais,nik',
            'nama' => 'required',
            'email' => 'required|email|unique:pegawais,email',
            'password' => 'required|min:6',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
            'tanggal_masuk' => 'nullable|date',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'pegawai';

        // Simpan pegawai dulu
        $pegawai = Pegawai::create($validated);

        // Generate QR code dari NIK + simpan di database
        $qrCode = QrCode::format('png')->size(200)->generate($pegawai->nik);
        $pegawai->qr_code = base64_encode($qrCode); // simpan sebagai string base64
        $pegawai->save();

        return redirect()->route('manajerial.index')->with('success', 'Pegawai berhasil ditambahkan dan QR Code dibuat.');
    }

    // Cetak QR semua pegawai ke PDF
    public function cetakPdf()
    {
        $pegawai = Pegawai::all();
        $pdf = PDF::loadView('manajerial.pdf', compact('pegawai'));
        return $pdf->download('qr_presensi.pdf');
    }
}
