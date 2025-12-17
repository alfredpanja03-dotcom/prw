@extends('layouts.app')
@section('title','Riwayat Presensi')

@section('content')
<h3 class="fw-bold mb-4">Riwayat Presensi</h3>
<a href="{{ url('/pegawai') }}" class="btn btn-secondary mb-3">
    ← Kembali ke Dashboard
</a>
<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Tanggal</th>
                    <th>Masuk</th>
                    <th>Istirahat</th>
                    <th>Pulang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    <td>{{ $row->tanggal }}</td>
                    <td>{{ $row->jam_masuk ?? '-' }}</td>
                    <td>{{ $row->jam_istirahat ?? '-' }}</td>
                    <td>{{ $row->jam_keluar ?? '-' }}</td>
                    <td class="text-capitalize">{{ $row->status_kehadiran }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
