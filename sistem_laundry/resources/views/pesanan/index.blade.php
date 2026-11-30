@extends('layouts.app')

@section('title', 'Data Pesanan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Pesanan Laundry</h3>
            <p class="text-muted">Pantau transaksi dan status pengerjaan.</p>
        </div>

        <a href="{{ route('pesanan.create') }}"
           class="btn btn-primary">
            + Pesanan Baru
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

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pesanan as $p)
                        <tr>
                            <td class="fw-semibold">
                                {{ $p->kode ?? '-' }}
                            </td>

                            <td>{{ $p->pelanggan->nama }}</td>

                            <td>
                                {{ $p->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                Rp {{ number_format($p->total, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $warna = [
                                        'diterima' => 'primary',
                                        'dicuci' => 'warning',
                                        'selesai' => 'success',
                                        'diambil' => 'secondary',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $warna[$p->status] }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('pesanan.show', $p->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    Detail
                                </a>

                                <form action="{{ route('pesanan.destroy', $p->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada pesanan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $pesanan->links() }}

        </div>
    </div>
</div>
@endsection
