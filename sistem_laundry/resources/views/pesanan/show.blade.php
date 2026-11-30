
@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Pesanan</h3>
            <p class="text-muted">
                {{ $pesanan->kode ?? 'Transaksi #' . $pesanan->id }}
            </p>
        </div>

        <a href="{{ route('pesanan.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Informasi Transaksi</h5>

            <table class="table">
                <tr>
                    <th width="200">Kode Pesanan</th>
                    <td>{{ $pesanan->kode }}</td>
                </tr>

                <tr>
                    <th>Nama Pelanggan</th>
                    <td>{{ $pesanan->pelanggan->nama }}</td>
                </tr>

                <tr>
                    <th>Telepon</th>
                    <td>{{ $pesanan->pelanggan->telepon }}</td>
                </tr>

                <tr>
                    <th>Tanggal Pesanan</th>
                    <td>{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
                </tr>

                <tr>
                    <th>Estimasi Selesai</th>
                    <td>
                        {{ $pesanan->estimasi_selesai
                            ? $pesanan->estimasi_selesai->format('d/m/Y H:i')
                            : '-' }}
                    </td>
                </tr>

                <tr>
                    <th>Catatan</th>
                    <td>{{ $pesanan->catatan ?? '-' }}</td>
                </tr>
            </table>

        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Rincian Layanan</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th>Jumlah</th>
                            <th>Tarif</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pesanan->detail as $detail)
                        <tr>
                            <td>{{ $detail->layanan->nama }}</td>

                            <td>
                                {{ number_format($detail->jumlah, 2, ',', '.') }}
                                {{ $detail->layanan->satuan }}
                            </td>

                            <td>
                                Rp {{ number_format($detail->tarif, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-primary">
                                Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Status Pesanan</h5>

            <form action="{{ route('pesanan.status', $pesanan->id) }}"
                  method="POST">
                @csrf
                @method('PATCH')

                <div class="row align-items-end">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select">
                            @foreach([
                                'diterima',
                                'dicuci',
                                'selesai',
                                'diambil'
                            ] as $status)
                                <option value="{{ $status }}"
                                    {{ $pesanan->status === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <button type="submit"
                                class="btn btn-primary">
                            Update Status
                        </button>
                    </div>
                </div>
            </form>

            <p class="text-muted small mb-0">
                Status saat ini: {{ ucfirst($pesanan->status) }}
            </p>

        </div>
    </div>

</div>
@endsection
