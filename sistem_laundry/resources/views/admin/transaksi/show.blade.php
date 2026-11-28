@extends('layouts.admin')
@section('title', $transaksi->kode)

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $lanjut = $transaksi->statusBerikutnya();
@endphp
<div class="head">
    <h1>Nota {{ $transaksi->kode }}</h1>
    <div class="actions">
        <button class="btn sec" onclick="window.print()">Cetak nota</button>
        @if($transaksi->bisaDiubah())
            <a class="btn sec" href="{{ route('admin.transaksi.edit', $transaksi) }}">Ubah</a>
        @endif
        @unless($transaksi->lunas())
            <form method="post" action="{{ route('admin.transaksi.bayar', $transaksi) }}" onsubmit="return confirm('Pembayaran sudah diterima?')">
                @csrf @method('PATCH')
                <button class="btn sec">Tandai lunas</button>
            </form>
        @endunless
        @if($lanjut)
            <form method="post" action="{{ route('admin.transaksi.status', $transaksi) }}">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="{{ $lanjut }}">
                <button class="btn pri">Ubah status ke {{ \App\Models\Transaksi::STATUS[$lanjut] }}</button>
            </form>
        @endif
    </div>
</div>
<section class="panel">
    <dl class="info">
        <dt>Pelanggan</dt><dd>{{ $transaksi->pelanggan->nama }} ({{ $transaksi->pelanggan->telepon }})</dd>
        <dt>Tanggal masuk</dt><dd>{{ $transaksi->created_at->format('d/m/Y H:i') }}</dd>
        <dt>Estimasi selesai</dt><dd>{{ $transaksi->estimasi_selesai?->format('d/m/Y H:i') }}</dd>
        <dt>Status</dt><dd>@include('partials.status', ['t' => $transaksi])</dd>
        <dt>Pembayaran</dt><dd>{{ $transaksi->lunas() ? 'Lunas, ' . $transaksi->dibayar_pada->format('d/m/Y H:i') : 'Belum lunas' }}</dd>
        @if($transaksi->diambil_pada)<dt>Diambil</dt><dd>{{ $transaksi->diambil_pada->format('d/m/Y H:i') }}</dd>@endif
        @if($transaksi->catatan)<dt>Catatan</dt><dd>{{ $transaksi->catatan }}</dd>@endif
    </dl>
    <div class="tbl"><table>
        <thead><tr><th>Layanan</th><th class="r">Berat / jumlah</th><th class="r">Tarif</th><th class="r">Subtotal</th></tr></thead>
        <tbody>
        @foreach($transaksi->detail as $d)
            <tr>
                <td>{{ $d->layanan->nama }}</td>
                <td class="r">{{ str_replace('.', ',', (string) $d->jumlah) }} {{ $d->layanan->satuan }}</td>
                <td class="r">{{ $rp($d->tarif) }}</td>
                <td class="r">{{ $rp($d->subtotal) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="total"><span>Total</span><span>{{ $rp($transaksi->total) }}</span></div>
</section>
@endsection