@extends('layouts.app')
@section('title','Dashboard Presensi Manajerial')

@section('content')
<div class="container-fluid">

    <!-- HEADER DASHBOARD -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Manajerial</h3>
        <small class="text-muted">Diagram kehadiran, jadwal kerja, presensi & izin pegawai</small>
    </div>

    <!-- STATISTIK & DIAGRAM (PLACEHOLDER) -->
    <div class="row g-4 mb-5">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Diagram Kehadiran Bulanan</h6>
                    <div class="border rounded d-flex align-items-center justify-content-center" style="height:260px">
                        <span class="text-muted">(Diagram Chart Kehadiran per Bulan)</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Ringkasan Bulan Ini</h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total Pegawai</span><strong>30</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Hadir</span><strong class="text-success">24</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Izin</span><strong class="text-warning">3</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Alpha</span><strong class="text-danger">3</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- JADWAL KERJA & QR PRESENSI -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold">Jadwal Kerja & QR Presensi Bulanan</h5>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" disabled>Buat Jadwal</button>
                    <button class="btn btn-outline-secondary" disabled>Perbarui Jadwal</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Status</th>
                            <th>Jam Masuk</th>
                            <th>Istirahat</th>
                            <th>Masuk Istirahat</th>
                            <th>Pulang</th>
                            <th>Toleransi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center">
                            <td>01</td><td>Senin</td><td><span class="badge bg-success">Kerja</span></td>
                            <td>08:00</td><td>12:00</td><td>13:00</td><td>16:00</td><td>10 Menit</td>
                        </tr>
                        <tr class="text-center table-secondary">
                            <td>02</td><td>Sabtu</td><td><span class="badge bg-danger">Libur</span></td>
                            <td colspan="5">-</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info mt-3">
                QR Code presensi akan otomatis berlaku selama 1 bulan sesuai jadwal kerja yang ditetapkan.
            </div>
        </div>
    </div>

    <!-- KELOLA PRESENSI -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold">Kelola Presensi Pegawai</h5>
                <div class="d-flex gap-2">
                    <select class="form-select" disabled>
                        <option>Filter Bulan</option>
                    </select>
                    <select class="form-select" disabled>
                        <option>Filter Pegawai</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center">
                            <td>Andi</td><td>01-10-2025</td><td>08:05</td><td>16:00</td>
                            <td><span class="badge bg-warning">Terlambat</span></td>
                            <td><button class="btn btn-sm btn-outline-primary" disabled>Edit</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- KELOLA IZIN -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Kelola Izin Pegawai</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Jenis Izin</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center">
                            <td>Siti</td><td>05-10-2025</td><td>Sakit</td><td>Demam</td>
                            <td><span class="badge bg-secondary">Pending</span></td>
                            <td>
                                <button class="btn btn-sm btn-success" disabled>Setujui</button>
                                <button class="btn btn-sm btn-danger" disabled>Tolak</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
