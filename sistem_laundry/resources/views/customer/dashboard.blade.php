{{-- resources/views/customer/dashboard.blade.php --}}
@php
    use Carbon\Carbon;
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $user     = auth()->user();
    $customer = $customer ?? null;
    $verified = method_exists($user, 'hasVerifiedEmail') ? $user->hasVerifiedEmail() : true;
    $demo     = ! isset($ringkasan);

    /* ---------- Profil ---------- */
    $nama    = $customer->name  ?? $customer->nama    ?? $user->name;
    $email   = $customer->email ?? $user->email;
    $telepon = $customer->phone ?? $customer->telepon ?? null;
    $alamat  = $customer->address ?? $customer->alamat ?? null;
    $terdaftar = $customer->created_at ?? $user->created_at ?? null;
    $fields  = ['Nama'=>$nama, 'Email'=>$email, 'Telepon'=>$telepon, 'Alamat'=>$alamat];
    $kelengkapan = (int) round(collect($fields)->filter()->count() / count($fields) * 100);
    $missing = collect($fields)->filter(fn ($v) => ! $v)->keys()->implode(', ');
    $tglDaftar = $terdaftar ? Carbon::parse($terdaftar)->locale('id')->translatedFormat('d F Y') : null;

    /* ---------- Data dari controller; bila kosong pakai data contoh ---------- */
    $ringkasan = $ringkasan ?? ['total_pesanan'=>12, 'diproses'=>2, 'siap_diambil'=>1, 'total_belanja'=>486000];
    $pesananAktif = $pesananAktif ?? [
        ['kode'=>'LD-0241','layanan'=>'Cuci + Setrika','berat'=>4.5,'tahap'=>2,'estimasi'=>'Hari ini, 17.00','total'=>40500],
        ['kode'=>'LD-0238','layanan'=>'Selimut & Bedcover','berat'=>1,'tahap'=>4,'estimasi'=>'Besok, 10.00','total'=>45000],
    ];
    $siapDiambil = $siapDiambil ?? [['kode'=>'LD-0233','layanan'=>'Cuci Kering','total'=>18000,'lunas'=>false]];
    $riwayat = $riwayat ?? [
        ['kode'=>'LD-0233','tgl'=>'25 Nov 2026','layanan'=>'Cuci Kering','berat'=>3.0,'total'=>18000,'status'=>'Siap diambil'],
        ['kode'=>'LD-0221','tgl'=>'18 Nov 2026','layanan'=>'Cuci + Setrika','berat'=>5.0,'total'=>45000,'status'=>'Selesai'],
        ['kode'=>'LD-0207','tgl'=>'09 Nov 2026','layanan'=>'Express 6 Jam','berat'=>2.0,'total'=>30000,'status'=>'Selesai'],
        ['kode'=>'LD-0194','tgl'=>'31 Okt 2026','layanan'=>'Cuci + Setrika','berat'=>6.5,'total'=>58500,'status'=>'Selesai'],
        ['kode'=>'LD-0180','tgl'=>'22 Okt 2026','layanan'=>'Sepatu','berat'=>1,'total'=>35000,'status'=>'Dibatalkan'],
    ];

    /* ---------- Pilihan Layanan Bergambar (seperti gambar) ---------- */
    $pilihanLayanan = $pilihanLayanan ?? [
        [
            'slug'      => 'baby-tools',
            'nama'      => 'Baby Tools',
            'harga'     => 35000,
            'satuan'    => 'unit',
            'durasi'    => '2 hari',
            'gambar'    => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Pembersihan stroller, car seat, dan perlengkapan bayi menggunakan cairan higienis ramah anak.',
            'url'       => null,
        ],
        [
            'slug'      => 'bag-spa',
            'nama'      => 'Bag SPA',
            'harga'     => 65000,
            'satuan'    => 'pcs',
            'durasi'    => '3-4 hari',
            'gambar'    => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Perawatan khusus tas kulit, suede, maupun kanvas: pembersihan noda, pelembap, dan menjaga bentuk tas.',
            'url'       => null,
        ],
        [
            'slug'      => 'bed-cover',
            'nama'      => 'Bed Cover',
            'harga'     => 45000,
            'satuan'    => 'pcs',
            'durasi'    => '3 hari',
            'gambar'    => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Cuci bersih menyeluruh, pengeringan higienis, dan pengemasan rapi bebas debu untuk kenyamanan tidur.',
            'url'       => null,
        ],
        [
            'slug'      => 'cuci-sepatu',
            'nama'      => 'Cuci Sepatu',
            'harga'     => 35000,
            'satuan'    => 'pasang',
            'durasi'    => '3 hari',
            'gambar'    => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Deep cleaning sneaker, kanvas, dan sepatu kasual mulai dari sol, upper, hingga tali sepatu.',
            'url'       => null,
        ],
        [
            'slug'      => 'kiloan-premium',
            'nama'      => 'Kiloan Premium',
            'harga'     => 9000,
            'satuan'    => 'kg',
            'durasi'    => '2 hari',
            'gambar'    => 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Cuci, keringkan, setrika uap, dan lipat rapi per kilogram dengan detergen serta pewangi pilihan.',
            'url'       => null,
        ],
        [
            'slug'      => 'wet-clean',
            'nama'      => 'Wet Clean',
            'harga'     => 30000,
            'satuan'    => 'pcs',
            'durasi'    => '2 hari',
            'gambar'    => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Pencucian lembut berbasis air dan formula khusus untuk busana berbahan sensitif seperti kemeja, blazer, dan gaun.',
            'url'       => null,
        ],
    ];

    $daftarLayanan = $daftarLayanan ?? [
        ['nama'=>'Cuci Kering','harga'=>6000,'satuan'=>'kg','durasi'=>'2 hari'],
        ['nama'=>'Cuci + Setrika','harga'=>9000,'satuan'=>'kg','durasi'=>'2 hari'],
        ['nama'=>'Express 6 Jam','harga'=>15000,'satuan'=>'kg','durasi'=>'6 jam'],
        ['nama'=>'Selimut & Bedcover','harga'=>45000,'satuan'=>'pcs','durasi'=>'3 hari'],
        ['nama'=>'Sepatu','harga'=>35000,'satuan'=>'pasang','durasi'=>'3 hari'],
    ];
    // Jadwal & promo: data contoh hanya di mode demo; bila controller mengirim null, bagian ini disembunyikan.
    $jadwal = $demo
        ? ($jadwal ?? ['tipe'=>'Jemput', 'waktu'=>'Senin, 30 Nov 2026 · 09.30', 'alamat'=>'Jl. Diponegoro 21, Salatiga'])
        : ($jadwal ?? null);
    $loyalti = $loyalti ?? ['stempel'=>7, 'target'=>10];
    $promo = $demo
        ? ($promo ?? ['judul'=>'Diskon 15% untuk cuci selimut', 'isi'=>'Berlaku sampai 7 Desember 2026. Tunjukkan kode SELIMUT15 ke kasir.'])
        : ($promo ?? null);

    $steps = ['Diterima','Dicuci','Dikeringkan','Disetrika','Siap diambil'];
    $badge = ['Diterima'=>'b-gray','Dicuci'=>'b-blue','Dikeringkan'=>'b-aqua','Disetrika'=>'b-violet','Siap diambil'=>'b-green','Lunas'=>'b-green','Selesai'=>'b-gray','Dibatalkan'=>'b-red'];
    $belumBayar = collect($siapDiambil)->where('lunas', false)->sum('total');

    $jam = (int) now()->format('H');
    $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
    $hari = Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $inisial = strtoupper(mb_substr($user->name ?? 'P', 0, 1));
    $sisaStempel = max(0, $loyalti['target'] - $loyalti['stempel']);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dasbor Saya</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--deep:#0c3b5c;--ink:#14283a;--muted:#5d7488;--aqua:#27b5c9;--foam:#eaf7fa;--linen:#f4f8fa;--card:#fff;--line:#dbe8ee;--sun:#f5b83d;--ok:#1f9d6b;--danger:#d6453d;--blue:#1877f2;--blue-h:#0f62d1}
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
.row{display:grid;gap:20px;margin-top:20px}
.r1{grid-template-columns:1.7fr 1fr} .r2{grid-template-columns:1fr 1fr}

