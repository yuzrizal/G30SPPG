@extends('layouts.admin')
@section('title', 'Jenis layanan')

@section('content')
<div class="head">
    <h1>Jenis layanan</h1>
    <div class="actions"><a class="btn pri" href="{{ route('admin.layanan.create') }}">Tambah layanan</a></div>
</div>
<section class="panel">
    <form class="toolbar" method="get">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama layanan" aria-label="Cari layanan">
        <button class="btn sec">Cari</button>
    </form>
    <div class="tbl"><table>
        <thead><tr><th>Nama</th><th>Dihitung per</th><th class="r">Tarif</th><th>Lama kerja</th><th>Status</th><th class="r">Aksi</th></tr></thead>
        <tbody>
        @forelse($layanan as $l)
            <tr>
                <td class="k">{{ $l->nama }}</td>
                <td>{{ $l->satuan === 'kg' ? 'Berat (kg)' : 'Pakaian (pcs)' }}</td>
                <td class="r">Rp {{ number_format($l->tarif, 0, ',', '.') }}</td>
                <td>{{ $l->durasi_jam }} jam</td>
                <td><span class="badge {{ $l->aktif ? 'b-green' : 'b-gray' }}">{{ $l->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td><div class="aksi">
                    <a class="btn sec sm" href="{{ route('admin.layanan.edit', $l) }}">Ubah</a>
                    <form method="post" action="{{ route('admin.layanan.destroy', $l) }}" onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn del sm">Hapus</button>
                    </form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada layanan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.pager', ['data' => $layanan])
</section>
@endsection