{{-- resources/views/customer/orders/show.blade.php --}}
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $user    = auth()->user();
    $nama    = $user->name ?? 'Pelanggan';
    $inisial = strtoupper(mb_substr($nama, 0, 1));

    $steps = ['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Siap diambil'];

    $statusKey   = strtolower(str_replace('_', ' ', trim((string) ($order->status ?? ''))));
    $statusLabel = \App\Models\Transaksi::STATUS[$order->status] ?? ($statusKey !== '' ? ucfirst($statusKey) : ucfirst((string) $order->status));
    $lunas       = $order->lunas();

    $badgeMap = [
        'diterima'     => 'b-gray',
        'dicuci'       => 'b-blue',
        'dikeringkan'  => 'b-aqua',
        'disetrika'    => 'b-violet',
        'selesai'      => 'b-green',
        'siap diambil' => 'b-green',
        'diambil'      => 'b-gray',
        'dibatalkan'   => 'b-red',
    ];
    $badgeClass = $badgeMap[$statusKey] ?? 'b-gray';

    $tahapMap = [
        'diterima'     => 1,
        'dicuci'       => 2,
        'dikeringkan'  => 3,
        'disetrika'    => 4,
        'selesai'      => 5,
        'siap diambil' => 5,
        'diambil'      => 6,
    ];
    $tahap      = $tahapMap[$statusKey] ?? null;
    $dibatalkan = $statusKey === 'dibatalkan';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail {{ $order->kode }}</title>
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
.nav{background:var(--card);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5}
.nav-in{max-width:1120px;margin:auto;padding:12px 24px;display:flex;align-items:center;gap:26px}
.brand{display:flex;align-items:center;gap:10px;font:800 1.2rem 'Bricolage Grotesque';color:var(--deep)}
.brand svg{width:32px;height:32px}
.links{display:flex;gap:4px;flex:1;overflow-x:auto}
.links a{padding:8px 14px;border-radius:999px;font-weight:500;color:var(--muted);white-space:nowrap}
.links a:hover{background:var(--foam)} .links a.on{background:var(--deep);color:#fff}
.user{display:flex;align-items:center;gap:10px;font-weight:600;font-size:.95rem}
.avatar{width:36px;height:36px;border-radius:50%;background:var(--deep);color:#fff;display:grid;place-items:center;font-weight:700;flex:none}

.wrap{max-width:1120px;margin:auto;padding:24px}
.back{display:inline-flex;align-items:center;gap:8px;color:var(--deep);font-weight:600;font-size:.92rem;padding:7px 14px;border-radius:999px;background:var(--card);border:1px solid var(--line);transition:background .15s ease}
.back:hover{background:var(--foam)}

/* HEADER KARTU PESANAN */
.order-hero{margin-top:16px;background:var(--deep);color:#fff;border-radius:24px;padding:28px 32px;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}
.order-hero .eyebrow{font-size:.85rem;color:#8fbbd0;margin-bottom:4px}
.order-hero h1{font-size:clamp(1.6rem,3vw,2.15rem);font-weight:800;line-height:1.15}
.order-hero .meta{margin-top:6px;color:#bcd8e6;font-size:.92rem}
.hero-right{text-align:right}
.hero-total-lbl{display:block;font-size:.82rem;color:#8fbbd0;margin-top:10px}
.hero-total{font:800 1.55rem 'Bricolage Grotesque';color:#fff}

/* GRID */
.row{display:grid;gap:20px;margin-top:20px}
.r1{grid-template-columns:1.7fr 1fr}
.stack{display:grid;gap:20px;align-content:start}

/* PANEL */
.panel{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:22px 26px}
.panel h2{font-size:1.15rem;color:var(--deep)}
.ph{display:flex;justify-content:space-between;align-items:baseline;gap:10px;margin-bottom:16px}
.ph small{color:var(--muted)}

/* TRACKER */
.tracker{list-style:none;padding:4px 0 0;display:grid;grid-template-columns:repeat(5,1fr);gap:4px}
.tracker li{text-align:center;font-size:.78rem;color:var(--muted);position:relative}
.tracker li::before{content:"";display:block;width:28px;height:28px;margin:0 auto 7px;border-radius:50%;background:#fff;border:2px solid var(--line);position:relative;z-index:1}
.tracker li::after{content:"";position:absolute;top:13px;left:calc(50% + 14px);width:calc(100% - 28px + 4px);height:3px;background:var(--line)}
.tracker li:last-child::after{display:none}
.tracker li.done::before{background:var(--aqua);border-color:var(--aqua)}
.tracker li.done::after{background:var(--aqua)}
.tracker li.now::before{border-color:var(--aqua);box-shadow:0 0 0 5px rgba(39,181,201,.25)}
.tracker li.done,.tracker li.now{color:var(--ink);font-weight:600}

/* NOTICE */
.notice{display:flex;gap:12px;align-items:flex-start;padding:13px 18px;border-radius:16px;font-weight:500}
.n-cancel{background:#fde9e7;border:1px solid #f3c2be;color:#8f241d}

/* BADGE */
.badge{display:inline-block;padding:4px 12px;border-radius:99px;font-size:.82rem;font-weight:700}
.b-gray{background:#eceff2;color:#475666}.b-blue{background:#dcecff;color:#1759a8}.b-aqua{background:#d6f3f7;color:#0d7686}
.b-violet{background:#e8e4fb;color:#4d3fb0}.b-green{background:#d9f3e7;color:var(--ok)}.b-red{background:#fde1df;color:var(--danger)}

/* TABLE */
.tbl{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:540px}
th{text-align:left;font-weight:600;font-size:.8rem;color:var(--muted);padding:0 10px 10px}
td{padding:13px 10px;border-top:1px solid var(--line);font-size:.92rem;vertical-align:top}
td.k{font-weight:700;color:var(--deep)}
td.r,th.r{text-align:right;white-space:nowrap}
tfoot td{border-top:2px solid var(--line);background:var(--foam);font-weight:700;color:var(--deep);font-size:1rem}
tfoot td:first-child{border-radius:0 0 0 12px}
tfoot td:last-child{border-radius:0 0 12px 0}
.sub{color:var(--muted)}

/* DEFINITION LIST (INFO PESANAN) */
dl.rows div{display:grid;grid-template-columns:120px 1fr;gap:10px;padding:11px 0;border-top:1px solid var(--line);font-size:.92rem}
dl.rows div:first-child{border-top:0;padding-top:2px}
dl.rows dt{color:var(--muted)}
dl.rows dd{font-weight:600;word-break:break-word;color:var(--ink)}
.tag{display:inline-block;font-size:.78rem;font-weight:700;padding:3px 10px;border-radius:99px;background:#d6f3f7;color:#0d7686}

/* MENU AKSI */
.btn{padding:11px 18px;border-radius:10px;font:600 .92rem 'Figtree';border:0;cursor:pointer;display:block;width:100%;text-align:center}
.btn.sun{background:var(--sun);color:#3a2a00;font-weight:700;margin-bottom:10px} .btn.sun:hover{background:#ffc85a}
.btn.pri{background:var(--deep);color:#fff} .btn.pri:hover{background:#092f4a}
.btn.sec{background:var(--foam);color:var(--deep);border:1px solid var(--line);margin-top:10px} .btn.sec:hover{background:#d9f0f5}

@media (max-width:900px){
 .r1{grid-template-columns:1fr}.links{display:none}
 .hero-right{text-align:left}
}
@media (max-width:520px){
 .user span{display:none}.panel{padding:18px}.order-hero{padding:22px 20px}
 .tracker li{font-size:.68rem}
 dl.rows div{grid-template-columns:100px 1fr}
}
</style>
</head>
<body>

<header class="nav"><div class="nav-in">
    <a href="{{ route('customer.dashboard') }}" class="brand">
        <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#0c3b5c"/><circle cx="20" cy="22" r="9.5" fill="#27b5c9" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
        Laundry
    </a>
    <nav class="links" aria-label="Menu utama">
        <a href="{{ route('customer.dashboard') }}">Dasbor</a>
        <a href="{{ route('customer.orders.create') }}">Pilih layanan</a>
        <a class="on" href="{{ route('customer.orders.index') }}">Pesanan saya</a>
        <a href="{{ route('customer.dashboard') }}#harga">Layanan &amp; harga</a>
        <a href="{{ route('customer.dashboard') }}#riwayat">Riwayat</a>
    </nav>
    <div class="user"><span>{{ $nama }}</span><div class="avatar">{{ $inisial }}</div></div>
</div></header>

<main class="wrap">
    <a href="{{ route('customer.orders.index') }}" class="back">&larr; Pesanan saya</a>

    {{-- HEADER PESANAN --}}
    <section class="order-hero">
        <div>
            <div class="eyebrow">Detail Pesanan</div>
            <h1>{{ $order->kode }}</h1>
            <p class="meta">
                Metode: {{ $order->metode === 'jemput' ? 'Dijemput' : 'Antar sendiri' }}
                · Estimasi selesai: {{ optional($order->estimasi_selesai)->format('d M Y H:i') ?? '-' }}
            </p>
        </div>
        <div class="hero-right">
            <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
            <span class="hero-total-lbl">Total pembayaran</span>
            <div class="hero-total">{{ $rp($order->total) }}</div>
        </div>
    </section>

    <div class="row r1">
        <div class="stack">
            {{-- PROGRES CUCIAN --}}
            <section class="panel">
                <div class="ph">
                    <h2>Status pengerjaan</h2>
                    <small>{{ $statusLabel }}</small>
                </div>
                @if($dibatalkan)
                    <div class="notice n-cancel" role="alert">
                        <span aria-hidden="true">✕</span>
                        <div>Pesanan ini telah dibatalkan.</div>
                    </div>
                @elseif($tahap)
                    <ol class="tracker">
                        @foreach($steps as $i => $label)
                            <li class="{{ $i + 1 < $tahap ? 'done' : ($i + 1 == $tahap ? 'now' : '') }}">{{ $label }}</li>
                        @endforeach
                    </ol>
                @else
                    <p class="sub">Status saat ini: <b>{{ $statusLabel }}</b></p>
                @endif
            </section>

            {{-- RINCIAN ITEM LAYANAN --}}
            <section class="panel">
                <div class="ph">
                    <h2>Rincian layanan</h2>
                    <small>{{ count($order->detail) }} item</small>
                </div>
                <div class="tbl">
                    <table>
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th>Jumlah</th>
                                <th>Bahan</th>
                                <th>Keterangan</th>
                                <th class="r">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->detail as $d)
                                <tr>
                                    <td class="k">{{ $d->layanan->nama }}</td>
                                    <td>{{ rtrim(rtrim(number_format($d->jumlah, 2, ',', '.'), '0'), ',') }} {{ $d->layanan->satuan }}</td>
                                    <td>{{ $d->bahan ?? '-' }}</td>
                                    <td>{{ $d->keterangan ?? '-' }}</td>
                                    <td class="r">{{ $rp($d->subtotal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="r">Total</td>
                                <td class="r">{{ $rp($order->total) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </div>

        <div class="stack">
            {{-- INFORMASI PESANAN --}}
            <section class="panel">
                <div class="ph"><h2>Informasi pesanan</h2></div>
                <dl class="rows">
                    <div>
                        <dt>Status</dt>
                        <dd><span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span></dd>
                    </div>
                    <div>
                        <dt>Pembayaran</dt>
                        <dd>
                            @if($lunas)
                                <span class="badge b-green">Lunas</span>
                                <span style="display:block;font-size:.8rem;color:var(--muted);font-weight:400;margin-top:4px">{{ $order->dibayar_pada->locale('id')->translatedFormat('d M Y, H.i') }}</span>
                            @else
                                <span class="badge b-red">Belum dibayar</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt>Metode</dt>
                        <dd><span class="tag">{{ $order->metode === 'jemput' ? 'Dijemput' : 'Antar sendiri' }}</span></dd>
                    </div>
                    @if($order->metode === 'jemput')
                        <div>
                            <dt>Alamat</dt>
                            <dd>{{ $order->alamat_jemput ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt>Jadwal</dt>
                            <dd>{{ optional($order->jadwal_jemput)->format('d M Y H:i') ?? '-' }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt>Estimasi selesai</dt>
                        <dd>{{ optional($order->estimasi_selesai)->format('d M Y H:i') ?? '-' }}</dd>
                    </div>
                    @if($order->catatan)
                        <div>
                            <dt>Catatan</dt>
                            <dd>{{ $order->catatan }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            {{-- NAVIGASI CEPAT --}}
            <section class="panel">
                <div class="ph"><h2>Aksi &amp; navigasi</h2></div>
                @if($order->status === 'selesai' && ! $lunas)
                    <form method="POST" action="{{ route('customer.orders.bayar', $order) }}" onsubmit="return confirm('Bayar pesanan {{ $order->kode }} sebesar {{ $rp($order->total) }}?')">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn sun">Bayar sekarang ({{ $rp($order->total) }})</button>
                    </form>
                @endif
                @if($lunas)
                    <a href="{{ route('customer.orders.nota', $order) }}" class="btn sun">Print / Simpan PDF Nota</a>
                @endif
                <a href="{{ route('customer.orders.index') }}" class="btn pri">Kembali ke Pesanan Saya</a>
                <a href="{{ route('customer.dashboard') }}" class="btn sec">Kembali ke Dasbor</a>
            </section>
        </div>
    </div>
</main>

</body>
</html>
