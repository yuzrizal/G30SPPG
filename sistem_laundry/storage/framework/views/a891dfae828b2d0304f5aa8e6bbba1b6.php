
<?php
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
    $daftarLayanan = $daftarLayanan ?? [
        ['nama'=>'Cuci Kering','harga'=>6000,'satuan'=>'kg','durasi'=>'2 hari'],
        ['nama'=>'Cuci + Setrika','harga'=>9000,'satuan'=>'kg','durasi'=>'2 hari'],
        ['nama'=>'Express 6 Jam','harga'=>15000,'satuan'=>'kg','durasi'=>'6 jam'],
        ['nama'=>'Selimut & Bedcover','harga'=>45000,'satuan'=>'pcs','durasi'=>'3 hari'],
        ['nama'=>'Sepatu','harga'=>35000,'satuan'=>'pasang','durasi'=>'3 hari'],
    ];
    $jadwal = $jadwal ?? ['tipe'=>'Jemput', 'waktu'=>'Senin, 30 Nov 2026 · 09.30', 'alamat'=>'Jl. Diponegoro 21, Salatiga'];
    $loyalti = $loyalti ?? ['stempel'=>7, 'target'=>10];
    $promo = $promo ?? ['judul'=>'Diskon 15% untuk cuci selimut', 'isi'=>'Berlaku sampai 7 Desember 2026. Tunjukkan kode SELIMUT15 ke kasir.'];

    $steps = ['Diterima','Dicuci','Dikeringkan','Disetrika','Siap diambil'];
    $badge = ['Diterima'=>'b-gray','Dicuci'=>'b-blue','Dikeringkan'=>'b-aqua','Disetrika'=>'b-violet','Siap diambil'=>'b-green','Selesai'=>'b-gray','Dibatalkan'=>'b-red'];
    $belumBayar = collect($siapDiambil)->where('lunas', false)->sum('total');

    $jam = (int) now()->format('H');
    $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
    $hari = Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $inisial = strtoupper(mb_substr($user->name ?? 'P', 0, 1));
    $sisaStempel = max(0, $loyalti['target'] - $loyalti['stempel']);
