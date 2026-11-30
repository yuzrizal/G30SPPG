@extends('layouts.admin')
@section('title', 'Antrean Cucian')

@push('styles')
<style>
.tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.tab{padding:7px 14px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--muted);font:600 .86rem 'Figtree';display:inline-flex;align-items:center;gap:6px}
.tab:hover{background:var(--foam);color:var(--deep)}
.tab.on{background:var(--deep);border-color:var(--deep);color:#fff}
.tab b{font-size:.78rem;padding:1px 7px;border-radius:99px;background:rgba(12,59,92,.08)}
.tab.on b{background:rgba(255,255,255,.2)}

.order{border:1px solid var(--line);border-radius:18px;padding:16px 18px;background:var(--linen)}
.order+.order{margin-top:12px}
.oh{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:16px}
.oh b{color:var(--deep);font-size:1rem}
.oh span{display:block;color:var(--muted);font-size:.85rem}
.oh .eta{text-align:right}
.tag{display:inline-block;margin-left:6px;font-size:.72rem;font-weight:700;padding:1px 8px;border-radius:99px;background:#d6f3f7;color:#0d7686}
.tracker{list-style:none;padding:0;display:grid;grid-template-columns:repeat(5,1fr);gap:4px}
.tracker li{text-align:center;font-size:.76rem;color:var(--muted);position:relative}
.tracker li::before{content:"";display:block;width:26px;height:26px;margin:0 auto 6px;border-radius:50%;background:#fff;border:2px solid var(--line);position:relative;z-index:1}
.tracker li::after{content:"";position:absolute;top:12px;left:calc(50% + 13px);width:calc(100% - 26px + 4px);height:3px;background:var(--line)}
.tracker li:last-child::after{display:none}
.tracker li.done::before{background:var(--aqua);border-color:var(--aqua)}
.tracker li.done::after{background:var(--aqua)}
.tracker li.now::before{border-color:var(--aqua);box-shadow:0 0 0 5px rgba(39,181,201,.25)}
.tracker li.done,.tracker li.now{color:var(--ink);font-weight:600}
.oa{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:14px;padding-top:12px;border-top:1px dashed var(--line)}
.oa form{display:inline}
.b-sun{background:#fff0c7;color:#8a5d00}
.btn.sun{background:var(--sun);color:#3a2a00}
.btn.sun:hover{background:#ffc85a}
.empty{padding:20px;background:var(--foam);border-radius:14px;color:var(--muted);font-size:.92rem;text-align:center}
@media (max-width:560px){.tracker li{font-size:.68rem}.oh .eta{text-align:left}}
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $steps = ['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Siap diambil'];
@endphp

<div class="head">
    <h1>Antrean Cucian</h1>
    <div class="actions">
        <a class="btn sec" href="{{ route('admin.transaksi.index') }}">Semua Transaksi</a>
        <a class="btn pri" href="{{ route('admin.transaksi.create') }}">+ Pesanan baru</a>
    </div>
</div>

<section class="panel">
    <div class="tabs" role="tablist" aria-label="Filter tahap antrean">
        <a class="tab {{ $status === '' ? 'on' : '' }}" href="{{ route('admin.antrean', array_filter(['cari' => $cari])) }}">Semua <b>{{ $ringkas['semua'] }}</b></a>
        <a class="tab {{ $status === 'diterima' ? 'on' : '' }}" href="{{ route('admin.antrean', array_filter(['status' => 'diterima', 'cari' => $cari])) }}">Diterima <b>{{ $ringkas['diterima'] }}</b></a>
        <a class="tab {{ $status === 'dicuci' ? 'on' : '' }}" href="{{ route('admin.antrean', array_filter(['status' => 'dicuci', 'cari' => $cari])) }}">Dicuci <b>{{ $ringkas['dicuci'] }}</b></a>
        <a class="tab {{ $status === 'selesai' ? 'on' : '' }}" href="{{ route('admin.antrean', array_filter(['status' => 'selesai', 'cari' => $cari])) }}">Siap diambil <b>{{ $ringkas['selesai'] }}</b></a>
    </div>

    <form class="toolbar" method="get" action="{{ route('admin.antrean') }}">
        @if($status !== '')
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari kode pesanan atau nama pelanggan" aria-label="Cari antrean">
        <button class="btn sec" type="submit">Cari</button>
        @if($cari !== '' || $status !== '')
            <a class="btn sec" href="{{ route('admin.antrean') }}">Reset</a>
        @endif
    </form>

    @forelse($antrean as $o)
        <div class="order">
            <div class="oh">
                <div>
                    <a href="{{ route('admin.transaksi.show', $o['id']) }}"><b>{{ $o['kode'] }} · {{ $o['pelanggan'] }}</b></a>
                    @if($o['metode'] === 'jemput')
                        <span class="tag">Jemput{{ $o['jadwal'] ? ' · ' . $o['jadwal'] : '' }}</span>
                    @endif
                    <span>{{ $o['layanan'] }} · {{ rtrim(rtrim(number_format($o['berat'], 1, ',', '.'), '0'), ',') }} {{ $o['satuan'] }}</span>
                </div>
                <div class="eta"><b>{{ $rp($o['total']) }}</b><span>Estimasi selesai: {{ $o['estimasi'] }}</span></div>
            </div>
            <ol class="tracker">
                @foreach($steps as $idx => $label)
                    <li class="{{ $idx + 1 < $o['tahap'] ? 'done' : ($idx + 1 === $o['tahap'] ? 'now' : '') }}">{{ $label }}</li>
                @endforeach
            </ol>
            <div class="oa">
                <span class="badge {{ $o['lunas'] ? 'b-green' : 'b-sun' }}">{{ $o['lunas'] ? 'Lunas' : 'Belum bayar' }}</span>
                <div class="actions">
                    <a class="btn sec sm" href="{{ route('admin.transaksi.show', $o['id']) }}">Detail</a>
                    @if($o['next_status'])
                        @if($o['next_status'] === 'diambil' && ! $o['lunas'])
                            <span class="badge b-sun">Menunggu pembayaran pelanggan</span>
                        @else
                            <form method="POST" action="{{ route('admin.transaksi.status', $o['id']) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $o['next_status'] }}">
                                <button class="btn {{ $o['next_status'] === 'diambil' ? 'sun' : 'pri' }} sm" type="submit">{{ $o['next_label'] }}</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="empty">Tidak ada cucian dalam antrean{{ $status !== '' ? ' untuk status ini' : '' }}.</div>
    @endforelse
</section>
@endsection
