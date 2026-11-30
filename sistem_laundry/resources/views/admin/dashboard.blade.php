{{-- resources/views/admin/dashboard.blade.php --}}
@php
    use Carbon\Carbon;
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $user     = auth()->user();
    $verified = method_exists($user, 'hasVerifiedEmail') ? $user->hasVerifiedEmail() : true;
    $demo     = ! isset($ringkasan);

    /* ---------- Data dari controller; bila kosong pakai data contoh ---------- */
    $ringkasan = $ringkasan ?? [
        'pesanan_hari_ini' => 14, 'pendapatan_hari_ini' => 612000,
        'diproses' => 9, 'belum_bayar' => 3, 'belum_bayar_total' => 148500,
        'pelanggan_total' => 87, 'pelanggan_baru' => 4,
    ];
    $antrean = $antrean ?? [
        ['id'=>1,'kode'=>'LD-0245','pelanggan'=>'Budi Santoso','layanan'=>'Cuci + Setrika','berat'=>4.5,'tahap'=>1,'estimasi'=>'Hari ini, 17.00','total'=>40500,'lunas'=>false],
        ['id'=>2,'kode'=>'LD-0244','pelanggan'=>'Siti Rahma','layanan'=>'Express 6 Jam','berat'=>2.0,'tahap'=>2,'estimasi'=>'Hari ini, 14.00','total'=>30000,'lunas'=>true],
        ['id'=>3,'kode'=>'LD-0241','pelanggan'=>'Andi Wijaya','layanan'=>'Cuci Kering','berat'=>6.0,'tahap'=>3,'estimasi'=>'Besok, 09.00','total'=>36000,'lunas'=>false],
        ['id'=>4,'kode'=>'LD-0238','pelanggan'=>'Dewi Lestari','layanan'=>'Selimut & Bedcover','berat'=>1,'tahap'=>4,'estimasi'=>'Besok, 10.00','total'=>45000,'lunas'=>true],
        ['id'=>5,'kode'=>'LD-0233','pelanggan'=>'Rina Marlina','layanan'=>'Cuci Kering','berat'=>3.0,'tahap'=>5,'estimasi'=>'Siap diambil','total'=>18000,'lunas'=>false],
    ];
    $pesananTerbaru = $pesananTerbaru ?? [
        ['kode'=>'LD-0245','tgl'=>'30 Nov 2026','pelanggan'=>'Budi Santoso','layanan'=>'Cuci + Setrika','total'=>40500,'status'=>'Diterima','lunas'=>false],
        ['kode'=>'LD-0244','tgl'=>'30 Nov 2026','pelanggan'=>'Siti Rahma','layanan'=>'Express 6 Jam','total'=>30000,'status'=>'Dicuci','lunas'=>true],
        ['kode'=>'LD-0243','tgl'=>'29 Nov 2026','pelanggan'=>'Hendra Gunawan','layanan'=>'Sepatu','total'=>35000,'status'=>'Selesai','lunas'=>true],
        ['kode'=>'LD-0242','tgl'=>'29 Nov 2026','pelanggan'=>'Maya Putri','layanan'=>'Cuci + Setrika','total'=>58500,'status'=>'Selesai','lunas'=>true],
        ['kode'=>'LD-0240','tgl'=>'28 Nov 2026','pelanggan'=>'Joko Prasetyo','layanan'=>'Cuci Kering','total'=>24000,'status'=>'Dibatalkan','lunas'=>false],
    ];
    $pendapatan7 = $pendapatan7 ?? [
        ['hari'=>'Rab','nilai'=>420000],['hari'=>'Kam','nilai'=>515000],['hari'=>'Jum','nilai'=>388000],
        ['hari'=>'Sab','nilai'=>702000],['hari'=>'Min','nilai'=>655000],['hari'=>'Sen','nilai'=>478000],['hari'=>'Sel','nilai'=>612000],
    ];
    $daftarLayanan = $daftarLayanan ?? [
        ['nama'=>'Cuci Kering','harga'=>6000,'satuan'=>'kg','aktif'=>true],
        ['nama'=>'Cuci + Setrika','harga'=>9000,'satuan'=>'kg','aktif'=>true],
        ['nama'=>'Express 6 Jam','harga'=>15000,'satuan'=>'kg','aktif'=>true],
        ['nama'=>'Selimut & Bedcover','harga'=>45000,'satuan'=>'pcs','aktif'=>true],
        ['nama'=>'Sepatu','harga'=>35000,'satuan'=>'pasang','aktif'=>false],
    ];
    $jadwal = $jadwal ?? [
        ['jam'=>'09.30','tipe'=>'Jemput','nama'=>'Budi Santoso','alamat'=>'Jl. Diponegoro 21, Salatiga'],
        ['jam'=>'13.00','tipe'=>'Antar','nama'=>'Dewi Lestari','alamat'=>'Jl. Osamaliki 8, Salatiga'],
        ['jam'=>'15.30','tipe'=>'Jemput','nama'=>'Rina Marlina','alamat'=>'Jl. Kemiri Raya 3, Salatiga'],
    ];
    $stok = $stok ?? [
        ['nama'=>'Deterjen cair','sisa'=>12,'min'=>10,'satuan'=>'liter'],
        ['nama'=>'Pelembut','sisa'=>5,'min'=>8,'satuan'=>'liter'],
        ['nama'=>'Pewangi','sisa'=>3,'min'=>5,'satuan'=>'liter'],
        ['nama'=>'Plastik kemasan','sisa'=>140,'min'=>100,'satuan'=>'pcs'],
    ];
    $pelangganBaru = $pelangganBaru ?? [
        ['nama'=>'Fajar Nugroho','email'=>'fajar@mail.com','tgl'=>'30 Nov 2026'],
        ['nama'=>'Lina Anggraini','email'=>'lina@mail.com','tgl'=>'29 Nov 2026'],
        ['nama'=>'Rudi Hartono','email'=>'rudi@mail.com','tgl'=>'28 Nov 2026'],
    ];

    $steps = ['Diterima','Dicuci','Dikeringkan','Disetrika','Siap diambil'];
    $badge = ['Diterima'=>'b-gray','Dicuci'=>'b-blue','Dikeringkan'=>'b-aqua','Disetrika'=>'b-violet','Siap diambil'=>'b-green','Selesai'=>'b-gray','Dibatalkan'=>'b-red'];

    $maxPendapatan = max(1, collect($pendapatan7)->max('nilai'));
    $totalMinggu   = collect($pendapatan7)->sum('nilai');
    $stokMenipis   = collect($stok)->filter(fn ($s) => $s['sisa'] < $s['min'])->count();

    $jam = (int) now()->format('H');
    $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
    $hari = Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $inisial = strtoupper(mb_substr($user->name ?? 'A', 0, 1));

    // Helper link: pakai route bila ada, kalau tidak jatuh ke URL biasa
    $link = fn ($name, $fallback = '#') => Route::has($name) ? route($name) : $fallback;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Dasbor Admin</title>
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