?>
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
.price:first-of-type{border-top:0}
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
.bar i{display:block;height:100%;width:<?php echo e($kelengkapan); ?>%;background:linear-gradient(90deg,var(--aqua),var(--sun));border-radius:inherit}
.hint{color:var(--muted);font-size:.88rem}
.menu a,.menu button{display:block;width:100%;text-align:center;padding:11px;border-radius:10px;font:600 .92rem 'Figtree';cursor:pointer}
.menu a{background:var(--foam);color:var(--deep);border:1px solid var(--line);margin-bottom:10px}.menu a:hover{background:#d9f0f5}
.menu button{background:#fff;color:var(--danger);border:1px solid #f1c4c1}.menu button:hover{background:#fff1f0}

@media (max-width:900px){
 .hero{grid-template-columns:1fr;padding:28px 24px}.porthole{order:-1;width:130px;height:130px;border-width:8px;margin:0}
 .stats{grid-template-columns:1fr 1fr}.r1,.r2{grid-template-columns:1fr}.links{display:none}}
@media (max-width:520px){
 .stats{grid-template-columns:1fr}.user span{display:none}.panel{padding:18px}
 .tracker li{font-size:.68rem}.oh .eta{text-align:left}}
</style>
</head>
<body>

<header class="nav"><div class="nav-in">
    <a href="<?php echo e(url('/customer/dashboard')); ?>" class="brand">
        <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#0c3b5c"/><circle cx="20" cy="22" r="9.5" fill="#27b5c9" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
        Laundry
    </a>
    <nav class="links" aria-label="Menu utama">
        <a class="on" href="#">Dasbor</a>
        <a href="#pesanan">Pesanan saya</a>
        <a href="#harga">Layanan &amp; harga</a>
        <a href="#riwayat">Riwayat</a>
        <a href="<?php echo e(route('laporan.transaksi')); ?>">Laporan PDF</a>
    </nav>
    <div class="user"><span><?php echo e($user->name); ?></span><div class="avatar"><?php echo e($inisial); ?></div></div>
</div></header>

<main class="wrap">
    <?php if($demo): ?>
        <div class="demo">Data pesanan pada halaman ini masih contoh. Kirim data asli dari controller agar sesuai akun pelanggan.</div>
    <?php endif; ?>

    
    <section class="hero">
        <div>
            <div class="date"><?php echo e($hari); ?></div>
            <h1><?php echo e($salam); ?>, <?php echo e($nama); ?>.</h1>
            <p>
                <?php if(count($pesananAktif)): ?>
                    <?php echo e(count($pesananAktif)); ?> cucian sedang diproses. Cucian terdekat selesai <?php echo e(strtolower($pesananAktif[0]['estimasi'])); ?>.
                <?php else: ?>
                    Belum ada cucian yang berjalan. Pesan jemput cucian dan kami urus sisanya.
                <?php endif; ?>
            </p>
            <div class="btns">
                <a class="btn sun" href="#">Pesan jemput cucian</a>
                <a class="btn ghost" href="#harga">Lihat harga</a>
            </div>
        </div>
        <div class="porthole" aria-hidden="true"><div class="water"></div><div class="water b"></div><span class="bubble"></span><span class="bubble"></span><span class="bubble"></span></div>
    </section>

    <?php if (! ($verified)): ?>
        <div class="notice n-warn" role="alert"><span aria-hidden="true">⚠️</span><div>Verifikasi email Anda terlebih dahulu untuk melihat data pelanggan.</div></div>
    <?php endif; ?>
    <?php if($belumBayar > 0): ?>
        <div class="notice n-pay" role="alert"><span aria-hidden="true">💳</span><div>Ada cucian siap diambil dengan tagihan <b><?php echo e($rp($belumBayar)); ?></b>. Bayar saat pengambilan di kasir.</div></div>
    <?php endif; ?>

    
    <section class="stats" aria-label="Ringkasan">
        <div class="stat"><small>Total pesanan</small><strong><?php echo e($ringkasan['total_pesanan']); ?></strong><span>Sejak <?php echo e($tglDaftar ?? 'bergabung'); ?></span></div>
        <div class="stat"><small>Sedang diproses</small><strong><?php echo e($ringkasan['diproses']); ?></strong><span>Cucian aktif</span></div>
        <div class="stat"><small>Siap diambil</small><strong><?php echo e($ringkasan['siap_diambil']); ?></strong><span>Menunggu Anda</span></div>
        <div class="stat"><small>Total belanja</small><strong><?php echo e($rp($ringkasan['total_belanja'])); ?></strong><span>Seluruh pesanan selesai</span></div>
    </section>

    <div class="row r1">
        <div class="stack">
            
            <section class="panel" id="pesanan">
                <div class="ph"><h2>Cucian sedang berjalan</h2><small><?php echo e(count($pesananAktif)); ?> pesanan</small></div>
                <?php $__empty_1 = true; $__currentLoopData = $pesananAktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="order">
                        <div class="oh">
                            <div><b><?php echo e($o['kode']); ?></b><span><?php echo e($o['layanan']); ?> · <?php echo e(rtrim(rtrim(number_format($o['berat'], 1, ',', '.'), '0'), ',')); ?> <?php echo e(str_contains($o['layanan'], 'Selimut') ? 'pcs' : 'kg'); ?></span></div>
                            <div class="eta"><b><?php echo e($rp($o['total'])); ?></b><span>Selesai: <?php echo e($o['estimasi']); ?></span></div>
                        </div>
                        <ol class="tracker">
                            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="<?php echo e($i + 1 < $o['tahap'] ? 'done' : ($i + 1 == $o['tahap'] ? 'now' : '')); ?>"><?php echo e($label); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty">Belum ada cucian aktif. Setelah Anda memesan, tahapan cucian akan tampil di sini.</div>
                <?php endif; ?>
            </section>

            
            <section class="panel" id="riwayat">
                <div class="ph"><h2>Riwayat pesanan</h2><a href="#">Lihat semua</a></div>
                <div class="tbl">
                    <table>
                        <thead><tr><th>Kode</th><th>Tanggal</th><th>Layanan</th><th class="r">Total</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="k"><?php echo e($h['kode']); ?></td>
                                <td><?php echo e($h['tgl']); ?></td>
                                <td><?php echo e($h['layanan']); ?><span class="sub"><?php echo e(rtrim(rtrim(number_format($h['berat'], 1, ',', '.'), '0'), ',')); ?> <?php echo e(str_contains($h['layanan'], 'Selimut') ? 'pcs' : (str_contains($h['layanan'], 'Sepatu') ? 'pasang' : 'kg')); ?></span></td>
                                <td class="r"><?php echo e($rp($h['total'])); ?></td>
                                <td><span class="badge <?php echo e($badge[$h['status']] ?? 'b-gray'); ?>"><?php echo e($h['status']); ?></span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="sub">Belum ada riwayat pesanan.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            
            <section class="panel" id="harga">
                <div class="ph"><h2>Layanan &amp; harga</h2><small>Dihitung per satuan</small></div>
                <?php $__currentLoopData = $daftarLayanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="price">
                        <div><b><?php echo e($s['nama']); ?></b><span>Selesai ± <?php echo e($s['durasi']); ?></span></div>
                        <div class="amt"><?php echo e($rp($s['harga'])); ?><span style="display:block;font-weight:400">per <?php echo e($s['satuan']); ?></span></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </section>
        </div>

        <div class="stack">
            
            <section class="panel info">
                <div class="ph"><h2>Jadwal berikutnya</h2></div>
                <?php if($jadwal): ?>
                    <span class="tag"><?php echo e($jadwal['tipe']); ?></span>
                    <b><?php echo e($jadwal['waktu']); ?></b>
                    <span><?php echo e($jadwal['alamat']); ?></span>
                <?php else: ?>
                    <div class="empty">Tidak ada jadwal jemput atau antar.</div>
                <?php endif; ?>
            </section>

            
            <section class="panel">
                <div class="ph"><h2>Kartu stempel</h2><small><?php echo e($loyalti['stempel']); ?> dari <?php echo e($loyalti['target']); ?></small></div>
                <div class="stamps" aria-label="<?php echo e($loyalti['stempel']); ?> dari <?php echo e($loyalti['target']); ?> stempel">
                    <?php for($i = 1; $i <= $loyalti['target']; $i++): ?>
                        <div class="stamp <?php echo e($i <= $loyalti['stempel'] ? 'on' : ''); ?> <?php echo e($i == $loyalti['target'] ? 'gift' : ''); ?>"><?php echo e($i == $loyalti['target'] ? '🎁' : $i); ?></div>
                    <?php endfor; ?>
                </div>
                <p class="hint">
                    <?php if($sisaStempel > 0): ?> <?php echo e($sisaStempel); ?> pesanan lagi untuk dapat cuci gratis 3 kg. <?php else: ?> Selamat, cuci gratis 3 kg sudah bisa Anda tukar di kasir. <?php endif; ?>
                </p>
            </section>

            
            <?php if($promo): ?>
                <section class="panel promo"><h2><?php echo e($promo['judul']); ?></h2><p><?php echo e($promo['isi']); ?></p></section>
            <?php endif; ?>

            
            <section class="panel">
                <div class="ph"><h2>Data diri</h2>
                    <a href="<?php echo e(Route::has('customer.profile.edit') ? route('customer.profile.edit') : url('/profile')); ?>">Edit</a></div>
                <dl class="rows">
                    <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><dt><?php echo e($label); ?></dt><dd class="<?php echo e($val ? '' : 'none'); ?>"><?php echo e($val ?: 'Belum diisi'); ?></dd></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </dl>
                <div class="bar" role="progressbar" aria-valuenow="<?php echo e($kelengkapan); ?>" aria-valuemin="0" aria-valuemax="100" style="margin-top:14px"><i></i></div>
                <p class="hint">
                    <?php if($kelengkapan < 100): ?> Data <?php echo e($kelengkapan); ?>% lengkap. Belum diisi: <?php echo e($missing); ?>. <?php else: ?> Data Anda sudah lengkap. <?php endif; ?>
                </p>
            </section>

            
            <section class="panel menu">
                <div class="ph"><h2>Menu cepat</h2></div>
                <a href="<?php echo e(Route::has('profile.edit') ? route('profile.edit') : url('/profile')); ?>">Kelola akun &amp; kata sandi</a>
                <?php if(Route::has('logout')): ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button type="submit">Keluar</button></form>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\TAS_PW_DOSEN\G30SPPG\sistem_laundry\resources\views/customer/dashboard.blade.php ENDPATH**/ ?>