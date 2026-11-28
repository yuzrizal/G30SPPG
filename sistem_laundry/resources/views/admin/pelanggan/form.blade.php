@extends('layouts.admin')
@section('title', $pelanggan->exists ? 'Ubah pelanggan' : 'Tambah pelanggan')

@section('content')
<div class="head"><h1>{{ $pelanggan->exists ? 'Ubah pelanggan' : 'Tambah pelanggan' }}</h1></div>
<section class="panel form">
    <form method="post" action="{{ $pelanggan->exists ? route('admin.pelanggan.update', $pelanggan) : route('admin.pelanggan.store') }}">
        @csrf
        @if($pelanggan->exists) @method('PUT') @endif
        <div class="field">
            <label for="nama">Nama</label>
            <input id="nama" name="nama" value="{{ old('nama', $pelanggan->nama) }}" maxlength="100" required>
        </div>
        <div class="field">
            <label for="telepon">Nomor telepon</label>
            <input id="telepon" name="telepon" type="tel" value="{{ old('telepon', $pelanggan->telepon) }}" maxlength="20" placeholder="081234567890" required>
        </div>
        <div class="field">
            <label for="alamat">Alamat (opsional)</label>
            <textarea id="alamat" name="alamat" rows="3" maxlength="255">{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>
        <button class="btn pri">Simpan</button>
        <a class="btn sec" href="{{ route('admin.pelanggan.index') }}">Batal</a>
    </form>
</section>
@endsection