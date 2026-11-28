@extends('layouts.admin')
@section('title', 'Dasbor')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    // null = kemarin nol, jadi persentase tidak bisa dihitung
    $delta = fn ($now, $prev) => $prev > 0 ? (int) round(($now - $prev) / $prev * 100) : null;
    $singkat = fn ($n) => $n >= 1000000
        ? number_format($n / 1000000, 1, ',', '.') . ' jt'
        : ($n >= 1000 ? number_format($n / 1000, 0, ',', '.') . ' rb' : number_format($n, 0, ',', '.'));
    $dOrder = $delta($kpi['pesanan_hari_ini'], $kpi['pesanan_kemarin']);
    $dRev = $delta($kpi['pendapatan_hari_ini'], $kpi['pendapatan_kemarin']);
    $maxRev = max(1, collect($pendapatanMingguan)->max('nilai'));
    $totalMinggu = collect($pendapatanMingguan)->sum('nilai');
    $maxTahap = max(1, collect($tahap)->max());
    $maxLayanan = max(1, collect($layananPopuler)->max('jumlah'));
    $jam = (int) now()->format('H');
    $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
    $hari = now()->locale('id')->translatedFormat('l, d F Y');
    $user = auth()->user();
@endphp

    <div class="head">
        <div>
            <small>{{ $hari }}</small>
            <h1>{{ $salam }}, {{ $user->name }}.</h1>
        </div>
        <div class="actions">
            <a class="btn sec" href="{{ route('admin.pelanggan.create') }}">Tambah pelanggan</a>
            <a class="btn pri" href="{{ route('admin.transaksi.create') }}">Pesanan baru</a>
        </div>
    </div>

    {{-- KPI --}}
    <section class="kpis" aria-label="Ringkasan hari ini">
        <div class="kpi hero">
            <small>Pendapatan hari ini</small>
            <strong>{{ $rp($kpi['pendapatan_hari_ini']) }}</strong>
            <span>
                @if(is_null($dRev))
                    Kemarin belum ada data
                @elseif($dRev === 0)
                    Hampir sama dengan kemarin
                @else
                    <b class="{{ $dRev > 0 ? 'up' : 'down' }}">{{ $dRev > 0 ? '▲' : '▼' }} {{ abs($dRev) }}%</b> dari kemarin
                @endif
            </span>
        </div>
        <div class="kpi">
            <small>Pesanan masuk hari ini</small>
            <strong>{{ $kpi['pesanan_hari_ini'] }}</strong>
            <span>
                @if(is_null($dOrder))
                    Kemarin belum ada data
                @elseif($dOrder === 0)
                    Hampir sama dengan kemarin
                @else
                    <b class="{{ $dOrder > 0 ? 'up' : 'down' }}">{{ $dOrder > 0 ? '▲' : '▼' }} {{ abs($dOrder) }}%</b> dari kemarin
                @endif
            </span>
        </div>
        <div class="kpi">
            <small>Sedang diproses</small>
            <strong>{{ $kpi['diproses'] }}</strong>
            <span>Diterima dan dicuci</span>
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
                @foreach($pendapatanMingguan as $d)
                    <div class="col {{ $loop->last ? 'today' : '' }}">
                        <b>{{ $singkat($d['nilai']) }}</b>
                        <i title="{{ $rp($d['nilai']) }}" style="flex-shrink:0;min-height:4px;height:calc((100% - 52px) * {{ round($d['nilai'] / $maxRev, 4) }})"></i>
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
            <div class="ph"><h2>Pesanan terbaru</h2><a href="{{ route('admin.transaksi.index') }}">Lihat semua</a></div>
            <div class="tbl">
                <table>
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th class="r">Total</th><th>Status</th><th>Estimasi</th></tr></thead>
                    <tbody>
                    @forelse($pesananTerbaru as $o)
                        <tr>
                            <td class="k"><a href="{{ route('admin.transaksi.show', $o) }}">{{ $o->kode }}</a></td>
                            <td>{{ $o->pelanggan->nama }}</td>
                            <td>@include('partials.rincian', ['t' => $o])</td>
                            <td class="r">{{ $rp($o->total) }}@unless($o->lunas())<span class="sub unpaid">Belum lunas</span>@endunless</td>
                            <td>@include('partials.status', ['t' => $o])</td>
                            <td>{{ $o->estimasi_selesai?->format('d/m H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada transaksi.</td></tr>
                    @endforelse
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
    <div class="row r1">
        <section class="panel">
            <div class="ph"><h2>Layanan terpopuler</h2><small>Bulan ini</small></div>
            @forelse($layananPopuler as $s)
                <div class="svc">
                    <span>{{ $s['nama'] }}</span><b>{{ $s['jumlah'] }}</b>
                    <div class="track"><i style="width:{{ round($s['jumlah'] / $maxLayanan * 100) }}%"></i></div>
                </div>
            @empty
                <p style="color:var(--muted)">Belum ada transaksi bulan ini.</p>
            @endforelse
        </section>

        <section class="panel">
            <div class="ph"><h2>Pelanggan baru</h2><a href="{{ route('admin.pelanggan.index') }}">Semua</a></div>
            <ul class="list">
                @forelse($pelangganBaru as $c)
                    <li>
                        <div class="dot">{{ strtoupper(mb_substr($c->nama, 0, 1)) }}</div>
                        <div><b>{{ $c->nama }}</b><span>Bergabung {{ $c->created_at?->locale('id')->diffForHumans() ?? '-' }}</span></div>
                    </li>
                @empty
                    <li><span>Belum ada pelanggan.</span></li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection