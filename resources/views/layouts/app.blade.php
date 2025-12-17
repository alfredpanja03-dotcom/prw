<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Presensi QR Code')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Perusahaan Rumput Laut Sejahtera</a>

        @auth
        <div class="d-flex align-items-center gap-3 text-white">
            <span class="small">
                {{ auth()->user()->nama }} ({{ strtoupper(auth()->user()->role) }})
            </span>

            <form action="/logout" method="POST" class="m-0">
                @csrf
                <button class="btn btn-sm btn-danger">
                    Logout
                </button>
            </form>
        </div>
        @endauth
    </div>
</nav>

<!-- CONTENT -->
<div class="container my-5">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
