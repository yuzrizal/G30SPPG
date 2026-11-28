@extends('layouts.admin')
@section('title', $pelanggan->nama)

@section('content')
<div class="head">
    <h1>{{ $pelanggan->nama }}</h1>
    <div class="actions">
        <a class="btn sec" href="{{ route('admin.pelanggan.edit', $pelanggan) }}">Ubah data</a>
        <a class="btn pri" href="{{ route('admin.transaksi.create', ['pelanggan_id' => $pelanggan->id]) }}">Pesanan baru</a>
    </div>
</div>
<section class="panel">
    <dl class="info">
        <dt>Telepon</dt><dd>{{ $pelanggan->telepon }}</dd>
        <dt>Alamat</dt><dd>{{ $pelanggan->alamat ?: '-' }}</dd>
    </dl>
    <h2>Riwayat transaksi</h2>
    <div class="tbl"><table>
        <thead><tr><th>Kode</th><th>Tanggal</th><th class="r">Total</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($riwayat as $t)
            <tr>
                <td class="k"><a href="{{ route('admin.transaksi.show', $t) }}">{{ $t->kode }}</a></td>
                <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                <td class="r">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                <td>@include('partials.status', ['t' => $t])</td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.pager', ['data' => $riwayat])
</section>
@endsection