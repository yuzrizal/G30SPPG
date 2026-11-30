@extends('layouts.admin')
@section('title', 'Laporan Keuangan')

@push('styles')
<style>
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
.stat{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:16px 20px}
.stat small{color:var(--muted);font-size:.84rem}
.stat strong{display:block;font:800 1.55rem 'Bricolage Grotesque';color:var(--deep);margin:4px 0 2px;line-height:1.15}
.stat span{font-size:.8rem;color:var(--muted)}
.stat.ok strong{color:var(--ok)}
.stat.warn strong{color:var(--danger)}
.btn.sun{background:var(--sun);color:#3a2a00}.btn.sun:hover{background:#ffc85a}
.btn.ok{background:var(--ok);color:#fff}.btn.ok:hover{background:#188158}
.b-sun{background:#fff0c7;color:#8a5d00}
.grid-2{display:grid;grid-template-columns:1fr;gap:20px}
.filter-lbl{display:flex;flex-direction:column;gap:4px;font-size:.78rem;font-weight:700;color:var(--deep)}
.toolbar{align-items:flex-end}
tfoot td{font-weight:800;color:var(--deep);background:var(--foam);border-top:2px solid var(--deep)}
@media (max-width:920px){.stats{grid-template-columns:1fr 1fr}}
@media (max-width:520px){.stats{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $exportQuery = ['dari' => $dari, 'sampai' => $sampai, 'bayar' => $bayar, 'basis' => $basis];
@endphp

<div class="head">
    <div>
        <h1>Laporan Keuangan</h1>
        <span class="sub">Periode {{ $periodeLabel }}</span>
    </div>
    <div class="actions">
        <a class="btn pri" target="_blank" rel="noopener" href="{{ route('admin.laporan.pdf', $exportQuery + ['print' => 1]) }}">Cetak / PDF</a>
        <a class="btn ok" href="{{ route('admin.laporan.excel', $exportQuery) }}">Export Excel (.xlsx)</a>
    </div>
</div>

<section class="stats" aria-label="Ringkasan keuangan">
    <div class="stat ok">
        <small>Pendapatan masuk (Lunas)</small>
        <strong>{{ $rp($ringkas['pendapatan_lunas']) }}</strong>
        <span>{{ $ringkas['jumlah_lunas'] }} transaksi lunas</span>
    </div>
    <div class="stat {{ $ringkas['belum_bayar'] > 0 ? 'warn' : '' }}">
        <small>Belum dibayar (Piutang)</small>
        <strong>{{ $rp($ringkas['belum_bayar']) }}</strong>
        <span>{{ $ringkas['jumlah_belum'] }} transaksi belum lunas</span>
    </div>
    <div class="stat">
        <small>Total nilai transaksi</small>
        <strong>{{ $rp($ringkas['total_nilai']) }}</strong>
        <span>{{ $ringkas['jumlah_transaksi'] }} total pesanan</span>
    </div>
    <div class="stat">
        <small>Rata-rata transaksi</small>
        <strong>{{ $rp($ringkas['jumlah_transaksi'] ? round($ringkas['total_nilai'] / $ringkas['jumlah_transaksi']) : 0) }}</strong>
        <span>Per pesanan pada periode</span>
    </div>
</section>

<div class="grid-2">
    <section class="panel">
        <form class="toolbar" method="get" action="{{ route('admin.laporan.index') }}">
            <label class="filter-lbl">Dari tanggal
                <input type="date" name="dari" value="{{ $dari }}">
            </label>
            <label class="filter-lbl">Sampai tanggal
                <input type="date" name="sampai" value="{{ $sampai }}">
            </label>
            <label class="filter-lbl">Basis tanggal
                <select name="basis">
                    <option value="order" @selected($basis === 'order')>Tanggal order</option>
                    <option value="bayar" @selected($basis === 'bayar')>Tanggal bayar</option>
                </select>
            </label>
            <label class="filter-lbl">Status bayar
                <select name="bayar">
                    <option value="semua" @selected($bayar === 'semua')>Semua</option>
                    <option value="lunas" @selected($bayar === 'lunas')>Lunas saja</option>
                    <option value="belum" @selected($bayar === 'belum')>Belum bayar</option>
                </select>
            </label>
            <button class="btn pri" type="submit">Tampilkan</button>
            <a class="btn sec" href="{{ route('admin.laporan.index') }}">Bulan ini</a>
        </form>

        <h2>Rincian Transaksi</h2>
        <div class="tbl"><table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th class="r">Total</th>
                </tr>
            </thead>
            <tbody>
            @forelse($transaksi as $t)
                <tr>
                    <td class="k"><a href="{{ route('admin.transaksi.show', $t) }}">{{ $t->kode }}</a></td>
                    <td>
                        {{ $t->created_at?->format('d/m/Y H:i') ?? '-' }}
                        @if($t->dibayar_pada)
                            <span class="sub">Bayar: {{ $t->dibayar_pada->format('d/m/Y') }}</span>
                        @endif
                    </td>
                    <td>{{ $t->pelanggan?->nama ?? 'Pelanggan' }}</td>
                    <td>@include('partials.rincian', ['t' => $t])</td>
                    <td>@include('partials.status', ['t' => $t])</td>
                    <td>
                        <span class="badge {{ $t->lunas() ? 'b-green' : 'b-sun' }}">{{ $t->lunas() ? 'Lunas' : 'Belum' }}</span>
                    </td>
                    <td class="r">{{ $rp($t->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
            </tbody>
            @if($transaksi->isNotEmpty())
                <tfoot>
                    <tr>
                        <td colspan="6">TOTAL ({{ $ringkas['jumlah_transaksi'] }} transaksi)</td>
                        <td class="r">{{ $rp($ringkas['total_nilai']) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table></div>
    </section>

    <section class="panel">
        <h2 style="margin-top:0">Rekap per Layanan</h2>
        <div class="tbl"><table>
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th class="r">Jumlah pesanan</th>
                    <th class="r">Total berat / item</th>
                    <th class="r">Total nilai</th>
                </tr>
            </thead>
            <tbody>
            @forelse($rekapLayanan as $r)
                <tr>
                    <td class="k">{{ $r['nama'] }}</td>
                    <td class="r">{{ $r['transaksi'] }}</td>
                    <td class="r">{{ rtrim(rtrim(number_format($r['jumlah'], 2, ',', '.'), '0'), ',') }} {{ $r['satuan'] }}</td>
                    <td class="r">{{ $rp($r['subtotal']) }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada data layanan pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </section>
</div>
@endsection
