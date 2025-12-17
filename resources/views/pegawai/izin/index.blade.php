@extends('layouts.app')
@section('title','Pengajuan Izin')

@section('content')
<h4 class="fw-bold mb-4">Pengajuan Izin</h4>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('izin.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Izin</label>
                <select name="jenis_izin" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="pulang_cepat">Pulang Cepat</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Alasan</label>
                <textarea name="alasan" class="form-control" rows="3"></textarea>
            </div>

            <button class="btn btn-primary">Kirim Pengajuan</button>
            <a href="/pegawai" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
