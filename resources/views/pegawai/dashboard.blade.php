@extends('layouts.app')
@section('title','Dashboard Pegawai')

@section('content')
<h3 class="fw-bold mb-4">Dashboard Pegawai</h3>

<div class="row g-4">

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Presensi</h5>
                <p class="card-text text-muted">
                    Presensi masuk, istirahat, dan pulang
                </p>
                <a href="/pegawai/presensi" class="btn btn-success">
                    Presensi QR
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Riwayat Presensi</h5>
            <p class="card-text text-muted">
                Lihat data kehadiran kamu
            </p>
            <a href="{{ route('presensi.riwayat') }}" class="btn btn-outline-primary">
                Lihat Data
            </a>
        </div>
    </div>
</div>


    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Pengajuan Izin</h5>
                <p class="card-text text-muted">
                    Ajukan izin atau sakit
                </p>
                <a href="/pegawai/izin" class="btn btn-outline-secondary">
    Ajukan Izin
</a>
            </div>
        </div>
    </div>

</div>
@endsection
