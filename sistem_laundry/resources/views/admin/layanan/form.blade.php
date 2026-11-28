@extends('layouts.admin')
@section('title', $layanan->exists ? 'Ubah layanan' : 'Tambah layanan')

@section('content')
<div class="head"><h1>{{ $layanan->exists ? 'Ubah layanan' : 'Tambah layanan' }}</h1></div>
<section class="panel form">
    <form method="post" action="{{ $layanan->exists ? route('admin.layanan.update', $layanan) : route('admin.layanan.store') }}">
        @csrf
        @if($layanan->exists) @method('PUT') @endif
        <div class="field">
            <label for="nama">Nama layanan</label>
            <input id="nama" name="nama" value="{{ old('nama', $layanan->nama) }}" maxlength="100" required>
        </div>
        <div class="field">
            <label for="satuan">Dihitung berdasarkan</label>
            <select id="satuan" name="satuan" required>
                <option value="kg" @selected(old('satuan', $layanan->satuan) === 'kg')>Berat (per kg)</option>
                <option value="pcs" @selected(old('satuan', $layanan->satuan) === 'pcs')>Jumlah pakaian (per pcs)</option>
            </select>
        </div>
        <div class="field">
            <label for="tarif">Tarif (Rp)</label>
            <input id="tarif" name="tarif" type="number" min="1" step="1" value="{{ old('tarif', $layanan->tarif) }}" required>
        </div>
        <div class="field">
            <label for="durasi_jam">Lama pengerjaan (jam)</label>
            <input id="durasi_jam" name="durasi_jam" type="number" min="1" max="720" value="{{ old('durasi_jam', $layanan->durasi_jam) }}" required>
        </div>
        <label class="check">
            <input type="checkbox" name="aktif" value="1" @checked(session()->hasOldInput() ? old('aktif') : $layanan->aktif)>
            Aktif (bisa dipilih saat membuat transaksi)
        </label>
        <button class="btn pri">Simpan</button>
        <a class="btn sec" href="{{ route('admin.layanan.index') }}">Batal</a>
    </form>
</section>
@endsection