.wrap{max-width:1240px;margin:auto;padding:24px}
.row{display:grid;gap:20px;margin-top:20px}
.r1{grid-template-columns:1.8fr 1fr}

/* HEADER */
.top{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap}
.top .date{font-size:.9rem;color:var(--muted)}
.top h1{font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;color:var(--deep);line-height:1.15}
.btns{display:flex;gap:10px;flex-wrap:wrap}
.btn{padding:10px 18px;border-radius:999px;font:700 .9rem 'Figtree';border:0;cursor:pointer;display:inline-block}
.btn.sun{background:var(--sun);color:#3a2a00} .btn.sun:hover{background:#ffc85a}
.btn.pri{background:var(--deep);color:#fff} .btn.pri:hover{background:#12486d}
.btn.sec{background:var(--foam);color:var(--deep);border:1px solid var(--line)}
.btn.sm{padding:5px 12px;font-size:.8rem}

/* NOTICES */
.notice{margin-top:16px;display:flex;gap:12px;align-items:flex-start;padding:13px 18px;border-radius:16px;font-weight:500}
.n-warn{background:#fff6dc;border:1px solid #f0d28a;color:#6b4a00}
.n-pay{background:#fde9e7;border:1px solid #f3c2be;color:#8f241d}
.n-ok{background:#d9f3e7;border:1px solid #a8dec4;color:#136b47}
.demo{background:#fff6dc;border:1px solid #f0d28a;color:#6b4a00;border-radius:12px;padding:10px 16px;margin-bottom:16px;font-size:.9rem}

/* STATS */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:20px}
.stat{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:18px 20px}
.stat small{color:var(--muted);font-size:.85rem}
.stat strong{display:block;margin:4px 0 2px;font:800 1.7rem 'Bricolage Grotesque';color:var(--deep);line-height:1.15}
.stat span{font-size:.8rem;color:var(--muted)}
.stat.alert strong{color:var(--danger)}

/* PANEL */
.panel{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:22px 26px}
.panel h2{font-size:1.15rem;color:var(--deep)}
.ph{display:flex;justify-content:space-between;align-items:baseline;gap:10px;margin-bottom:16px}
.ph small{color:var(--muted)} .ph a{color:var(--aqua);font-weight:600;font-size:.9rem}
.stack{display:grid;gap:20px;align-content:start}
.empty{padding:18px;background:var(--foam);border-radius:14px;color:var(--muted);font-size:.92rem}

/* ANTREAN */
.order{border:1px solid var(--line);border-radius:18px;padding:16px 18px;background:var(--linen)}
.order+.order{margin-top:12px}
.oh{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:16px}
.oh b{color:var(--deep);font-size:1rem} .oh span{display:block;color:var(--muted);font-size:.85rem}
.oh .eta{text-align:right}
.tracker{list-style:none;padding:0;display:grid;grid-template-columns:repeat(5,1fr);gap:4px}
.tracker li{text-align:center;font-size:.76rem;color:var(--muted);position:relative}
.tracker li::before{content:"";display:block;width:26px;height:26px;margin:0 auto 6px;border-radius:50%;background:#fff;border:2px solid var(--line);position:relative;z-index:1}
.tracker li::after{content:"";position:absolute;top:12px;left:calc(50% + 13px);width:calc(100% - 26px + 4px);height:3px;background:var(--line)}
.tracker li:last-child::after{display:none}
.tracker li.done::before{background:var(--aqua);border-color:var(--aqua)} .tracker li.done::after{background:var(--aqua)}
.tracker li.now::before{border-color:var(--aqua);box-shadow:0 0 0 5px rgba(39,181,201,.25)}
.tracker li.done,.tracker li.now{color:var(--ink);font-weight:600}
.oa{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:14px;padding-top:12px;border-top:1px dashed var(--line)}
.oa form{display:inline}

/* TABLE */
.tbl{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:560px}
th{text-align:left;font-weight:600;font-size:.8rem;color:var(--muted);padding:0 8px 10px}
td{padding:12px 8px;border-top:1px solid var(--line);font-size:.92rem}
td.k{font-weight:700;color:var(--deep)} td.r,th.r{text-align:right}
.sub{display:block;color:var(--muted);font-size:.8rem}
.badge{display:inline-block;padding:3px 11px;border-radius:99px;font-size:.8rem;font-weight:700}
.b-gray{background:#eceff2;color:#475666}.b-blue{background:#dcecff;color:#1759a8}.b-aqua{background:#d6f3f7;color:#0d7686}
.b-violet{background:#e8e4fb;color:#4d3fb0}.b-green{background:#d9f3e7;color:var(--ok)}.b-red{background:#fde1df;color:var(--danger)}
.b-sun{background:#fff0c7;color:#8a5d00}

/* GRAFIK */
.chart{display:grid;grid-template-columns:repeat(7,1fr);gap:10px;align-items:end;height:170px;margin-top:8px}
.col{display:flex;flex-direction:column;justify-content:flex-end;align-items:center;height:100%;gap:6px;font-size:.75rem;color:var(--muted)}
.col i{display:block;width:100%;max-width:44px;background:var(--aqua);border-radius:10px 10px 4px 4px;min-height:6px}
.col.today i{background:var(--sun)}
.col b{color:var(--ink);font-size:.72rem}

/* LAYANAN */
.price{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:11px 0;border-top:1px solid var(--line)}
.price:first-of-type{border-top:0}
.price b{display:block;font-size:.95rem} .price span{color:var(--muted);font-size:.82rem}
.price .amt{text-align:right;font-weight:700;color:var(--deep);white-space:nowrap}
.off{opacity:.5}

/* JADWAL */
.slot{display:grid;grid-template-columns:58px 1fr;gap:12px;padding:11px 0;border-top:1px solid var(--line)}
.slot:first-of-type{border-top:0}
.slot time{font:800 1rem 'Bricolage Grotesque';color:var(--deep)}
.slot b{font-size:.92rem} .slot span{display:block;color:var(--muted);font-size:.82rem}
.tag{display:inline-block;margin-left:6px;font-size:.7rem;font-weight:700;padding:1px 8px;border-radius:99px;background:#d6f3f7;color:#0d7686}

/* STOK */
.stk{padding:10px 0;border-top:1px solid var(--line)}
.stk:first-of-type{border-top:0}
.stk .l{display:flex;justify-content:space-between;font-size:.9rem;font-weight:600}
.stk .l span{color:var(--muted);font-weight:400}
.bar{height:8px;border-radius:99px;background:var(--foam);overflow:hidden;margin-top:6px}
.bar i{display:block;height:100%;background:var(--ok);border-radius:inherit}
.bar i.low{background:var(--danger)}

/* PELANGGAN BARU */
.cust{display:flex;align-items:center;gap:12px;padding:10px 0;border-top:1px solid var(--line)}
.cust:first-of-type{border-top:0}
.cust .av{width:34px;height:34px;border-radius:50%;background:var(--foam);color:var(--deep);display:grid;place-items:center;font-weight:700;flex:none}
.cust b{display:block;font-size:.92rem} .cust span{color:var(--muted);font-size:.8rem}

/* MENU */
.menu a,.menu button{display:block;width:100%;text-align:center;padding:11px;border-radius:10px;font:600 .92rem 'Figtree';cursor:pointer}
.menu a{background:var(--foam);color:var(--deep);border:1px solid var(--line);margin-bottom:10px}.menu a:hover{background:#d9f0f5}
.menu button{background:#fff;color:var(--danger);border:1px solid #f1c4c1}.menu button:hover{background:#fff1f0}

@media (max-width:980px){
 .stats{grid-template-columns:1fr 1fr}.r1{grid-template-columns:1fr}.links{display:none}}
@media (max-width:520px){
 .stats{grid-template-columns:1fr}.user span{display:none}.panel{padding:18px}
 .tracker li{font-size:.68rem}.oh .eta{text-align:left}}
</style>
</head>
<body>

<header class="nav"><div class="nav-in">
    <a href="{{ $link('admin.dashboard', url('/admin/dashboard')) }}" class="brand">
        <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#27b5c9"/><circle cx="20" cy="22" r="9.5" fill="#0c3b5c" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
        Laundry <em>Admin</em>
    </a>
    <nav class="links" aria-label="Menu admin">
        <a class="on" href="{{ $link('admin.dashboard', url('/admin/dashboard')) }}">Dasbor</a>
        <a href="{{ $link('admin.antrean', '#antrean') }}">Antrean</a>
        <a href="{{ $link('admin.transaksi.index', '#pesanan') }}">Pesanan</a>
        <a href="{{ $link('admin.layanan.index', '#layanan') }}">Layanan</a>
        <a href="{{ $link('admin.pelanggan.index', '#pelanggan') }}">Pelanggan</a>
        <a href="{{ $link('admin.stok.index', '#stok') }}">Stok</a>
        <a href="{{ $link('admin.laporan.index', '#laporan') }}">Laporan</a>
    </nav>
    <div class="user"><span>{{ $user->name }}</span><div class="avatar">{{ $inisial }}</div></div>
</div></header>

<main class="wrap">
    @if($demo)
        <div class="demo">Data pada halaman ini masih contoh. Kirim data asli dari DashboardController (ringkasan, antrean, pesananTerbaru, pendapatan7, daftarLayanan, jadwal, stok, pelangganBaru).</div>
    @endif

    @if(session('success') || session('sukses'))
        <div class="notice n-ok" role="status"><span aria-hidden="true">✅</span><div>{{ session('success') ?? session('sukses') }}</div></div>
    @endif
    @if(session('error') || session('gagal'))
        <div class="notice n-pay" role="alert"><span aria-hidden="true">⚠️</span><div>{{ session('error') ?? session('gagal') }}</div></div>
    @endif

    {{-- HEADER --}}
    <section class="top">
        <div>
            <div class="date">{{ $hari }}</div>
            <h1>{{ $salam }}, {{ $user->name }}.</h1>
        </div>
        <div class="btns">
            <a class="btn sun" href="{{ $link('admin.transaksi.create', $link('admin.orders.create')) }}">+ Pesanan baru</a>
            <a class="btn sec" href="{{ $link('admin.pelanggan.create', $link('admin.customers.create')) }}">+ Pelanggan</a>
        </div>
    </section>

    @unless($verified)
        <div class="notice n-warn" role="alert"><span aria-hidden="true">⚠️</span><div>Email akun admin belum terverifikasi.</div></div>
    @endunless
    @if($ringkasan['belum_bayar'] > 0)
        <div class="notice n-pay" role="alert"><span aria-hidden="true">💳</span><div><b>{{ $ringkasan['belum_bayar'] }} pesanan</b> belum dibayar dengan total tagihan <b>{{ $rp($ringkasan['belum_bayar_total']) }}</b>.</div></div>
    @endif

    {{-- STATS --}}
    <section class="stats" aria-label="Ringkasan">
        <div class="stat"><small>Pesanan hari ini</small><strong>{{ $ringkasan['pesanan_hari_ini'] }}</strong><span>Masuk sejak pagi</span></div>
        <div class="stat"><small>Pendapatan hari ini</small><strong>{{ $rp($ringkasan['pendapatan_hari_ini']) }}</strong><span>Pesanan terbayar</span></div>
        <div class="stat"><small>Sedang diproses</small><strong>{{ $ringkasan['diproses'] }}</strong><span>Dalam antrean cuci</span></div>
        @if(count($stok))
            <div class="stat {{ $stokMenipis ? 'alert' : '' }}"><small>Stok menipis</small><strong>{{ $stokMenipis }}</strong><span>{{ $ringkasan['pelanggan_total'] }} pelanggan, {{ $ringkasan['pelanggan_baru'] }} baru</span></div>
        @else
            <div class="stat"><small>Siap diambil</small><strong>{{ $ringkasan['siap_diambil'] ?? 0 }}</strong><span>{{ $ringkasan['pelanggan_total'] }} pelanggan, {{ $ringkasan['pelanggan_baru'] }} baru</span></div>
        @endif
    </section>

    <div class="row r1">
        <div class="stack">
            {{-- ANTREAN --}}
            <section class="panel" id="antrean">
                <div class="ph"><h2>Antrean cucian</h2><a href="{{ $link('admin.antrean', '#antrean') }}">Buka antrean ({{ count($antrean) }})</a></div>
                @forelse($antrean as $o)
                    <div class="order">
                        <div class="oh">
                            <div>
                                @if(Route::has('admin.transaksi.show'))
                                    <a href="{{ route('admin.transaksi.show', $o['id']) }}"><b>{{ $o['kode'] }} · {{ $o['pelanggan'] }}</b></a>
                                @else
                                    <b>{{ $o['kode'] }} · {{ $o['pelanggan'] }}</b>
                                @endif
                                @if(($o['metode'] ?? null) === 'jemput')
                                    <span class="tag" style="display:inline-block;margin-left:6px">Jemput</span>
                                @endif
                                <span>{{ $o['layanan'] }} · {{ rtrim(rtrim(number_format($o['berat'], 1, ',', '.'), '0'), ',') }} {{ $o['satuan'] ?? (str_contains($o['layanan'], 'Selimut') ? 'pcs' : 'kg') }}</span>
                            </div>
                            <div class="eta"><b>{{ $rp($o['total']) }}</b><span>Selesai: {{ $o['estimasi'] }}</span></div>
                        </div>
                        <ol class="tracker">
                            @foreach($steps as $i => $label)
                                <li class="{{ $i + 1 < $o['tahap'] ? 'done' : ($i + 1 == $o['tahap'] ? 'now' : '') }}">{{ $label }}</li>
                            @endforeach
                        </ol>
                        <div class="oa">
                            <span class="badge {{ $o['lunas'] ? 'b-green' : 'b-sun' }}">{{ $o['lunas'] ? 'Lunas' : 'Belum bayar' }}</span>
                            <div class="btns">
                                @if(Route::has('admin.transaksi.show'))
                                    <a class="btn sec sm" href="{{ route('admin.transaksi.show', $o['id']) }}">Detail</a>
                                @endif
                                @if(! empty($o['next_status']) && Route::has('admin.transaksi.status'))
                                    @if($o['next_status'] === 'diambil' && ! $o['lunas'])
                                        <span class="badge b-sun">Menunggu pembayaran pelanggan</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.transaksi.status', $o['id']) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $o['next_status'] }}">
                                            <button class="btn {{ $o['next_status'] === 'diambil' ? 'sun' : 'pri' }} sm" type="submit">{{ $o['next_label'] ?? ('Lanjut: ' . $o['next_status']) }}</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty">Tidak ada cucian dalam antrean.</div>
                @endforelse
            </section>

            {{-- PESANAN TERBARU --}}
            <section class="panel" id="pesanan">
                <div class="ph"><h2>Pesanan terbaru</h2><a href="{{ $link('admin.transaksi.index', $link('admin.orders.index')) }}">Kelola semua</a></div>
                <div class="tbl">
                    <table>
                        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th class="r">Total</th><th>Status</th><th>Bayar</th></tr></thead>
                        <tbody>
                        @forelse($pesananTerbaru as $h)
                            <tr>
                                <td class="k">
                                    @if(isset($h['id']) && Route::has('admin.transaksi.show'))
                                        <a href="{{ route('admin.transaksi.show', $h['id']) }}">{{ $h['kode'] }}</a>
                                    @else
                                        {{ $h['kode'] }}
                                    @endif
                                    <span class="sub">{{ $h['tgl'] }}</span>
                                </td>
                                <td>{{ $h['pelanggan'] }}</td>
                                <td>{{ $h['layanan'] }}</td>
                                <td class="r">{{ $rp($h['total']) }}</td>
                                <td><span class="badge {{ $badge[$h['status']] ?? 'b-gray' }}">{{ $h['status'] }}</span></td>
                                <td><span class="badge {{ $h['lunas'] ? 'b-green' : 'b-sun' }}">{{ $h['lunas'] ? 'Lunas' : 'Belum' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="sub">Belum ada pesanan.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- LAYANAN --}}
            <section class="panel" id="layanan">
                <div class="ph"><h2>Layanan &amp; harga</h2><a href="{{ $link('admin.layanan.index', $link('admin.services.index')) }}">Kelola layanan</a></div>
                @foreach($daftarLayanan as $s)
                    <div class="price {{ $s['aktif'] ? '' : 'off' }}">
                        <div><b>{{ $s['nama'] }}</b><span>{{ $s['aktif'] ? 'Aktif' : 'Nonaktif' }}</span></div>
                        <div class="amt">{{ $rp($s['harga']) }}<span style="display:block;font-weight:400">per {{ $s['satuan'] }}</span></div>
                    </div>
                @endforeach
            </section>
        </div>

        <div class="stack">
            {{-- PENDAPATAN 7 HARI --}}
            <section class="panel" id="laporan">
                <div class="ph"><h2>Pendapatan 7 hari</h2><a href="{{ $link('admin.laporan.index') }}">{{ $rp($totalMinggu) }} · Laporan</a></div>
                <div class="chart" role="img" aria-label="Grafik pendapatan 7 hari terakhir">
                    @foreach($pendapatan7 as $i => $d)
                        <div class="col {{ $loop->last ? 'today' : '' }}">
                            <b>{{ number_format($d['nilai'] / 1000, 0, ',', '.') }}k</b>
                            <i style="height:{{ max(4, round($d['nilai'] / $maxPendapatan * 100)) }}%"></i>
                            {{ $d['hari'] }}
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- JADWAL --}}
            <section class="panel">
                <div class="ph"><h2>Jemput &amp; antar hari ini</h2><small>{{ count($jadwal) }} jadwal</small></div>
                @forelse($jadwal as $j)
                    <div class="slot">
                        <time>{{ $j['jam'] }}</time>
                        <div><b>{{ $j['nama'] }}<span class="tag">{{ $j['tipe'] }}</span></b><span>{{ $j['alamat'] }}</span></div>
                    </div>
                @empty
                    <div class="empty">Tidak ada jadwal jemput atau antar hari ini.</div>
                @endforelse
            </section>

            {{-- STOK --}}
            <section class="panel" id="stok">
                <div class="ph"><h2>Stok bahan</h2><a href="{{ $link('admin.stok.index', $link('admin.inventory.index')) }}">Kelola</a></div>
                @forelse($stok as $s)
                    @php $low = $s['sisa'] < $s['min']; $pct = min(100, round($s['sisa'] / max(1, $s['min'] * 2) * 100)); @endphp
                    <div class="stk">
                        <div class="l">{{ $s['nama'] }}<span>{{ $s['sisa'] }} {{ $s['satuan'] }} @if($low) · menipis @endif</span></div>
                        <div class="bar"><i class="{{ $low ? 'low' : '' }}" style="width:{{ $pct }}%"></i></div>
                    </div>
                @empty
                    <div class="empty">Belum ada data stok bahan.</div>
                @endforelse
            </section>

            {{-- PELANGGAN BARU --}}
            <section class="panel" id="pelanggan">
                <div class="ph"><h2>Pelanggan baru</h2><a href="{{ $link('admin.pelanggan.index', $link('admin.customers.index')) }}">Lihat semua</a></div>
                @forelse($pelangganBaru as $c)
                    <div class="cust">
                        <div class="av">{{ strtoupper(mb_substr($c['nama'], 0, 1)) }}</div>
                        <div><b>{{ $c['nama'] }}</b><span>{{ $c['email'] }} · {{ $c['tgl'] }}</span></div>
                    </div>
                @empty
                    <div class="empty">Belum ada pelanggan baru.</div>
                @endforelse
            </section>

            {{-- MENU --}}
            <section class="panel menu">
                <div class="ph"><h2>Menu cepat</h2></div>
                <a href="{{ $link('admin.antrean') }}">Kelola antrean</a>
                <a href="{{ $link('admin.laporan.index') }}">Laporan keuangan (PDF / Excel)</a>
                <a href="{{ $link('admin.stok.index') }}">Kelola stok bahan</a>
                <a href="{{ $link('admin.transaksi.index', $link('admin.reports.index')) }}">Kelola transaksi</a>
                <a href="{{ $link('admin.layanan.index') }}">Kelola layanan</a>
                <a href="{{ $link('admin.pelanggan.index') }}">Kelola pelanggan</a>
                <a href="{{ Route::has('profile.edit') ? route('profile.edit') : url('/profile') }}">Kelola akun &amp; kata sandi</a>
                @if(Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
                @endif
            </section>
        </div>
    </div>
</main>

</body>
</html>
