@extends('layouts.admin')
@section('title', 'Stok Bahan')

@push('styles')
<style>
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:18px}
.stat{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:16px 20px}
.stat small{color:var(--muted);font-size:.84rem}
.stat strong{display:block;font:800 1.65rem 'Bricolage Grotesque';color:var(--deep);margin-top:4px;line-height:1.15}
.stat.alert strong{color:var(--danger)}
.bar{height:8px;border-radius:99px;background:var(--foam);overflow:hidden;margin-top:6px;max-width:160px}
.bar i{display:block;height:100%;background:var(--ok);border-radius:inherit}
.bar i.low{background:var(--danger)}
.adj{display:inline-flex;align-items:center;gap:6px}
.adj form{display:inline}
.btn-mini{width:28px;height:28px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--deep);font:700 .95rem 'Figtree';cursor:pointer;display:inline-grid;place-items:center;line-height:1}
.btn-mini:hover{background:var(--foam)}
@media (max-width:720px){.stats{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
@php
    $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
@endphp

<div class="head">
    <h1>Stok Bahan Laundry</h1>
    <div class="actions">
        <a class="btn pri" href="{{ route('admin.stok.create') }}">+ Tambah bahan</a>
    </div>
</div>

<section class="stats" aria-label="Ringkasan stok">
    <div class="stat"><small>Total jenis bahan</small><strong>{{ $ringkas['total'] }}</strong></div>
    <div class="stat {{ $ringkas['menipis'] ? 'alert' : '' }}"><small>Stok menipis</small><strong>{{ $ringkas['menipis'] }}</strong></div>
    <div class="stat"><small>Stok aman</small><strong>{{ $ringkas['aman'] }}</strong></div>
</section>

<section class="panel">
    <form class="toolbar" method="get" action="{{ route('admin.stok.index') }}">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau keterangan bahan" aria-label="Cari stok">
        <select name="filter" aria-label="Filter status stok">
            <option value="">Semua kondisi</option>
            <option value="menipis" @selected($filter === 'menipis')>Stok menipis</option>
            <option value="aman" @selected($filter === 'aman')>Stok aman</option>
        </select>
        <button class="btn sec" type="submit">Terapkan</button>
        @if($cari !== '' || $filter !== '')
            <a class="btn sec" href="{{ route('admin.stok.index') }}">Reset</a>
        @endif
    </form>

    <div class="tbl"><table>
        <thead>
            <tr>
                <th>Bahan</th>
                <th>Sisa stok</th>
                <th>Batas minimum</th>
                <th>Status</th>
                <th>Penyesuaian cepat</th>
                <th class="r">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($stok as $s)
            @php
                $low = $s->menipis();
                $pct = min(100, round($s->sisa / max(1, $s->min * 2) * 100));
            @endphp
            <tr>
                <td class="k">
                    {{ $s->nama }}
                    @if($s->keterangan)
                        <span class="sub">{{ $s->keterangan }}</span>
                    @endif
                </td>
                <td>
                    <b>{{ $fmt($s->sisa) }} {{ $s->satuan }}</b>
                    <div class="bar"><i class="{{ $low ? 'low' : '' }}" style="width:{{ $pct }}%"></i></div>
                </td>
                <td>{{ $fmt($s->min) }} {{ $s->satuan }}</td>
                <td>
                    <span class="badge {{ $low ? 'b-red' : 'b-green' }}">{{ $low ? 'Menipis' : 'Aman' }}</span>
                </td>
                <td>
                    <div class="adj">
                        <form method="POST" action="{{ route('admin.stok.sesuaikan', $s) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="delta" value="-1">
                            <button type="submit" class="btn-mini" title="Kurangi 1 {{ $s->satuan }}">-</button>
                        </form>
                        <form method="POST" action="{{ route('admin.stok.sesuaikan', $s) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="delta" value="1">
                            <button type="submit" class="btn-mini" title="Tambah 1 {{ $s->satuan }}">+</button>
                        </form>
                        <form method="POST" action="{{ route('admin.stok.sesuaikan', $s) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="delta" value="5">
                            <button type="submit" class="btn sec sm" title="Tambah 5 {{ $s->satuan }}">+5</button>
                        </form>
                    </div>
                </td>
                <td>
                    <div class="aksi">
                        <a class="btn sec sm" href="{{ route('admin.stok.edit', $s) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.stok.destroy', $s) }}" onsubmit="return confirm('Hapus stok bahan {{ $s->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn del sm" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada data stok bahan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
