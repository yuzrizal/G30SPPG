@php
    $user    = auth()->user();
    $nama    = $user->name ?? 'Admin';
    $inisial = strtoupper(mb_substr($nama, 0, 1));
    $flashOk  = session('sukses') ?? session('success');
    $flashErr = session('gagal') ?? session('error');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') - Laundry</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--deep:#0c3b5c;--ink:#14283a;--muted:#5d7488;--aqua:#27b5c9;--foam:#eaf7fa;--linen:#f4f8fa;--card:#fff;--line:#dbe8ee;--sun:#f5b83d;--ok:#1f9d6b;--danger:#d6453d}
*{box-sizing:border-box;margin:0}
body{font-family:'Figtree',system-ui,sans-serif;color:var(--ink);background:var(--linen);line-height:1.55}
h1,h2,h3{font-family:'Bricolage Grotesque',sans-serif;letter-spacing:-.02em}
a{color:inherit;text-decoration:none}
:focus-visible{outline:3px solid var(--sun);outline-offset:2px}

/* NAV */
.nav{background:var(--deep);position:sticky;top:0;z-index:5}
.nav-in{max-width:1240px;margin:auto;padding:12px 24px;display:flex;align-items:center;gap:26px}
.brand{display:flex;align-items:center;gap:10px;font:800 1.2rem 'Bricolage Grotesque';color:#fff}
.brand svg{width:32px;height:32px}
.brand em{font:600 .72rem 'Figtree';font-style:normal;background:var(--sun);color:#3a2a00;padding:2px 9px;border-radius:99px}
.links{display:flex;gap:4px;flex:1;overflow-x:auto}
.links a{padding:8px 14px;border-radius:999px;font-weight:500;color:#a9cbdc;white-space:nowrap}
.links a:hover{background:#12486d;color:#fff} .links a.on{background:#fff;color:var(--deep)}
.user{display:flex;align-items:center;gap:10px;font-weight:600;font-size:.95rem;color:#fff}
.avatar{width:36px;height:36px;border-radius:50%;background:var(--sun);color:#3a2a00;display:grid;place-items:center;font-weight:700;flex:none}
.logout-btn{background:transparent;border:1px solid #4d7f9c;color:#fff;padding:6px 12px;border-radius:999px;font:600 .8rem 'Figtree';cursor:pointer}
.logout-btn:hover{background:#12486d}

.wrap{max-width:1240px;margin:auto;padding:24px}

/* HEADER & ACTIONS */
.head{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px}
.head h1{font-size:clamp(1.45rem,2.8vw,2rem);font-weight:800;color:var(--deep)}
.actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}

/* BUTTONS */
.btn{padding:10px 18px;border-radius:999px;font:700 .9rem 'Figtree';border:0;cursor:pointer;display:inline-block}
.btn.pri{background:var(--deep);color:#fff} .btn.pri:hover{background:#12486d}
.btn.sec{background:var(--foam);color:var(--deep);border:1px solid var(--line)} .btn.sec:hover{background:#d9f0f5}
.btn.del{background:#fff;color:var(--danger);border:1px solid #f1c4c1} .btn.del:hover{background:#fff1f0}
.btn.sm{padding:6px 13px;font-size:.82rem}

/* ALERTS */
.notice{margin-bottom:16px;display:flex;gap:12px;align-items:flex-start;padding:13px 18px;border-radius:16px;font-weight:500}
.n-ok{background:#d9f3e7;border:1px solid #a8dec4;color:#136b47}
.n-err{background:#fde9e7;border:1px solid #f3c2be;color:#8f241d}
.n-err ul{padding-left:18px;margin:0}

/* PANEL & TOOLBAR */
.panel{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:22px 26px}
.panel h2{font-size:1.1rem;color:var(--deep);margin:18px 0 12px}
.toolbar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px}
.toolbar input,.toolbar select{padding:9px 14px;border:1px solid var(--line);border-radius:12px;font:inherit;font-size:.92rem;background:#fff;color:var(--ink)}
.toolbar input[type="search"]{flex:1;min-width:200px}

/* TABLE */
.tbl{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:580px}
th{text-align:left;font-weight:600;font-size:.82rem;color:var(--muted);padding:0 10px 12px}
td{padding:13px 10px;border-top:1px solid var(--line);font-size:.93rem;vertical-align:middle}
td.k{font-weight:700;color:var(--deep)}
td.r,th.r{text-align:right;white-space:nowrap}
.sub{display:block;color:var(--muted);font-size:.8rem}
.unpaid{color:var(--danger);font-weight:600}
.aksi{display:flex;gap:8px;justify-content:flex-end;align-items:center;flex-wrap:wrap}
.aksi form{display:inline}

/* BADGES */
.badge{display:inline-block;padding:4px 12px;border-radius:99px;font-size:.8rem;font-weight:700}
.b-gray{background:#eceff2;color:#475666}.b-blue{background:#dcecff;color:#1759a8}.b-aqua{background:#d6f3f7;color:#0d7686}
.b-violet{background:#e8e4fb;color:#4d3fb0}.b-green{background:#d9f3e7;color:var(--ok)}.b-red{background:#fde1df;color:var(--danger)}

/* FORMS & DETAIL */
.panel.form{max-width:640px}
.field{margin-bottom:16px}
.field label{display:block;font-weight:700;font-size:.88rem;color:var(--deep);margin-bottom:6px}
.field input,.field select,.field textarea,.item input,.item select{width:100%;padding:10px 13px;border:1px solid var(--line);border-radius:12px;font:inherit;font-size:.93rem;background:#fff;color:var(--ink)}
.check{display:flex;align-items:center;gap:10px;margin:14px 0 20px;font-weight:600;font-size:.92rem;cursor:pointer}
.check input{width:18px;height:18px;accent-color:var(--deep)}
.item{display:grid;grid-template-columns:2fr 1fr auto auto;gap:10px;align-items:center;padding:12px;border:1px solid var(--line);border-radius:14px;background:var(--linen);margin-bottom:10px}
.item output{font-weight:700;color:var(--deep);min-width:95px;text-align:right}
.total{display:flex;justify-content:space-between;align-items:center;margin:18px 0;padding:14px 18px;background:var(--foam);border-radius:14px;font-weight:800;font-size:1.15rem;color:var(--deep)}
dl.info{display:grid;grid-template-columns:160px 1fr;gap:10px 16px;margin-bottom:20px}
dl.info dt{color:var(--muted);font-size:.9rem}
dl.info dd{font-weight:600;font-size:.94rem}

/* PAGINATION */
.pager{margin-top:18px;font-size:.9rem;color:var(--muted)}
.pager svg{width:18px;height:18px;vertical-align:middle}
.pager nav{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.pager a,.pager span[aria-current="page"] span{display:inline-flex;align-items:center;padding:6px 12px;border-radius:8px;border:1px solid var(--line);background:#fff;margin:0 2px}
.pager span[aria-current="page"] span{background:var(--deep);color:#fff;border-color:var(--deep);font-weight:700}
.pager ul.pagination{list-style:none;padding:0;display:flex;gap:6px;flex-wrap:wrap}

@media (max-width:760px){
 .links{display:none}.user span{display:none}.panel{padding:18px}
 .item{grid-template-columns:1fr}
 dl.info{grid-template-columns:1fr;gap:4px}
}
</style>
@stack('styles')
</head>
<body>

<header class="nav"><div class="nav-in">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#27b5c9"/><circle cx="20" cy="22" r="9.5" fill="#0c3b5c" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
        Laundry <em>Admin</em>
    </a>
    <nav class="links" aria-label="Menu admin">
        <a class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}">Dasbor</a>
        <a class="{{ request()->routeIs('admin.antrean') ? 'on' : '' }}" href="{{ route('admin.antrean') }}">Antrean</a>
        <a class="{{ request()->routeIs('admin.transaksi.*') ? 'on' : '' }}" href="{{ route('admin.transaksi.index') }}">Pesanan</a>
        <a class="{{ request()->routeIs('admin.layanan.*') ? 'on' : '' }}" href="{{ route('admin.layanan.index') }}">Layanan</a>
        <a class="{{ request()->routeIs('admin.pelanggan.*') ? 'on' : '' }}" href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
        <a class="{{ request()->routeIs('admin.stok.*') ? 'on' : '' }}" href="{{ route('admin.stok.index') }}">Stok</a>
        <a class="{{ request()->routeIs('admin.laporan.*') ? 'on' : '' }}" href="{{ route('admin.laporan.index') }}">Laporan</a>
    </nav>
    <div class="user">
        <span>{{ $nama }}</span>
        <div class="avatar">{{ $inisial }}</div>
        @if(Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf
                <button type="submit" class="logout-btn">Keluar</button>
            </form>
        @endif
    </div>
</div></header>

<main class="wrap">
    @if ($flashOk)
        <div class="notice n-ok" role="status"><span aria-hidden="true">✅</span><div>{{ $flashOk }}</div></div>
    @endif
    @if ($flashErr)
        <div class="notice n-err" role="alert"><span aria-hidden="true">⚠️</span><div>{{ $flashErr }}</div></div>
    @endif
    @if ($errors->any())
        <div class="notice n-err" role="alert">
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>

@stack('scripts')
</body>
</html>
