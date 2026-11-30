{{-- resources/views/customer/orders/nota.blade.php --}}
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $lunas = $order->lunas();
    $statusLabel = \App\Models\Transaksi::STATUS[$order->status] ?? ucfirst((string) $order->status);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Nota {{ $order->kode }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--deep:#0c3b5c;--ink:#14283a;--muted:#5d7488;--aqua:#27b5c9;--foam:#eaf7fa;--linen:#f4f8fa;--card:#fff;--line:#dbe8ee;--sun:#f5b83d;--ok:#1f9d6b;--danger:#d6453d}
*{box-sizing:border-box;margin:0}
body{font-family:'Figtree',system-ui,sans-serif;color:var(--ink);background:var(--linen);line-height:1.55;padding:24px 16px 48px}
h1,h2,h3{font-family:'Bricolage Grotesque',sans-serif;letter-spacing:-.02em}
a{color:inherit;text-decoration:none}

.wrap{max-width:780px;margin:auto}
.toolbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
.btns{display:flex;gap:10px;flex-wrap:wrap}
.btn{padding:10px 18px;border-radius:999px;font:700 .9rem 'Figtree';border:0;cursor:pointer;display:inline-flex;align-items:center;gap:8px}
.btn.sun{background:var(--sun);color:#3a2a00} .btn.sun:hover{background:#ffc85a}
.btn.pri{background:var(--deep);color:#fff} .btn.pri:hover{background:#092f4a}
.btn.sec{background:#fff;color:var(--deep);border:1px solid var(--line)} .btn.sec:hover{background:var(--foam)}

.notice{margin-bottom:18px;display:flex;gap:12px;align-items:center;padding:13px 18px;border-radius:16px;font-weight:600;font-size:.94rem;background:#d9f3e7;border:1px solid #a8dfc5;color:#145c3f}

.sheet{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:32px 36px;box-shadow:0 12px 32px rgba(12,59,92,.06)}
.nota-head{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;flex-wrap:wrap;padding-bottom:22px;border-bottom:2px solid var(--line)}
.brand{display:flex;align-items:center;gap:12px}
.brand svg{width:40px;height:40px}
.brand h1{font-size:1.5rem;color:var(--deep);line-height:1.1}
.brand span{font-size:.85rem;color:var(--muted)}
.nota-code{text-align:right}
.nota-code small{display:block;color:var(--muted);font-size:.8rem}
.nota-code strong{display:block;font:800 1.4rem 'Bricolage Grotesque';color:var(--deep);margin:2px 0 6px}
.stamp{display:inline-block;padding:4px 14px;border-radius:99px;font-size:.8rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
.stamp.paid{background:#d9f3e7;color:var(--ok);border:1px solid #a8dfc5}
.stamp.unpaid{background:#fff6dc;color:#8a5d00;border:1px solid #f0d28a}

.meta-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;padding:20px 0;border-bottom:1px solid var(--line);font-size:.92rem}
.meta-box h2{font-size:.82rem;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);margin-bottom:8px;font-family:'Figtree',sans-serif}
.meta-box p{margin:2px 0}
.meta-box b{color:var(--deep)}

table{width:100%;border-collapse:collapse;margin-top:20px}
th{text-align:left;font-size:.8rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.03em;padding:0 10px 10px;border-bottom:1px solid var(--line)}
td{padding:12px 10px;border-bottom:1px solid var(--line);font-size:.92rem;vertical-align:top}
th.r,td.r{text-align:right;white-space:nowrap}
.sub{display:block;color:var(--muted);font-size:.8rem}
tfoot td{border-bottom:0;border-top:2px solid var(--deep);padding-top:14px;font-weight:800;font-size:1.1rem;color:var(--deep)}

.catatan{margin-top:18px;padding:12px 16px;background:var(--linen);border:1px solid var(--line);border-radius:12px;font-size:.88rem;color:var(--ink)}
.nota-foot{margin-top:26px;padding-top:16px;border-top:1px dashed var(--line);display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;font-size:.82rem;color:var(--muted)}

@media (max-width:600px){
 .sheet{padding:22px 18px}
 .nota-code{text-align:left}
 .meta-grid{grid-template-columns:1fr}
}

@media print{
 @page{size:A4;margin:14mm}
 body{background:#fff;padding:0}
 .no-print{display:none !important}
 .sheet{border:0;border-radius:0;box-shadow:none;padding:0}
}
</style>
</head>
<body>

<div class="wrap">
    <div class="toolbar no-print">
        <div class="btns">
            <a href="{{ route('customer.dashboard') }}" class="btn sec">&larr; Dasbor</a>
            <a href="{{ route('customer.orders.index') }}" class="btn sec">Pesanan saya</a>
            <a href="{{ route('customer.orders.show', $order) }}" class="btn sec">Detail</a>
        </div>
        <div class="btns">
            @if(! $lunas && $order->status === 'selesai')
                <form method="POST" action="{{ route('customer.orders.bayar', $order) }}" onsubmit="return confirm('Konfirmasi pembayaran sebesar {{ $rp($order->total) }}?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn sun">Bayar sekarang</button>
                </form>
            @endif
            <button type="button" class="btn pri" onclick="window.print()">Print / Simpan PDF</button>
        </div>
    </div>

    @if(session('success'))
        <div class="notice no-print" role="status"><span aria-hidden="true">✓</span><div>{{ session('success') }}</div></div>
    @endif

    <article class="sheet">
        <header class="nota-head">
            <div class="brand">
                <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#0c3b5c"/><circle cx="20" cy="22" r="9.5" fill="#27b5c9" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
                <div>
                    <h1>Laundry</h1>
                    <span>Nota Transaksi &amp; Bukti Pembayaran</span>
                </div>
            </div>
            <div class="nota-code">
                <small>Nomor Nota</small>
                <strong>{{ $order->kode }}</strong>
                <span class="stamp {{ $lunas ? 'paid' : 'unpaid' }}">{{ $lunas ? 'Lunas' : 'Belum Lunas' }}</span>
            </div>
        </header>

        <section class="meta-grid">
            <div class="meta-box">
                <h2>Pelanggan</h2>
                <p><b>{{ $order->pelanggan?->nama ?? auth()->user()?->name }}</b></p>
                <p>Telp: {{ $order->pelanggan?->telepon ?: '-' }}</p>
                <p>Metode: {{ $order->metode === 'jemput' ? 'Dijemput kurir' : 'Antar sendiri' }}</p>
                @if($order->metode === 'jemput' && $order->alamat_jemput)
                    <p>Alamat: {{ $order->alamat_jemput }}</p>
                @endif
            </div>
            <div class="meta-box">
                <h2>Waktu &amp; Status</h2>
                <p>Tanggal masuk: <b>{{ $order->created_at?->locale('id')->translatedFormat('d M Y, H.i') }}</b></p>
                <p>Status cucian: <b>{{ $statusLabel }}</b></p>
                <p>Estimasi selesai: {{ optional($order->estimasi_selesai)->locale('id')->translatedFormat('d M Y, H.i') ?? '-' }}</p>
                @if($lunas)
                    <p>Dibayar pada: <b>{{ $order->dibayar_pada->locale('id')->translatedFormat('d M Y, H.i') }}</b></p>
                @endif
            </div>
        </section>

        <table>
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Jumlah</th>
                    <th class="r">Tarif</th>
                    <th class="r">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->detail as $d)
                    <tr>
                        <td>
                            <b>{{ $d->layanan?->nama ?? '-' }}</b>
                            @if($d->bahan || $d->keterangan)
                                <span class="sub">
                                    {{ $d->bahan ? 'Bahan: ' . $d->bahan : '' }}{{ $d->bahan && $d->keterangan ? ' · ' : '' }}{{ $d->keterangan }}
                                </span>
                            @endif
                        </td>
                        <td>{{ rtrim(rtrim(number_format((float) $d->jumlah, 2, ',', '.'), '0'), ',') }} {{ $d->layanan?->satuan }}</td>
                        <td class="r">{{ $rp($d->tarif) }}</td>
                        <td class="r">{{ $rp($d->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="r">Total Pembayaran</td>
                    <td class="r">{{ $rp($order->total) }}</td>
                </tr>
            </tfoot>
        </table>

        @if($order->catatan)
            <div class="catatan"><b>Catatan:</b> {{ $order->catatan }}</div>
        @endif

        <footer class="nota-foot">
            <span>Terima kasih telah menggunakan layanan Laundry kami.</span>
            <span>Dicetak: {{ now()->locale('id')->translatedFormat('d M Y, H.i') }}</span>
        </footer>
    </article>
</div>

</body>
</html>
