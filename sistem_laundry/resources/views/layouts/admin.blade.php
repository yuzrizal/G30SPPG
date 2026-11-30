<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Laundry') - Cucian Sejahtera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-md navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Cucian Sejahtera</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dasbor</a></li>
                @if (Route::has('admin.transaksi.index'))
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.transaksi.index') }}">Transaksi</a></li>
                @endif
                @if (Route::has('admin.pelanggan.index'))
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.pelanggan.index') }}">Pelanggan</a></li>
                @endif
                @if (Route::has('admin.layanan.index'))
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.layanan.index') }}">Layanan</a></li>
                @endif
            </ul>
            <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-light btn-sm">Keluar</button>
            </form>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
