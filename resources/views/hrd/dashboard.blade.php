@extends('layouts.app')
@section('title','Dashboard HRD')

@section('content')
<h3 class="fw-bold mb-4">Dashboard HRD</h3>

<div class="row g-4">

    <!-- Rekap Kehadiran -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Rekap Presensi</h5>
                <p class="text-muted small">
                    Monitoring kehadiran seluruh karyawan
                </p>
                <button class="btn btn-primary w-100" disabled>
                    Lihat Rekap
                </button>
            </div>
        </div>
    </div>

    <!-- Bonus & Gaji -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Bonus & Tunjangan</h5>
                <p class="text-muted small">
                    Perhitungan tunjangan otomatis
                </p>
                <ul class="small mb-3">
                    <li>>= 80% → 100% Tunjangan</li>
                    <li>50%–79% → 70% Tunjangan</li>
                    <li>< 50% → 50% Tunjangan</li>
                </ul>
                <button class="btn btn-success w-100" disabled>
                    Lihat Gaji
                </button>
            </div>
        </div>
    </div>

    <!-- Laporan -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Laporan</h5>
                <p class="text-muted small">
                    Cetak laporan kehadiran & gaji
                </p>
                <button class="btn btn-outline-secondary w-100" disabled>
                    Cetak Laporan
                </button>
            </div>
        </div>
    </div>

</div>

<hr class="my-5">

<h5 class="fw-bold mb-3">Ringkasan Bulan Ini</h5>

<div class="row g-4">
    <div class="col-md-3">
        <div class="alert alert-primary text-center">
            <strong>25</strong><br>Karyawan Aktif
        </div>
    </div>
    <div class="col-md-3">
        <div class="alert alert-success text-center">
            <strong>82%</strong><br>Rata-rata Kehadiran
        </div>
    </div>
    <div class="col-md-3">
        <div class="alert alert-warning text-center">
            <strong>5</strong><br>Izin Menunggu
        </div>
    </div>
    <div class="col-md-3">
        <div class="alert alert-info text-center">
            <strong>20</strong><br>Laporan Dicetak
        </div>
    </div>
</div>
@endsection
