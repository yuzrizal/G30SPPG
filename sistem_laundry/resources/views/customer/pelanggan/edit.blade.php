@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="container-fluid">

    <h3 class="fw-bold mb-4">Edit Pelanggan</h3>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('pelanggan.update', $pelanggan->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ old('nama', $pelanggan->nama) }}"
                           required>
                    @error('nama')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text"
                           name="telepon"
                           class="form-control"
                           value="{{ old('telepon', $pelanggan->telepon) }}"
                           required>
                    @error('telepon')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              rows="3">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                </div>

                <a href="{{ route('pelanggan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Pelanggan
                </button>
            </form>

        </div>
    </div>
</div>
@endsection
