@extends('layouts.app')
@section('title','Presensi QR')

@section('content')
<h3 class="fw-bold mb-4">Presensi QR Code</h3>

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow">
    <div class="card-body text-center">

        <select id="aksi" class="form-select mb-3">
            <option value="masuk">Masuk</option>
            <option value="istirahat">Istirahat</option>
            <option value="pulang">Pulang</option>
        </select>

        <div id="reader" style="width:300px;margin:auto;"></div>
        <div class="mt-3">
    <button type="button"
        class="btn btn-secondary"
        onclick="batalScan()">
        Batal
    </button>
</div>

        <form id="formPresensi" method="POST" action="{{ route('presensi.store') }}">
            @csrf
            <input type="hidden" name="aksi" id="aksiInput">
            <input type="hidden" name="qr_code" id="qrInput">
        </form>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
let qr;

function mulaiScan() {
    qr = new Html5Qrcode("reader");
    qr.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 250 },
        (text) => {
            document.getElementById('qrInput').value = text;
            document.getElementById('aksiInput').value =
                document.getElementById('aksi').value;

            document.getElementById('formPresensi').submit();
            qr.stop();
        }
    );
}

function batalScan() {
    if (qr) {
        qr.stop().then(() => {
            window.location.href = "/pegawai";
        });
    } else {
        window.location.href = "/pegawai";
    }
}

// auto mulai scan saat halaman dibuka
mulaiScan();
</script>

@endsection
