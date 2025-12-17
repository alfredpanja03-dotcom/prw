@extends('layouts.app')
@section('title','Rekap Presensi HRD')

@section('content')
<h3 class="fw-bold mb-4">Rekap Presensi & Gaji</h3>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Nama</th>
                    <th>Hadir</th>
                    <th>% Kehadiran</th>
                    <th>Tunjangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $d)
                <tr>
                    <td>{{ $d['nama'] }}</td>
                    <td>{{ $d['hadir'] }}</td>
                    <td>{{ $d['persentase'] }}%</td>
                    <td>{{ $d['tunjangan'] }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
