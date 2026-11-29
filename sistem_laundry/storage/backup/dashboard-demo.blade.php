{{-- resources/views/customer/dashboard.blade.php  (atau admin/dashboard.blade.php) --}}
@php
    use Carbon\Carbon;
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $user = auth()->user();
    $demo = ! isset($kpi);   // true = belum ada data dari controller, tampilkan data contoh

    /* ---------- Data dari controller; bila kosong pakai data contoh ---------- */
    $kpi = $kpi ?? [
        'pesanan_hari_ini'  => 18, 'pesanan_kemarin'  => 14,
        'pendapatan_hari_ini' => 1275000, 'pendapatan_kemarin' => 1410000,
        'diproses' => 23, 'siap_diambil' => 7,
    ];
    $pendapatanMingguan = $pendapatanMingguan ?? [   // 7 hari terakhir
        ['hari'=>'Sen','nilai'=>980000], ['hari'=>'Sel','nilai'=>1120000], ['hari'=>'Rab','nilai'=>870000],
        ['hari'=>'Kam','nilai'=>1560000], ['hari'=>'Jum','nilai'=>1410000], ['hari'=>'Sab','nilai'=>1890000],
        ['hari'=>'Min','nilai'=>1275000],
    ];
    $tahap = $tahap ?? ['Diterima'=>5, 'Dicuci'=>9, 'Dikeringkan'=>6, 'Disetrika'=>8, 'Siap diambil'=>7];
    $pesananTerbaru = $pesananTerbaru ?? [
        ['kode'=>'LD-0241','pelanggan'=>'Budi Santoso','layanan'=>'Cuci + Setrika','berat'=>4.5,'total'=>40500,'status'=>'Dicuci','estimasi'=>'Hari ini 17.00','lunas'=>true],
        ['kode'=>'LD-0240','pelanggan'=>'Sari Wulandari','layanan'=>'Cuci Kering','berat'=>3.0,'total'=>18000,'status'=>'Siap diambil','estimasi'=>'Selesai','lunas'=>false],
        ['kode'=>'LD-0239','pelanggan'=>'Hotel Merapi','layanan'=>'Linen Hotel','berat'=>22.0,'total'=>176000,'status'=>'Disetrika','estimasi'=>'Besok 10.00','lunas'=>true],
        ['kode'=>'LD-0238','pelanggan'=>'Agus Prasetyo','layanan'=>'Selimut & Bedcover','berat'=>1,'total'=>45000,'status'=>'Diterima','estimasi'=>'Selasa','lunas'=>false],
        ['kode'=>'LD-0237','pelanggan'=>'Rina Marlina','layanan'=>'Cuci + Setrika','berat'=>6.0,'total'=>54000,'status'=>'Dikeringkan','estimasi'=>'Hari ini 19.00','lunas'=>true],
        ['kode'=>'LD-0236','pelanggan'=>'Dimas Aji','layanan'=>'Express 6 Jam','berat'=>2.5,'total'=>37500,'status'=>'Terlambat','estimasi'=>'Lewat 2 jam','lunas'=>true],
    ];
    $layananPopuler = $layananPopuler ?? [
        ['nama'=>'Cuci + Setrika','jumlah'=>212], ['nama'=>'Cuci Kering','jumlah'=>148],
        ['nama'=>'Express 6 Jam','jumlah'=>76], ['nama'=>'Selimut & Bedcover','jumlah'=>41], ['nama'=>'Sepatu','jumlah'=>23],
    ];
    $pelangganBaru = $pelangganBaru ?? [
        ['nama'=>'Rina Marlina','tgl'=>'Hari ini'], ['nama'=>'Dimas Aji','tgl'=>'Kemarin'], ['nama'=>'Hotel Merapi','tgl'=>'3 hari lalu'],
    ];
    $jadwalAntar = $jadwalAntar ?? [
        ['jam'=>'09.30','tipe'=>'Jemput','nama'=>'Sari Wulandari','alamat'=>'Jl. Diponegoro 21'],
        ['jam'=>'13.00','tipe'=>'Antar','nama'=>'Hotel Merapi','alamat'=>'Jl. Jenderal Sudirman 8'],
        ['jam'=>'16.15','tipe'=>'Jemput','nama'=>'Agus Prasetyo','alamat'=>'Perum Kembang Arum B4'],
    ];
    $peringatan = $peringatan ?? [
        ['jenis'=>'late','teks'=>'1 pesanan melewati estimasi selesai (LD-0236)'],
        ['jenis'=>'pay','teks'=>'2 pesanan siap diambil belum dibayar'],
        ['jenis'=>'stock','teks'=>'Stok deterjen cair tinggal 3 liter'],
    ];

    /* ---------- Turunan ---------- */
    $delta = fn ($now, $prev) => $prev > 0 ? round(($now - $prev) / $prev * 100) : 0;
    $dOrder = $delta($kpi['pesanan_hari_ini'], $kpi['pesanan_kemarin']);
    $dRev   = $delta($kpi['pendapatan_hari_ini'], $kpi['pendapatan_kemarin']);
    $maxRev = max(1, collect($pendapatanMingguan)->max('nilai'));
    $totalMinggu = collect($pendapatanMingguan)->sum('nilai');
    $maxTahap = max(1, max($tahap));
    $maxLayanan = max(1, collect($layananPopuler)->max('jumlah'));
    $badge = ['Diterima'=>'b-gray','Dicuci'=>'b-blue','Dikeringkan'=>'b-aqua','Disetrika'=>'b-violet','Siap diambil'=>'b-green','Terlambat'=>'b-red'];

    $jam = (int) now()->format('H');
    $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
    $hari = Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $inisial = strtoupper(mb_substr($user->name ?? 'A', 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dasbor Laundry</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--deep:#0c3b5c;--ink:#14283a;--muted:#5d7488;--aqua:#27b5c9;--foam:#eaf7fa;--linen:#f4f8fa;--card:#fff;--line:#dbe8ee;--sun:#f5b83d;--ok:#1f9d6b;--danger:#d6453d;--violet:#6b5bd2}
*{box-sizing:border-box;margin:0}
body{font-family:'Figtree',system-ui,sans-serif;color:var(--ink);background:var(--linen);line-height:1.5}
h1,h2,h3,.display{font-family:'Bricolage Grotesque',sans-serif;letter-spacing:-.02em}
a{color:inherit;text-decoration:none}
:focus-visible{outline:3px solid var(--sun);outline-offset:2px}

/* NAV */
.nav{background:var(--card);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5}
.nav-in{max-width:1200px;margin:auto;padding:12px 24px;display:flex;align-items:center;gap:28px}
.brand{display:flex;align-items:center;gap:10px;font:800 1.2rem 'Bricolage Grotesque';color:var(--deep)}
.brand svg{width:32px;height:32px}
.links{display:flex;gap:4px;flex:1;overflow-x:auto}
.links a{padding:8px 14px;border-radius:999px;font-weight:500;color:var(--muted);white-space:nowrap}
.links a:hover{background:var(--foam)} .links a.on{background:var(--deep);color:#fff}
.user{display:flex;align-items:center;gap:10px;font-weight:600;font-size:.95rem}
.avatar{width:36px;height:36px;border-radius:50%;background:var(--deep);color:#fff;display:grid;place-items:center;font-weight:700}

.wrap{max-width:1200px;margin:auto;padding:24px}
.demo{background:#fff6dc;border:1px solid #f0d28a;color:#6b4a00;border-radius:12px;padding:10px 16px;margin-bottom:16px;font-size:.9rem}

/* HEAD */
.head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:20px}
.head small{color:var(--muted)} .head h1{font-size:clamp(1.6rem,3vw,2.2rem);font-weight:800;color:var(--deep);line-height:1.15}
.actions{display:flex;gap:10px;flex-wrap:wrap}
.btn{padding:11px 20px;border-radius:999px;font:700 .92rem 'Figtree';border:0;cursor:pointer;display:inline-block}
.btn.pri{background:var(--deep);color:#fff} .btn.pri:hover{background:#0f4b75}
.btn.sec{background:#fff;color:var(--deep);border:1px solid var(--line)} .btn.sec:hover{background:var(--foam)}

/* KPI */
.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.kpi{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:18px 20px}
.kpi.hero{background:var(--deep);color:#fff;border:0}
.kpi small{color:var(--muted);font-size:.85rem} .kpi.hero small{color:#9fc6da}
.kpi strong{display:block;font:800 1.9rem 'Bricolage Grotesque';margin:4px 0;line-height:1.1}
.kpi span{font-size:.82rem;color:var(--muted)} .kpi.hero span{color:#9fc6da}
.up{color:var(--ok);font-weight:600} .down{color:var(--danger);font-weight:600}
.kpi.hero .up{color:#7be3b5} .kpi.hero .down{color:#ffaaa4}

/* PANEL */
.panel{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:22px 24px}
.panel h2{font-size:1.1rem;color:var(--deep)}
.ph{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:16px;gap:10px}
.ph small{color:var(--muted)} .ph a{color:var(--aqua);font-weight:600;font-size:.9rem}
.row{display:grid;gap:20px;margin-top:20px}
.r1{grid-template-columns:1.6fr 1fr} .r2{grid-template-columns:1.8fr 1fr} .r3{grid-template-columns:1fr 1fr 1fr}

/* CHART */
.chart{display:grid;grid-template-columns:repeat(7,1fr);gap:10px;align-items:end;height:200px;padding-top:10px}
.col{display:flex;flex-direction:column;justify-content:flex-end;align-items:center;height:100%;gap:6px}
.col i{display:block;width:100%;max-width:44px;border-radius:10px 10px 4px 4px;background:var(--foam);border:1px solid #cfe7ee}
.col.today i{background:linear-gradient(180deg,var(--aqua),#1a8ea0);border-color:transparent}
.col small{font-size:.78rem;color:var(--muted)} .col b{font-size:.72rem;color:var(--ink);font-weight:600}

/* TAHAP */
.stage{display:grid;grid-template-columns:100px 1fr 34px;gap:12px;align-items:center;padding:7px 0;font-size:.92rem}
.track{height:12px;border-radius:99px;background:var(--foam);overflow:hidden}
.track i{display:block;height:100%;border-radius:inherit;background:var(--aqua)}
.stage:last-child .track i{background:var(--ok)}
.num{font-weight:700;text-align:right}

/* TABLE */
.tbl{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:640px}
th{text-align:left;font-weight:600;font-size:.8rem;color:var(--muted);padding:0 10px 10px}
td{padding:12px 10px;border-top:1px solid var(--line);font-size:.92rem;vertical-align:middle}
td.k{font-weight:700;color:var(--deep)} td.r,th.r{text-align:right}
.sub{display:block;color:var(--muted);font-size:.8rem}
.badge{display:inline-block;padding:3px 11px;border-radius:99px;font-size:.8rem;font-weight:700}
.b-gray{background:#eceff2;color:#475666}.b-blue{background:#dcecff;color:#1759a8}.b-aqua{background:#d6f3f7;color:#0d7686}
.b-violet{background:#e8e4fb;color:#4d3fb0}.b-green{background:#d9f3e7;color:var(--ok)}.b-red{background:#fde1df;color:var(--danger)}
.unpaid{color:var(--danger);font-weight:600;font-size:.8rem}

/* LIST */
.list{list-style:none;padding:0}
.list li{display:flex;gap:12px;align-items:center;padding:11px 0;border-top:1px solid var(--line)}
.list li:first-child{border-top:0}
.dot{width:36px;height:36px;border-radius:50%;display:grid;place-items:center;font-weight:700;font-size:.85rem;background:var(--foam);color:var(--deep);flex:none}
.list b{display:block;font-size:.92rem} .list span{color:var(--muted);font-size:.82rem}
.tag{margin-left:auto;font-size:.78rem;font-weight:700;padding:3px 10px;border-radius:99px;flex:none}
.t-in{background:#d6f3f7;color:#0d7686}.t-out{background:#fdecc8;color:#8a5a00}
.alert{display:flex;gap:10px;align-items:flex-start;padding:11px 14px;border-radius:12px;margin-bottom:10px;font-size:.9rem;font-weight:500}
.a-late{background:#fde1df;color:#8f241d}.a-pay{background:#fff1d4;color:#7a5200}.a-stock{background:#e8e4fb;color:#3f3290}
.svc{display:grid;grid-template-columns:1fr auto;gap:4px 10px;padding:8px 0;font-size:.92rem}
.svc .track{grid-column:1/-1;height:8px}.svc .track i{background:var(--sun)}

@media (max-width:1000px){.kpis{grid-template-columns:1fr 1fr}.r1,.r2,.r3{grid-template-columns:1fr}.links{display:none}}
@media (max-width:520px){.kpis{grid-template-columns:1fr}.user span{display:none}.stage{grid-template-columns:84px 1fr 28px}}
</style>
</head>
<body>

<header class="nav"><div class="nav-in">
    <a href="{{ url('/customer/dashboard') }}" class="brand">
        <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#0c3b5c"/><circle cx="20" cy="22" r="9.5" fill="#27b5c9" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
        Laundry
    </a>
    <nav class="links" aria-label="Menu utama">
        <a class="on" href="#">Dasbor</a><a href="#">Pesanan</a><a href="#">Pelanggan</a><a href="#">Layanan</a><a href="#">Antar-jemput</a><a href="#">Laporan</a>
    </nav>
    <div class="user"><span>{{ $user->name }}</span><div class="avatar">{{ $inisial }}</div></div>
</div></header>

<main class="wrap">
    @if($demo)
        <div class="demo">Data pada halaman ini masih contoh. Kirim data asli dari controller (lihat panduan) agar angkanya sesuai database Anda.</div>
    @endif

    <div class="head">
        <div>
            <small>{{ $hari }}</small>
            <h1>{{ $salam }}, {{ $user->name }}.</h1>
        </div>
        <div class="actions">
            <a class="btn sec" href="#">Tambah pelanggan</a>
            <a class="btn pri" href="#">Pesanan baru</a>
        </div>
    </div>

    {{-- KPI --}}
    <section class="kpis" aria-label="Ringkasan hari ini">
        <div class="kpi hero">
            <small>Pendapatan hari ini</small>
            <strong>{{ $rp($kpi['pendapatan_hari_ini']) }}</strong>
            <span><b class="{{ $dRev >= 0 ? 'up' : 'down' }}">{{ $dRev >= 0 ? '▲' : '▼' }} {{ abs($dRev) }}%</b> dari kemarin</span>
        </div>
        <div class="kpi">
            <small>Pesanan masuk hari ini</small>
            <strong>{{ $kpi['pesanan_hari_ini'] }}</strong>
            <span><b class="{{ $dOrder >= 0 ? 'up' : 'down' }}">{{ $dOrder >= 0 ? '▲' : '▼' }} {{ abs($dOrder) }}%</b> dari kemarin</span>
        </div>
        <div class="kpi">
            <small>Sedang diproses</small>
            <strong>{{ $kpi['diproses'] }}</strong>
            <span>Dicuci, dikeringkan, disetrika</span>
        </div>
        <div class="kpi">
            <small>Siap diambil</small>
            <strong>{{ $kpi['siap_diambil'] }}</strong>
            <span>Menunggu pelanggan</span>
        </div>
    </section>

    {{-- GRAFIK + TAHAP --}}
    <div class="row r1">
        <section class="panel">
            <div class="ph"><h2>Pendapatan 7 hari terakhir</h2><small>Total {{ $rp($totalMinggu) }}</small></div>
            <div class="chart">
                @foreach($pendapatanMingguan as $i => $d)
                    <div class="col {{ $loop->last ? 'today' : '' }}">
                        <b>{{ number_format($d['nilai'] / 1000, 0, ',', '.') }}k</b>
                        <i style="height:{{ max(6, round($d['nilai'] / $maxRev * 100)) }}%"></i>
                        <small>{{ $d['hari'] }}</small>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="panel">
            <div class="ph"><h2>Cucian per tahap</h2><small>{{ array_sum($tahap) }} pesanan aktif</small></div>
            @foreach($tahap as $nama => $jml)
                <div class="stage">
                    <span>{{ $nama }}</span>
                    <div class="track"><i style="width:{{ round($jml / $maxTahap * 100) }}%"></i></div>
                    <span class="num">{{ $jml }}</span>
                </div>
            @endforeach
        </section>
    </div>

    {{-- TABEL + PERINGATAN --}}
    <div class="row r2">
        <section class="panel">
            <div class="ph"><h2>Pesanan terbaru</h2><a href="#">Lihat semua</a></div>
            <div class="tbl">
                <table>
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th class="r">Total</th><th>Status</th><th>Estimasi</th></tr></thead>
                    <tbody>
                    @foreach($pesananTerbaru as $o)
                        <tr>
                            <td class="k">{{ $o['kode'] }}</td>
                            <td>{{ $o['pelanggan'] }}</td>
                            <td>{{ $o['layanan'] }}<span class="sub">{{ rtrim(rtrim(number_format($o['berat'], 1, ',', '.'), '0'), ',') }} kg</span></td>
                            <td class="r">{{ $rp($o['total']) }}@unless($o['lunas'])<span class="sub unpaid">Belum lunas</span>@endunless</td>
                            <td><span class="badge {{ $badge[$o['status']] ?? 'b-gray' }}">{{ $o['status'] }}</span></td>
                            <td>{{ $o['estimasi'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="ph"><h2>Perlu perhatian</h2><small>{{ count($peringatan) }} hal</small></div>
            @forelse($peringatan as $p)
                <div class="alert a-{{ $p['jenis'] }}">{{ $p['teks'] }}</div>
            @empty
                <p style="color:var(--muted)">Semua aman. Tidak ada yang perlu ditindak.</p>
            @endforelse
        </section>
    </div>

    {{-- BAWAH --}}
    <div class="row r3">
        <section class="panel">
            <div class="ph"><h2>Layanan terpopuler</h2><small>Bulan ini</small></div>
            @foreach($layananPopuler as $s)
                <div class="svc">
                    <span>{{ $s['nama'] }}</span><b>{{ $s['jumlah'] }}</b>
                    <div class="track"><i style="width:{{ round($s['jumlah'] / $maxLayanan * 100) }}%"></i></div>
                </div>
            @endforeach
        </section>

        <section class="panel">
            <div class="ph"><h2>Antar-jemput hari ini</h2><small>{{ count($jadwalAntar) }} jadwal</small></div>
            <ul class="list">
                @forelse($jadwalAntar as $j)
                    <li>
                        <div class="dot">{{ $j['jam'] }}</div>
                        <div><b>{{ $j['nama'] }}</b><span>{{ $j['alamat'] }}</span></div>
                        <span class="tag {{ $j['tipe'] === 'Jemput' ? 't-in' : 't-out' }}">{{ $j['tipe'] }}</span>
                    </li>
                @empty
                    <li><span>Tidak ada jadwal hari ini.</span></li>
                @endforelse
            </ul>
        </section>

        <section class="panel">
            <div class="ph"><h2>Pelanggan baru</h2><a href="#">Semua</a></div>
            <ul class="list">
                @foreach($pelangganBaru as $c)
                    <li>
                        <div class="dot">{{ strtoupper(mb_substr($c['nama'], 0, 1)) }}</div>
                        <div><b>{{ $c['nama'] }}</b><span>Bergabung {{ strtolower($c['tgl']) }}</span></div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</main>

</body>
</html>
