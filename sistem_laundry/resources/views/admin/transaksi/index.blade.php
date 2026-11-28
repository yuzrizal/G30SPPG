@extends('layouts.admin')
@section('title', 'Transaksi')

@section('content')
<div class="head">
    <h1>Transaksi</h1>
    <div class="actions"><a class="btn pri" href="{{ route('admin.transaksi.create') }}">Pesanan baru</a></div>
</div>
<section class="panel">
    <form class="toolbar" method="get">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari kode atau pelanggan" aria-label="Cari transaksi">
        <select name="status" aria-label="Saring status">
            <option value="">Semua status</option>
            @foreach(\App\Models\Transaksi::STATUS as $k => $v)
                <option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="btn sec">Terapkan</button>
    </form>
    <div class="tbl"><table>
        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th class="r">Total</th><th>Status</th><th class="r">Aksi</th></tr></thead>
        <tbody>
        @forelse($transaksi as $t)
            <tr>
                <td class="k">{{ $t->kode }}<span class="sub">{{ $t->created_at->format('d/m/Y') }}</span></td>
                <td>{{ $t->pelanggan->nama }}</td>
                <td>@include('partials.rincian', ['t' => $t])</td>
                <td class="r">Rp {{ number_format($t->total, 0, ',', '.') }}@unless($t->lunas())<span class="sub unpaid">Belum lunas</span>@endunless</td>
                <td>@include('partials.status', ['t' => $t])</td>
                <td><div class="aksi">
                    <a class="btn sec sm" href="{{ route('admin.transaksi.show', $t) }}">Detail</a>
                    @if($t->bisaDiubah())
                        <a class="btn sec sm" href="{{ route('admin.transaksi.edit', $t) }}">Ubah</a>
                        <form method="post" action="{{ route('admin.transaksi.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn del sm">Hapus</button>
                        </form>
                    @endif
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6">Tidak ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.pager', ['data' => $transaksi])
</section>
@endsection