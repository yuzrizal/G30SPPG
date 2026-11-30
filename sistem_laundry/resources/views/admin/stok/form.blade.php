@extends('layouts.admin')
@section('title', $stok->exists ? 'Ubah Stok Bahan' : 'Tambah Stok Bahan')

@section('content')
<div class="head">
    <h1>{{ $stok->exists ? 'Ubah Stok: ' . $stok->nama : 'Tambah Stok Bahan' }}</h1>
    <div class="actions"><a class="btn sec" href="{{ route('admin.stok.index') }}">&larr; Kembali</a></div>
</div>

<section class="panel form">
    <form method="POST" action="{{ $stok->exists ? route('admin.stok.update', $stok) : route('admin.stok.store') }}">
        @csrf
        @if($stok->exists) @method('PUT') @endif

        <div class="field">
            <label for="nama">Nama bahan</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama', $stok->nama) }}" placeholder="mis. Deterjen cair" required>
        </div>

        <div class="field">
            <label for="sisa">Sisa stok saat ini</label>
            <input id="sisa" type="number" step="0.01" min="0" name="sisa" value="{{ old('sisa', $stok->sisa) }}" required>
        </div>

        <div class="field">
            <label for="min">Batas minimum peringatan</label>
            <input id="min" type="number" step="0.01" min="0" name="min" value="{{ old('min', $stok->min) }}" required>
        </div>

        <div class="field">
            <label for="satuan">Satuan</label>
            <input id="satuan" type="text" name="satuan" value="{{ old('satuan', $stok->satuan) }}" placeholder="mis. liter, pcs, kg, botol" required>
        </div>

        <div class="field">
            <label for="keterangan">Keterangan (opsional)</label>
            <input id="keterangan" type="text" name="keterangan" value="{{ old('keterangan', $stok->keterangan) }}" placeholder="mis. untuk mesin cuci utama">
        </div>

        <div class="actions">
            <button type="submit" class="btn pri">{{ $stok->exists ? 'Simpan perubahan' : 'Simpan stok' }}</button>
            <a class="btn sec" href="{{ route('admin.stok.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
