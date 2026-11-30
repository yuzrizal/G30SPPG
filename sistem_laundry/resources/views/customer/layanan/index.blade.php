@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $user = auth()->user();
    $nama = $user->name ?? 'Pelanggan';
    $inisial = strtoupper(mb_substr($nama, 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Layanan &amp; Harga - Laundry</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--deep:#0c3b5c;--ink:#14283a;--muted:#5d7488;--aqua:#27b5c9;--foam:#eaf7fa;--linen:#f4f8fa;--card:#fff;--line:#dbe8ee;--sun:#f5b83d;--ok:#1f9d6b;--blue:#1877f2;--blue-h:#0f62d1}
*{box-sizing:border-box;margin:0}
body{font-family:'Figtree',system-ui,sans-serif;color:var(--ink);background:var(--linen);line-height:1.55}
h1,h2,h3{font-family:'Bricolage Grotesque',sans-serif;letter-spacing:-.02em}
a{color:inherit;text-decoration:none}
:focus-visible{outline:3px solid var(--sun);outline-offset:2px}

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
.hero{background:var(--deep);color:#fff;border-radius:28px;padding:30px 36px;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;margin-bottom:22px}
.hero h1{font-size:clamp(1.6rem,3vw,2.2rem);font-weight:800;line-height:1.15}
.hero p{margin-top:6px;color:#bcd8e6;max-width:52ch}
.btn{padding:11px 20px;border-radius:999px;font:700 .92rem 'Figtree';border:0;cursor:pointer;display:inline-block;text-align:center}
.btn.sun{background:var(--sun);color:#3a2a00} .btn.sun:hover{background:#ffc85a}
.btn.pri{background:var(--deep);color:#fff} .btn.pri:hover{background:#12486d}
.btn.sec{background:var(--foam);color:var(--deep);border:1px solid var(--line)} .btn.sec:hover{background:#d9f0f5}
.btn.sm{padding:7px 14px;font-size:.82rem}

.svc-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:24px}
.svc-card{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:16px;display:flex;flex-direction:column;transition:transform .16s ease,box-shadow .16s ease}
.svc-card:hover{transform:translateY(-2px);box-shadow:0 12px 26px rgba(12,59,92,.08)}
.svc-thumb{width:100%;aspect-ratio:16/10;border-radius:14px;overflow:hidden;background:var(--foam);margin-bottom:14px}
.svc-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.svc-top{display:flex;justify-content:space-between;align-items:baseline;gap:8px;margin-bottom:6px}
.svc-top h2{font-size:1.12rem;color:var(--deep)}
.svc-rate{font-weight:800;color:var(--deep);font-size:.95rem;white-space:nowrap}
.svc-dur{display:inline-block;margin-bottom:8px;font-size:.78rem;font-weight:700;padding:2px 10px;border-radius:99px;background:var(--foam);color:var(--deep);align-self:flex-start}
.svc-desc{color:var(--muted);font-size:.9rem;margin-bottom:16px}
.svc-btn{margin-top:auto;width:100%;padding:10px 14px;border-radius:10px;background:var(--blue);color:#fff;font:700 .86rem 'Figtree';text-align:center;display:block}
.svc-btn:hover{background:var(--blue-h)}

.panel{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:22px 26px}
.panel h2{font-size:1.15rem;color:var(--deep);margin-bottom:14px}
.tbl{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:520px}
th{text-align:left;font-weight:600;font-size:.82rem;color:var(--muted);padding:0 10px 10px}
td{padding:12px 10px;border-top:1px solid var(--line);font-size:.93rem}
td.k{font-weight:700;color:var(--deep)}
th.r,td.r{text-align:right;white-space:nowrap}

@media (max-width:900px){.links{display:none}.svc-grid{grid-template-columns:repeat(2,1fr)}}
@media (max-width:560px){.user span{display:none}.svc-grid{grid-template-columns:1fr}.panel{padding:18px}}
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
        <a href="{{ route('customer.orders.index') }}">Pesanan saya</a>
        <a class="on" href="{{ route('customer.layanan') }}">Layanan &amp; harga</a>
        <a href="{{ route('customer.riwayat') }}">Riwayat</a>
    </nav>
    <div class="user"><span>{{ $nama }}</span><div class="avatar">{{ $inisial }}</div></div>
</div></header>

<main class="wrap">
    <section class="hero">
        <div>
            <h1>Layanan &amp; Daftar Harga</h1>
            <p>Pilih layanan laundry yang sesuai dengan kebutuhan pakaian Anda, lalu langsung buat pesanan.</p>
        </div>
        <a class="btn sun" href="{{ route('customer.orders.create') }}">+ Pesan sekarang</a>
    </section>

    <section class="svc-grid" aria-label="Daftar layanan">
        @forelse($layanan as $l)
            <article class="svc-card">
                <div class="svc-thumb">
                    <img src="{{ $l['gambar'] }}" alt="{{ $l['nama'] }}" loading="lazy">
                </div>
                <div class="svc-top">
                    <h2>{{ $l['nama'] }}</h2>
                    <span class="svc-rate">{{ $rp($l['tarif']) }}/{{ $l['satuan'] }}</span>
                </div>
                <span class="svc-dur">Estimasi ± {{ $l['durasi'] }}</span>
                <p class="svc-desc">{{ $l['deskripsi'] }}</p>
                <a class="svc-btn" href="{{ $l['url'] }}">Pesan {{ $l['nama'] }}</a>
            </article>
        @empty
            <div class="panel" style="grid-column:1 / -1">Belum ada layanan aktif saat ini.</div>
        @endforelse
    </section>

    <section class="panel">
        <h2>Ringkasan Tarif</h2>
        <div class="tbl"><table>
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Estimasi Selesai</th>
                    <th class="r">Tarif</th>
                    <th class="r">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($layanan as $l)
                <tr>
                    <td class="k">{{ $l['nama'] }}</td>
                    <td>± {{ $l['durasi'] }}</td>
                    <td class="r"><b>{{ $rp($l['tarif']) }}</b> / {{ $l['satuan'] }}</td>
                    <td class="r"><a class="btn sec sm" href="{{ $l['url'] }}">Pesan</a></td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada layanan tersedia.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </section>
</main>

</body>
</html>
