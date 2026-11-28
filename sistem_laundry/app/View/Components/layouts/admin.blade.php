<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') - Laundry</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<header class="nav"><div class="nav-in">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#0c3b5c"/><circle cx="20" cy="22" r="9.5" fill="#27b5c9" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
        Laundry
    </a>
    <nav class="links" aria-label="Menu utama">
        @foreach(['dashboard' => ['Dasbor', 'admin.dashboard'], 'transaksi' => ['Transaksi', 'admin.transaksi.index'], 'pelanggan' => ['Pelanggan', 'admin.pelanggan.index'], 'layanan' => ['Layanan', 'admin.layanan.index']] as $key => [$label, $rute])
            <a href="{{ route($rute) }}" class="{{ request()->routeIs("admin.$key*") ? 'on' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>
    <div class="user"><span>{{ auth()->user()->name }}</span><div class="avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div></div>
</div></header>

<main class="wrap">
    @if(session('sukses'))<div class="flash ok" role="status">{{ session('sukses') }}</div>@endif
    @if(session('gagal'))<div class="flash no" role="alert">{{ session('gagal') }}</div>@endif
    @if($errors->any())
        <div class="flash no" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    @yield('content')
</main>
@stack('scripts')
</body>
</html>