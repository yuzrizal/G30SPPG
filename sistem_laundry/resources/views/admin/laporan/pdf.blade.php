@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $exportQuery = ['dari' => $dari, 'sampai' => $sampai, 'bayar' => $bayar, 'basis' => $basis];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan Keuangan {{ $periodeLabel }}</title>
<style>
:root{--deep:#0c3b5c;--ink:#14283a;--muted:#5d7488;--foam:#eaf7fa;--linen:#f4f8fa;--line:#dbe8ee;--ok:#1f9d6b;--danger:#d6453d}
*{box-sizing:border-box;margin:0}
body{font-family:system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;color:var(--ink);background:var(--linen);line-height:1.5;padding:24px 16px 48px}
.wrap{max-width:920px;margin:auto}
.toolbar{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:18px}
.btns{display:flex;gap:10px;flex-wrap:wrap}
.btn{padding:9px 16px;border-radius:999px;font:700 .88rem inherit;border:0;cursor:pointer;text-decoration:none;display:inline-block}
.btn.pri{background:var(--deep);color:#fff}
.btn.sec{background:#fff;color:var(--deep);border:1px solid var(--line)}
.btn.ok{background:var(--ok);color:#fff}
.sheet{background:#fff;border:1px solid var(--line);border-radius:20px;padding:30px 34px}
.head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;padding-bottom:18px;border-bottom:2px solid var(--deep);margin-bottom:20px}
.head h1{font-size:1.45rem;color:var(--deep)}
.head p{font-size:.88rem;color:var(--muted)}
.meta{text-align:right;font-size:.84rem;color:var(--muted)}
.meta strong{display:block;color:var(--deep);font-size:.95rem}
.sum{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:22px}
.box{border:1px solid var(--line);border-radius:12px;padding:12px 14px;background:var(--linen)}
.box small{display:block;color:var(--muted);font-size:.76rem}
.box strong{display:block;font-size:1.1rem;color:var(--deep);margin-top:2px}
.box.ok strong{color:var(--ok)}
.box.warn strong{color:var(--danger)}
h2{font-size:1rem;color:var(--deep);margin:18px 0 10px}
table{width:100%;border-collapse:collapse;font-size:.86rem}
th{text-align:left;font-size:.76rem;text-transform:uppercase;letter-spacing:.03em;color:var(--muted);padding:8px;border-bottom:1.5px solid var(--line)}
td{padding:9px 8px;border-bottom:1px solid var(--line);vertical-align:top}
th.r,td.r{text-align:right;white-space:nowrap}
tfoot td{font-weight:800;color:var(--deep);border-top:2px solid var(--deep);border-bottom:0;background:var(--foam)}
.foot{margin-top:24px;padding-top:14px;border-top:1px dashed var(--line);display:flex;justify-content:space-between;font-size:.8rem;color:var(--muted)}
@media print{
 @page{size:A4;margin:12mm}
 body{background:#fff;padding:0}
 .no-print{display:none !important}
 .sheet{border:0;border-radius:0;padding:0}
}
</style>
</head>
<body>
<div class="wrap">
    <div class="toolbar no-print">
        <a class="btn sec" href="{{ route('admin.laporan.index', $exportQuery) }}">&larr; Kembali ke Laporan</a>
        <div class="btns">
            <a class="btn ok" href="{{ route('admin.laporan.excel', $exportQuery) }}">Export Excel (.xlsx)</a>
            <button type="button" class="btn pri" onclick="window.print()">Print / Simpan PDF</button>
        </div>
    </div>

    <article class="sheet">
        <header class="head">
            <div>
                <h1>Laporan Keuangan Laundry</h1>
                <p>Periode: {{ $periodeLabel }}</p>
                <p>Basis: {{ $basis === 'bayar' ? 'Tanggal Pembayaran' : 'Tanggal Order' }} · Status Bayar: {{ ucfirst($bayar) }}</p>
            </div>
            <div class="meta">
                <strong>Laundry Admin</strong>
                <span>Dicetak: {{ now()->locale('id')->translatedFormat('d M Y, H.i') }}</span>
            </div>
        </header>

        <section class="sum">
            <div class="box ok"><small>Pendapatan Lunas</small><strong>{{ $rp($ringkas['pendapatan_lunas']) }}</strong></div>
            <div class="box {{ $ringkas['belum_bayar'] > 0 ? 'warn' : '' }}"><small>Belum Dibayar</small><strong>{{ $rp($ringkas['belum_bayar']) }}</strong></div>
            <div class="box"><small>Total Nilai Transaksi</small><strong>{{ $rp($ringkas['total_nilai']) }}</strong></div>
            <div class="box"><small>Jumlah Transaksi</small><strong>{{ $ringkas['jumlah_transaksi'] }}</strong></div>
        </section>

        <h2>Rincian Transaksi</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th>Bayar</th>
                    <th class="r">Total</th>
                </tr>
            </thead>
            <tbody>
            @forelse($transaksi as $idx => $t)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><b>{{ $t->kode }}</b></td>
                    <td>{{ $t->created_at?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $t->pelanggan?->nama ?? 'Pelanggan' }}</td>
                    <td>{{ $t->detail->map(fn ($d) => ($d->layanan?->nama ?? '-') . ' (' . rtrim(rtrim(number_format((float) $d->jumlah, 2, ',', '.'), '0'), ',') . ' ' . ($d->layanan?->satuan ?? '') . ')')->implode(', ') ?: '-' }}</td>
                    <td>{{ \App\Models\Transaksi::STATUS[$t->status] ?? ucfirst($t->status) }}</td>
                    <td>{{ $t->lunas() ? 'Lunas' : 'Belum' }}</td>
                    <td class="r">{{ $rp($t->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
            </tbody>
            @if($transaksi->isNotEmpty())
                <tfoot>
                    <tr>
                        <td colspan="7">TOTAL ({{ $ringkas['jumlah_transaksi'] }} transaksi)</td>
                        <td class="r">{{ $rp($ringkas['total_nilai']) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>

        @if($rekapLayanan->isNotEmpty())
            <h2>Rekap per Layanan</h2>
            <table>
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th class="r">Pesanan</th>
                        <th class="r">Total Volume</th>
                        <th class="r">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($rekapLayanan as $r)
                    <tr>
                        <td>{{ $r['nama'] }}</td>
                        <td class="r">{{ $r['transaksi'] }}</td>
                        <td class="r">{{ rtrim(rtrim(number_format($r['jumlah'], 2, ',', '.'), '0'), ',') }} {{ $r['satuan'] }}</td>
                        <td class="r">{{ $rp($r['subtotal']) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif

        <footer class="foot">
            <span>Sistem Manajemen Laundry</span>
            <span>{{ auth()->user()->name ?? 'Admin' }}</span>
        </footer>
    </article>
</div>
@if(!empty($autoPrint))
<script>window.addEventListener('load', () => setTimeout(() => window.print(), 200));</script>
@endif
</body>
</html>
