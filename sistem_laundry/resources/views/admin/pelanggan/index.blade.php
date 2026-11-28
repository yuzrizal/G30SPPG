@extends('layouts.admin')
@section('title', 'Pelanggan')

@section('content')
<div class="head">
    <h1>Pelanggan</h1>
    <div class="actions"><a class="btn pri" href="{{ route('admin.pelanggan.create') }}">Tambah pelanggan</a></div>
</div>
<section class="panel">
    <form class="toolbar" method="get">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau telepon" aria-label="Cari pelanggan">
        <button class="btn sec">Cari</button>
    </form>
    <div class="tbl"><table>
        <thead><tr><th>Nama</th><th>Telepon</th><th>Alamat</th><th class="r">Transaksi</th><th class="r">Aksi</th></tr></thead>
        <tbody>
        @forelse($pelanggan as $p)
            <tr>
                <td class="k">{{ $p->nama }}</td>
                <td>{{ $p->telepon }}</td>
                <td>{{ $p->alamat ?: '-' }}</td>
                <td class="r">{{ $p->transaksi_count }}</td>
                <td><div class="aksi">
                    <a class="btn sec sm" href="{{ route('admin.pelanggan.show', $p) }}">Detail</a>
                    <a class="btn sec sm" href="{{ route('admin.pelanggan.edit', $p) }}">Ubah</a>
                    <form method="post" action="{{ route('admin.pelanggan.destroy', $p) }}" onsubmit="return confirm('Hapus pelanggan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn del sm">Hapus</button>
                    </form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada pelanggan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.pager', ['data' => $pelanggan])
</section>
@endsection