/* HERO */
.hero{position:relative;overflow:hidden;background:var(--deep);color:#fff;border-radius:28px;padding:36px 42px;display:grid;grid-template-columns:1fr 200px;gap:28px;align-items:center}
.hero .date{font-size:.9rem;color:#8fbbd0;margin-bottom:10px}
.hero h1{font-size:clamp(1.7rem,3.4vw,2.5rem);font-weight:800;line-height:1.1}
.hero p{margin-top:10px;color:#bcd8e6;max-width:48ch}
.btns{display:flex;gap:10px;flex-wrap:wrap;margin-top:20px}
.btn{padding:11px 20px;border-radius:999px;font:700 .92rem 'Figtree';border:0;cursor:pointer;display:inline-block}
.btn.sun{background:var(--sun);color:#3a2a00} .btn.sun:hover{background:#ffc85a}
.btn.ghost{background:transparent;color:#fff;border:1px solid #4d7f9c} .btn.ghost:hover{background:#12486d}
.btn.pri{background:var(--deep);color:#fff} .btn.sec{background:var(--foam);color:var(--deep);border:1px solid var(--line)}
.porthole{position:relative;width:180px;height:180px;margin-inline:auto;border-radius:50%;background:#0a2f4a;border:11px solid #d5e6ee;box-shadow:inset 0 0 0 6px #8fb6c8,0 14px 30px rgba(0,0,0,.35);overflow:hidden}
.water{position:absolute;left:-50%;width:200%;height:200%;top:48%;background:rgba(39,181,201,.55);border-radius:42%;animation:spin 7s linear infinite}
.water.b{top:54%;background:rgba(39,181,201,.35);animation-duration:11s}
.bubble{position:absolute;bottom:-14px;border-radius:50%;background:rgba(255,255,255,.55);animation:rise 5s ease-in infinite}
.bubble:nth-child(3){left:28%;width:13px;height:13px}.bubble:nth-child(4){left:55%;width:9px;height:9px;animation-delay:1.6s}.bubble:nth-child(5){left:72%;width:16px;height:16px;animation-delay:3s}
@keyframes spin{to{transform:rotate(360deg)}}@keyframes rise{to{transform:translateY(-200px);opacity:0}}
@media (prefers-reduced-motion:reduce){.water,.bubble{animation:none}}

/* NOTICES */
.notice{margin-top:16px;display:flex;gap:12px;align-items:flex-start;padding:13px 18px;border-radius:16px;font-weight:500}
.n-warn{background:#fff6dc;border:1px solid #f0d28a;color:#6b4a00}
.n-pay{background:#fde9e7;border:1px solid #f3c2be;color:#8f241d}
.demo{background:#fff6dc;border:1px solid #f0d28a;color:#6b4a00;border-radius:12px;padding:10px 16px;margin-bottom:16px;font-size:.9rem}

/* STATS */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:20px}
.stat{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:18px 20px}
.stat small{color:var(--muted);font-size:.85rem}
.stat strong{display:block;margin:4px 0 2px;font:800 1.7rem 'Bricolage Grotesque';color:var(--deep);line-height:1.15}
.stat span{font-size:.8rem;color:var(--muted)}

/* PANEL */
.panel{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:22px 26px}
.panel h2{font-size:1.15rem;color:var(--deep)}
.ph{display:flex;justify-content:space-between;align-items:baseline;gap:10px;margin-bottom:16px}
.ph small{color:var(--muted)} .ph a{color:var(--aqua);font-weight:600;font-size:.9rem}
.stack{display:grid;gap:20px;align-content:start}

/* PILIH LAYANAN (GRID KARTU BERGAMBAR) */
.svc-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.svc-card{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:14px;display:flex;flex-direction:column;transition:transform .16s ease,box-shadow .16s ease,border-color .16s ease}
.svc-card:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(12,59,92,.08);border-color:#b9d7e4}
.svc-card.selected{border-color:var(--blue);box-shadow:0 0 0 3px rgba(24,119,242,.16)}
.svc-thumb{width:100%;aspect-ratio:16/10;border-radius:12px;overflow:hidden;background:var(--foam);margin-bottom:12px;position:relative}
.svc-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.svc-title{font-family:'Bricolage Grotesque',sans-serif;font-weight:700;font-size:1.05rem;color:var(--ink);margin-bottom:4px}
.svc-meta{font-size:.82rem;color:var(--muted);margin-bottom:12px;display:flex;justify-content:space-between;gap:8px}
.svc-meta b{color:var(--deep)}
.svc-btn{margin-top:auto;width:100%;padding:10px 14px;border-radius:8px;border:0;background:var(--blue);color:#fff;font:700 .78rem 'Figtree',sans-serif;letter-spacing:.05em;text-transform:uppercase;cursor:pointer;text-align:center;display:block;transition:background .15s ease}
.svc-btn:hover{background:var(--blue-h)}

/* MODAL DETAIL LAYANAN */
.modal-backdrop{position:fixed;inset:0;background:rgba(12,59,92,.5);display:none;align-items:center;justify-content:center;padding:18px;z-index:50}
.modal-backdrop.open{display:flex}
.modal-box{background:var(--card);border-radius:20px;max-width:460px;width:100%;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,.25);border:1px solid var(--line)}
.modal-img{width:100%;height:200px;object-fit:cover;display:block;background:var(--foam)}
.modal-body{padding:20px 22px}
.modal-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
.modal-top h3{font-size:1.25rem;color:var(--deep)}
.modal-close{background:var(--linen);border:1px solid var(--line);color:var(--ink);width:32px;height:32px;border-radius:50%;cursor:pointer;font-weight:700}
.modal-desc{color:var(--muted);font-size:.92rem;margin:10px 0 14px}
.modal-spec{background:var(--linen);border:1px solid var(--line);border-radius:12px;padding:10px 14px;display:flex;justify-content:space-between;font-size:.9rem;margin-bottom:16px}
.modal-actions{display:flex;gap:10px}
.modal-actions .btn{flex:1;text-align:center;border-radius:10px}

/* PESANAN AKTIF */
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
.empty{padding:18px;background:var(--foam);border-radius:14px;color:var(--muted);font-size:.92rem}

/* TABLE */
.tbl{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:520px}
th{text-align:left;font-weight:600;font-size:.8rem;color:var(--muted);padding:0 8px 10px}
td{padding:12px 8px;border-top:1px solid var(--line);font-size:.92rem}
td.k{font-weight:700;color:var(--deep)} td.r,th.r{text-align:right}
.sub{display:block;color:var(--muted);font-size:.8rem}
.badge{display:inline-block;padding:3px 11px;border-radius:99px;font-size:.8rem;font-weight:700}
.b-gray{background:#eceff2;color:#475666}.b-blue{background:#dcecff;color:#1759a8}.b-aqua{background:#d6f3f7;color:#0d7686}
.b-violet{background:#e8e4fb;color:#4d3fb0}.b-green{background:#d9f3e7;color:var(--ok)}.b-red{background:#fde1df;color:var(--danger)}

/* HARGA */
.price{display:flex;justify-content:space-between;gap:12px;padding:11px 0;border-top:1px solid var(--line)}
.ph+.price{border-top:0}
.price b{display:block;font-size:.95rem} .price span{color:var(--muted);font-size:.82rem}
.price .amt{text-align:right;font-weight:700;color:var(--deep);white-space:nowrap}

/* STEMPEL */
.stamps{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin:6px 0 14px}
.stamp{aspect-ratio:1;border-radius:50%;border:2px dashed #b9d3dd;display:grid;place-items:center;color:#b9d3dd;font-weight:700;font-size:.85rem}
.stamp.on{border:0;background:var(--aqua);color:#fff;box-shadow:inset 0 0 0 4px rgba(255,255,255,.35)}
.stamp.gift{border-color:var(--sun);color:#b57c00}

/* JADWAL, PROMO, PROFIL */
.info b{display:block;font-size:1rem;color:var(--deep)} .info span{color:var(--muted);font-size:.9rem}
.tag{display:inline-block;margin-bottom:8px;font-size:.78rem;font-weight:700;padding:3px 10px;border-radius:99px;background:#d6f3f7;color:#0d7686}
.promo{background:linear-gradient(135deg,#fff3d1,#ffe2a1);border:0}
.promo h2{color:#5c3d00} .promo p{color:#6b4a00;margin-top:6px;font-size:.92rem}
dl.rows div{display:grid;grid-template-columns:96px 1fr;padding:10px 0;border-top:1px solid var(--line);font-size:.92rem}
dl.rows dt{color:var(--muted)} dl.rows dd{font-weight:600;word-break:break-word}
dd.none{color:#9db0bd;font-weight:400}
.bar{height:10px;border-radius:99px;background:var(--foam);overflow:hidden;margin:6px 0 10px}
.bar i{display:block;height:100%;background:linear-gradient(90deg,var(--aqua),var(--sun));border-radius:inherit}
.hint{color:var(--muted);font-size:.88rem}
.menu a,.menu button{display:block;width:100%;text-align:center;padding:11px;border-radius:10px;font:600 .92rem 'Figtree';cursor:pointer}
.menu a{background:var(--foam);color:var(--deep);border:1px solid var(--line);margin-bottom:10px}.menu a:hover{background:#d9f0f5}
.menu button{background:#fff;color:var(--danger);border:1px solid #f1c4c1}.menu button:hover{background:#fff1f0}

@media (max-width:900px){
 .hero{grid-template-columns:1fr;padding:28px 24px}.porthole{order:-1;width:130px;height:130px;border-width:8px;margin:0}
 .stats{grid-template-columns:1fr 1fr}.r1,.r2{grid-template-columns:1fr}.links{display:none}
 .svc-grid{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:520px){
 .stats{grid-template-columns:1fr}.user span{display:none}.panel{padding:18px}
 .tracker li{font-size:.68rem}.oh .eta{text-align:left}
 .svc-grid{grid-template-columns:1fr}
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
        <a class="on" href="{{ route('customer.dashboard') }}">Dasbor</a>
        <a href="{{ route('customer.orders.create') }}">Pilih layanan</a>
        <a href="{{ route('customer.orders.index') }}">Pesanan saya</a>
        <a href="{{ route('customer.layanan') }}">Layanan & harga</a>
        <a href="{{ route('customer.riwayat') }}">Riwayat</a>
    </nav>
    <div class="user"><span>{{ $user->name }}</span><div class="avatar">{{ $inisial }}</div></div>
</div></header>

<main class="wrap">
    @if($demo)
        <div class="demo">Data pesanan pada halaman ini masih contoh. Kirim data asli dari controller agar sesuai akun pelanggan.</div>
    @endif

    {{-- HERO --}}
    <section class="hero">
        <div>
            <div class="date">{{ $hari }}</div>
            <h1>{{ $salam }}, {{ $nama }}.</h1>
            <p>
                @if(count($pesananAktif))
                    {{ count($pesananAktif) }} cucian sedang diproses. Cucian terdekat selesai {{ strtolower($pesananAktif[0]['estimasi']) }}.
                @else
                    Belum ada cucian yang berjalan. Pesan jemput cucian dan kami urus sisanya.
                @endif
            </p>
            <div class="btns">
                <a class="btn sun" href="{{ route('customer.orders.create') }}">Pesan jemput cucian</a>
                <a class="btn ghost" href="{{ route('customer.orders.index') }}">Pesanan saya</a>
                <a class="btn ghost" href="#harga">Lihat harga</a>
            </div>
        </div>
        <div class="porthole" aria-hidden="true"><div class="water"></div><div class="water b"></div><span class="bubble"></span><span class="bubble"></span><span class="bubble"></span></div>
    </section>

    @unless($verified)
        <div class="notice n-warn" role="alert"><span aria-hidden="true">⚠️</span><div>Verifikasi email Anda terlebih dahulu untuk melihat data pelanggan.</div></div>
    @endunless
    @if($belumBayar > 0)
        <div class="notice n-pay" role="alert" style="justify-content:space-between;align-items:center;flex-wrap:wrap">
            <div style="display:flex;gap:12px;align-items:flex-start"><span aria-hidden="true">💳</span><div>Ada cucian selesai dengan tagihan <b>{{ $rp($belumBayar) }}</b>. Silakan bayar untuk mencetak nota PDF.</div></div>
            <a class="btn sun" style="padding:8px 16px;font-size:.85rem" href="#pesanan">Bayar sekarang</a>
        </div>
    @endif

    {{-- STATS --}}
    <section class="stats" aria-label="Ringkasan">
        <div class="stat"><small>Total pesanan</small><strong>{{ $ringkasan['total_pesanan'] }}</strong><span>Sejak {{ $tglDaftar ?? 'bergabung' }}</span></div>
        <div class="stat"><small>Sedang diproses</small><strong>{{ $ringkasan['diproses'] }}</strong><span>Cucian aktif</span></div>
        <div class="stat"><small>Siap diambil</small><strong>{{ $ringkasan['siap_diambil'] }}</strong><span>Menunggu Anda</span></div>
        <div class="stat"><small>Total belanja</small><strong>{{ $rp($ringkasan['total_belanja']) }}</strong><span>Seluruh pesanan Anda</span></div>
    </section>

    <div class="row r1">
        <div class="stack">
            {{-- PILIH LAYANAN KAMI (SEPERTI GAMBAR) --}}
            <section class="panel" id="pilih-layanan">
                <div class="ph">
                    <h2>Pilih layanan kami</h2>
                    <small>Klik "Selengkapnya" untuk detail & pilih layanan</small>
                </div>
                <div class="svc-grid">
                    @foreach($pilihanLayanan as $item)
                        @php
                            $targetUrl = $item['url']
                                ?? (Route::has('customer.orders.create')
                                    ? route('customer.orders.create', ['layanan' => $item['slug']])
                                    : url('/customer/orders/create') . '?layanan=' . $item['slug']);
                        @endphp
                        <article class="svc-card" data-slug="{{ $item['slug'] }}">
                            <div class="svc-thumb">
                                <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}" loading="lazy">
                            </div>
                            <h3 class="svc-title">{{ $item['nama'] }}</h3>
                            <div class="svc-meta">
                                <span>{{ $item['durasi'] }}</span>
                                <b>{{ $rp($item['harga']) }}/{{ $item['satuan'] }}</b>
                            </div>
                            <button
                                type="button"
                                class="svc-btn"
                                onclick='bukaDetailLayanan(@json($item), @json($targetUrl), @json($rp($item["harga"]) . " / " . $item["satuan"]))'
                            >
                                Selengkapnya
                            </button>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- PESANAN AKTIF --}}
            <section class="panel" id="pesanan">
                <div class="ph"><h2>Cucian sedang berjalan</h2><small>{{ count($pesananAktif) }} pesanan</small></div>
                @forelse($pesananAktif as $o)
                    <div class="order">
                        <div class="oh">
                            <div>
                                @if(isset($o['id']))
                                    <a href="{{ route('customer.orders.show', $o['id']) }}"><b>{{ $o['kode'] }}</b></a>
                                @else
                                    <b>{{ $o['kode'] }}</b>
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
                        @if(($o['tahap'] ?? 0) >= 5 && ! ($o['lunas'] ?? false) && isset($o['id']))
                            <div style="margin-top:14px;padding-top:12px;border-top:1px dashed var(--line);display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
                                <span style="font-size:.85rem;color:var(--danger);font-weight:600">Cucian selesai — menunggu pembayaran Anda</span>
                                <form method="POST" action="{{ route('customer.orders.bayar', $o['id']) }}" onsubmit="return confirm('Bayar pesanan {{ $o['kode'] }} sebesar {{ $rp($o['total']) }}?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn sun" style="padding:8px 16px;font-size:.84rem">Bayar sekarang</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="empty">Belum ada cucian aktif. Setelah Anda memesan, tahapan cucian akan tampil di sini.</div>
                @endforelse
            </section>

            {{-- RIWAYAT --}}
            <section class="panel" id="riwayat">
                <div class="ph"><h2>Riwayat pesanan</h2><a href="{{ route('customer.riwayat') }}">Lihat semua</a></div>
                <div class="tbl">
                    <table>
                        <thead><tr><th>Kode</th><th>Tanggal</th><th>Layanan</th><th class="r">Total</th><th>Status</th><th class="r">Nota</th></tr></thead>
                        <tbody>
                        @forelse($riwayat as $h)
                            <tr>
                                <td class="k">
                                    @if(isset($h['id']))
                                        <a href="{{ route('customer.orders.show', $h['id']) }}">{{ $h['kode'] }}</a>
                                    @else
                                        {{ $h['kode'] }}
                                    @endif
                                </td>
                                <td>{{ $h['tgl'] }}</td>
                                <td>{{ $h['layanan'] }}<span class="sub">{{ rtrim(rtrim(number_format($h['berat'], 1, ',', '.'), '0'), ',') }} {{ $h['satuan'] ?? (str_contains($h['layanan'], 'Selimut') ? 'pcs' : (str_contains($h['layanan'], 'Sepatu') ? 'pasang' : 'kg')) }}</span></td>
                                <td class="r">{{ $rp($h['total']) }}</td>
                                <td><span class="badge {{ $badge[$h['status']] ?? 'b-gray' }}">{{ $h['status'] }}</span></td>
                                <td class="r">
                                    @if(isset($h['id']) && ($h['lunas'] ?? false))
                                        <a class="btn sec" style="padding:5px 12px;font-size:.78rem" href="{{ route('customer.orders.nota', $h['id']) }}">Cetak PDF</a>
                                    @else
                                        <span class="sub">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="sub">Belum ada riwayat pesanan selesai.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- HARGA --}}
            <section class="panel" id="harga">
                <div class="ph"><h2>Layanan &amp; harga</h2><a href="{{ route('customer.layanan') }}">Lihat semua</a></div>
                @foreach($daftarLayanan as $s)
                    @php $slug = $s['slug'] ?? \Illuminate\Support\Str::slug($s['nama']); @endphp
                    <div class="price" style="align-items:center">
                        <div><b>{{ $s['nama'] }}</b><span>Selesai ± {{ $s['durasi'] }}</span></div>
                        <div style="display:flex;align-items:center;gap:12px">
                            <div class="amt">{{ $rp($s['harga']) }}<span style="display:block;font-weight:400">per {{ $s['satuan'] }}</span></div>
                            <a class="btn sec" style="padding:6px 14px;font-size:.82rem" href="{{ route('customer.orders.create', ['layanan' => $slug]) }}">Pesan</a>
                        </div>
                    </div>
                @endforeach
            </section>
        </div>

        <div class="stack">
            {{-- JADWAL --}}
            @if($jadwal)
                <section class="panel info">
                    <div class="ph"><h2>Jadwal berikutnya</h2></div>
                    <span class="tag">{{ $jadwal['tipe'] }}</span>
                    <b>{{ $jadwal['waktu'] }}</b>
                    <span>{{ $jadwal['alamat'] }}</span>
                </section>
            @endif

            {{-- STEMPEL --}}
            <section class="panel">
                <div class="ph"><h2>Kartu stempel</h2><small>{{ $loyalti['stempel'] }} dari {{ $loyalti['target'] }}</small></div>
                <div class="stamps" aria-label="{{ $loyalti['stempel'] }} dari {{ $loyalti['target'] }} stempel">
                    @for($i = 1; $i <= $loyalti['target']; $i++)
                        <div class="stamp {{ $i <= $loyalti['stempel'] ? 'on' : '' }} {{ $i == $loyalti['target'] ? 'gift' : '' }}">{{ $i == $loyalti['target'] ? '🎁' : $i }}</div>
                    @endfor
                </div>
                <p class="hint">
                    @if($sisaStempel > 0) {{ $sisaStempel }} pesanan lagi untuk dapat cuci gratis 3 kg. @else Selamat, cuci gratis 3 kg sudah bisa Anda tukar di kasir. @endif
                </p>
            </section>

            {{-- PROMO --}}
            @if($promo)
                <section class="panel promo"><h2>{{ $promo['judul'] }}</h2><p>{{ $promo['isi'] }}</p></section>
            @endif

            {{-- DATA DIRI --}}
            <section class="panel">
                <div class="ph"><h2>Data diri</h2>
                    <a href="{{ route('profile.edit') }}">Edit</a></div>
                <dl class="rows">
                    @foreach($fields as $label => $val)
                        <div><dt>{{ $label }}</dt><dd class="{{ $val ? '' : 'none' }}">{{ $val ?: 'Belum diisi' }}</dd></div>
                    @endforeach
                </dl>
                <div class="bar" role="progressbar" aria-valuenow="{{ $kelengkapan }}" aria-valuemin="0" aria-valuemax="100" style="margin-top:14px"><i style="width: {{ $kelengkapan }}%"></i></div>
                <p class="hint">
                    @if($kelengkapan < 100) Data {{ $kelengkapan }}% lengkap. Belum diisi: {{ $missing }}. @else Data Anda sudah lengkap. @endif
                </p>
            </section>

            {{-- MENU --}}
            <section class="panel menu">
                <div class="ph"><h2>Menu cepat</h2></div>
                <a href="{{ route('customer.orders.create') }}">Pesan laundry baru</a>
                <a href="{{ route('customer.orders.index') }}">Pesanan saya</a>
                <a href="{{ route('customer.riwayat') }}">Riwayat pesanan</a>
                <a href="{{ Route::has('profile.edit') ? route('profile.edit') : url('/profile') }}">Kelola akun & kata sandi</a>
                @if(Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
                @endif
            </section>
        </div>
    </div>
</main>

{{-- MODAL DETAIL LAYANAN --}}
<div class="modal-backdrop" id="modalLayanan" role="dialog" aria-modal="true" aria-labelledby="modalJudul" onclick="tutupBackdrop(event)">
    <div class="modal-box">
        <img id="modalGambar" src="" alt="" class="modal-img">
        <div class="modal-body">
            <div class="modal-top">
                <h3 id="modalJudul">Layanan</h3>
                <button type="button" class="modal-close" aria-label="Tutup" onclick="tutupModalLayanan()">✕</button>
            </div>
            <p id="modalDeskripsi" class="modal-desc"></p>
            <div class="modal-spec">
                <span>Estimasi: <strong id="modalDurasi">-</strong></span>
                <span>Tarif: <strong id="modalHarga">-</strong></span>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn sec" onclick="tandaiLayananTerpilih()">Pilih di dasbor</button>
                <a id="modalPesanLink" href="#" class="btn pri">Pesan layanan</a>
            </div>
        </div>
    </div>
</div>

<script>
let layananAktifSlug = null;

function bukaDetailLayanan(item, url, hargaFormatted) {
    layananAktifSlug = item.slug;
    document.getElementById('modalGambar').src = item.gambar;
    document.getElementById('modalGambar').alt = item.nama;
    document.getElementById('modalJudul').textContent = item.nama;
    document.getElementById('modalDeskripsi').textContent = item.deskripsi || 'Layanan laundry profesional dengan penanganan sesuai jenis bahan.';
    document.getElementById('modalDurasi').textContent = item.durasi || '-';
    document.getElementById('modalHarga').textContent = hargaFormatted;
    document.getElementById('modalPesanLink').href = url;
    document.getElementById('modalLayanan').classList.add('open');
}

function tutupModalLayanan() {
    document.getElementById('modalLayanan').classList.remove('open');
}

function tutupBackdrop(e) {
    if (e.target.id === 'modalLayanan') tutupModalLayanan();
}

function tandaiLayananTerpilih() {
    document.querySelectorAll('.svc-card').forEach(el => {
        el.classList.toggle('selected', el.dataset.slug === layananAktifSlug);
    });
    tutupModalLayanan();
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') tutupModalLayanan();
});
</script>

</body>
</html>