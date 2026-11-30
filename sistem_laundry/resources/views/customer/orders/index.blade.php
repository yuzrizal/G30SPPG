{{-- resources/views/customer/orders/index.blade.php --}}
@php
    use Carbon\Carbon;

    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $user    = auth()->user();
    $nama    = $user->name ?? 'Pelanggan';
    $inisial = strtoupper(mb_substr($nama, 0, 1));
    $hari    = Carbon::now()->locale('id')->translatedFormat('l, d F Y');

    $badge = [
        'diterima'     => 'b-gray',
        'dicuci'       => 'b-blue',
        'dikeringkan'  => 'b-aqua',
        'disetrika'    => 'b-violet',
        'siap diambil' => 'b-green',
        'selesai'      => 'b-gray',
        'dibatalkan'   => 'b-red',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pesanan Saya</title>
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

/* HERO */
.hero{position:relative;overflow:hidden;background:var(--deep);color:#fff;border-radius:28px;padding:34px 40px;display:grid;grid-template-columns:1fr 180px;gap:28px;align-items:center}
.hero .date{font-size:.9rem;color:#8fbbd0;margin-bottom:8px}
.hero h1{font-size:clamp(1.7rem,3.2vw,2.35rem);font-weight:800;line-height:1.1}
.hero p{margin-top:8px;color:#bcd8e6;max-width:50ch}
.btns{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
.btn{padding:11px 20px;border-radius:999px;font:700 .92rem 'Figtree';border:0;cursor:pointer;display:inline-block}
.btn.sun{background:var(--sun);color:#3a2a00} .btn.sun:hover{background:#ffc85a}
.btn.ghost{background:transparent;color:#fff;border:1px solid #4d7f9c} .btn.ghost:hover{background:#12486d}

.porthole{position:relative;width:160px;height:160px;margin-inline:auto;border-radius:50%;background:#0a2f4a;border:10px solid #d5e6ee;box-shadow:inset 0 0 0 6px #8fb6c8,0 14px 30px rgba(0,0,0,.35);overflow:hidden}
.water{position:absolute;left:-50%;width:200%;height:200%;top:48%;background:rgba(39,181,201,.55);border-radius:42%;animation:spin 7s linear infinite}
.water.b{top:54%;background:rgba(39,181,201,.35);animation-duration:11s}
.bubble{position:absolute;bottom:-14px;border-radius:50%;background:rgba(255,255,255,.55);animation:rise 5s ease-in infinite}
.bubble:nth-child(3){left:28%;width:12px;height:12px}.bubble:nth-child(4){left:55%;width:9px;height:9px;animation-delay:1.6s}.bubble:nth-child(5){left:72%;width:15px;height:15px;animation-delay:3s}
@keyframes spin{to{transform:rotate(360deg)}}@keyframes rise{to{transform:translateY(-200px);opacity:0}}
@media (prefers-reduced-motion:reduce){.water,.bubble{animation:none}}

/* NOTICE */
.notice{margin-top:18px;display:flex;gap:12px;align-items:center;padding:13px 18px;border-radius:16px;font-weight:600;font-size:.94rem}
.n-ok{background:#d9f3e7;border:1px solid #a8dfc5;color:#145c3f}
.n-err{background:#fde9e7;border:1px solid #f3c2be;color:#8f241d}

/* PANEL & TABLE */
.panel{margin-top:20px;background:var(--card);border:1px solid var(--line);border-radius:24px;padding:24px 26px}
.panel h2{font-size:1.2rem;color:var(--deep)}
.ph{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
.ph small{color:var(--muted)}

.tbl{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:620px}
th{text-align:left;font-weight:600;font-size:.82rem;color:var(--muted);padding:0 10px 12px}
td{padding:14px 10px;border-top:1px solid var(--line);font-size:.94rem;vertical-align:middle}
td.k{font-weight:700;color:var(--deep)}
td.r,th.r{text-align:right;white-space:nowrap}
th.c,td.c{text-align:right}

/* BADGE */
.badge{display:inline-block;padding:4px 12px;border-radius:99px;font-size:.8rem;font-weight:700}
.b-gray{background:#eceff2;color:#475666}.b-blue{background:#dcecff;color:#1759a8}.b-aqua{background:#d6f3f7;color:#0d7686}
.b-violet{background:#e8e4fb;color:#4d3fb0}.b-green{background:#d9f3e7;color:var(--ok)}.b-red{background:#fde1df;color:var(--danger)}

/* AKSI TOMBOL */
.acts{display:inline-flex;gap:8px;align-items:center;flex-wrap:wrap;justify-content:flex-end}
.act{padding:7px 14px;border-radius:999px;font:600 .82rem 'Figtree';border:1px solid var(--line);background:var(--foam);color:var(--deep);cursor:pointer;display:inline-block;transition:background .15s ease}
.act:hover{background:#d9f0f5}
.act.pri{background:var(--deep);border-color:var(--deep);color:#fff}
.act.pri:hover{background:#092f4a}
.act.pay{background:var(--sun);border-color:var(--sun);color:#3a2a00;font-weight:700}
.act.pay:hover{background:#ffc85a}
.act.del{background:#fff;border-color:#f1c4c1;color:var(--danger)}
.act.del:hover{background:#fff1f0}

.empty{padding:24px;background:var(--foam);border-radius:16px;text-align:center;color:var(--muted)}
.empty p{margin-bottom:14px}

/* PAGINATION */
.pager{margin-top:18px;font-size:.9rem;color:var(--muted)}
.pager svg{width:18px;height:18px;vertical-align:middle}
.pager nav{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.pager a,.pager span[aria-current="page"] span{display:inline-flex;align-items:center;padding:6px 12px;border-radius:8px;border:1px solid var(--line);background:#fff;margin:0 2px}
.pager span[aria-current="page"] span{background:var(--deep);color:#fff;border-color:var(--deep);font-weight:700}
.pager ul.pagination{list-style:none;padding:0;display:flex;gap:6px;flex-wrap:wrap}

@media (max-width:900px){
 .hero{grid-template-columns:1fr;padding:28px 24px}.porthole{order:-1;width:120px;height:120px;border-width:8px;margin:0}
 .links{display:none}
}
@media (max-width:520px){
 .user span{display:none}.panel{padding:18px}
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
    <section class="hero">
        <div>
            <div class="date">{{ $hari }}</div>
            <h1>Pesanan Saya</h1>
            <p>Pantau seluruh pesanan laundry Anda, lihat detail pengerjaan, atau ubah pesanan sebelum diproses.</p>
            <div class="btns">
                <a class="btn sun" href="{{ route('customer.orders.create') }}">+ Pesanan baru</a>
                <a class="btn ghost" href="{{ route('customer.dashboard') }}">&larr; Dasbor</a>
            </div>
        </div>
        <div class="porthole" aria-hidden="true"><div class="water"></div><div class="water b"></div><span class="bubble"></span><span class="bubble"></span><span class="bubble"></span></div>
    </section>

    @if(session('success'))
        <div class="notice n-ok" role="status"><span aria-hidden="true">✓</span><div>{{ session('success') }}</div></div>
    @endif
    @if(session('error'))
        <div class="notice n-err" role="alert"><span aria-hidden="true">!</span><div>{{ session('error') }}</div></div>
    @endif

    <section class="panel">
        <div class="ph">
            <div>
                <h2>Daftar pesanan</h2>
                <small>{{ $orders->total() }} total pesanan</small>
            </div>
        </div>

        <div class="tbl">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th class="r">Total</th>
                        <th>Status</th>
                        <th class="c">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($orders as $o)
                    @php
                        $statusKey = strtolower(str_replace('_', ' ', trim((string) $o->status)));
                    @endphp
                    <tr>
                        <td class="k">{{ $o->kode }}</td>
                        <td>{{ $o->created_at->format('d M Y') }}</td>
                        <td class="r">
                            {{ $rp($o->total) }}
                            <span style="display:block;font-size:.78rem;color:{{ $o->lunas() ? 'var(--ok)' : 'var(--muted)' }};font-weight:600">
                                {{ $o->lunas() ? 'Lunas' : 'Belum bayar' }}
                            </span>
                        </td>
                        <td><span class="badge {{ $badge[$statusKey] ?? 'b-gray' }}">{{ \App\Models\Transaksi::STATUS[$o->status] ?? ucfirst($o->status) }}</span></td>
                        <td class="c">
                            <div class="acts">
                                @if($o->status === 'selesai' && ! $o->lunas())
                                    <form method="POST" action="{{ route('customer.orders.bayar', $o) }}" style="display:inline"
                                          onsubmit="return confirm('Bayar pesanan {{ $o->kode }} sebesar {{ $rp($o->total) }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="act pay">Bayar</button>
                                    </form>
                                @endif
                                @if($o->lunas())
                                    <a class="act" href="{{ route('customer.orders.nota', $o) }}">Nota PDF</a>
                                @endif
                                <a class="act pri" href="{{ route('customer.orders.show', $o) }}">Detail</a>
                                @if($o->status === 'diterima')
                                    <a class="act" href="{{ route('customer.orders.edit', $o) }}">Ubah</a>
                                    <form method="POST" action="{{ route('customer.orders.destroy', $o) }}" style="display:inline"
                                          onsubmit="return confirm('Batalkan pesanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="act del">Batalkan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty">
                                <p>Belum ada pesanan.</p>
                                <a class="btn sun" href="{{ route('customer.orders.create') }}">+ Pesanan baru</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pager">
            {{ $orders->links() }}
        </div>
    </section>
</main>

</body>
</html>
