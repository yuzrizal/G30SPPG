
@extends('layouts.app')

@section('title', 'Pesanan Baru')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Pesanan Baru</h3>
        <p class="text-muted">Masukkan data transaksi laundry.</p>
    </div>

    @if($pelanggan->isEmpty())
        <div class="alert alert-warning">
            Belum ada pelanggan.
            <a href="{{ route('pelanggan.create') }}">
                Tambahkan pelanggan terlebih dahulu.
            </a>
        </div>
    @endif

    @if($layanan->isEmpty())
        <div class="alert alert-warning">
            Belum ada layanan aktif. Tambahkan layanan terlebih dahulu.
        </div>
    @endif

    <form action="{{ route('pesanan.store') }}" method="POST">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Pelanggan</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>

                    <select name="pelanggan_id"
                            class="form-select"
                            required>
                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach($pelanggan as $p)
                            <option value="{{ $p->id }}"
                                {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->nama }} - {{ $p->telepon }}
                            </option>
                        @endforeach
                    </select>

                    @error('pelanggan_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan Pesanan</label>

                    <textarea name="catatan"
                              class="form-control"
                              rows="3"
                              placeholder="Contoh: pakaian putih dipisahkan">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Layanan Laundry</h5>

                <button type="button"
                        id="tambahLayanan"
                        class="btn btn-sm btn-primary">
                    + Tambah Layanan
                </button>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Layanan</th>
                                <th>Jumlah</th>
                                <th>Tarif</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody id="daftarLayanan">
                            <tr>
                                <td>
                                    <select name="layanan[0][id]"
                                            class="form-select layanan-select"
                                            required>
                                        <option value="">Pilih layanan</option>

                                        @foreach($layanan as $l)
                                            <option value="{{ $l->id }}"
                                                    data-tarif="{{ $l->tarif }}"
                                                    data-satuan="{{ $l->satuan }}">
                                                {{ $l->nama }}
                                                ({{ $l->satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="number"
                                           name="layanan[0][jumlah]"
                                           class="form-control jumlah-input"
                                           min="0.01"
                                           step="0.01"
                                           value="1"
                                           required>
                                </td>

                                <td class="tarif-text">Rp 0</td>
                                <td class="subtotal-text fw-bold">Rp 0</td>

                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-danger hapus-baris">
                                        ×
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @error('layanan')
                    <div class="text-danger mb-2">{{ $message }}</div>
                @enderror

                <div class="text-end mt-3">
                    <h5>
                        Total:
                        <span id="totalPesanan" class="text-primary fw-bold">
                            Rp 0
                        </span>
                    </h5>
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('pesanan.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

            <button type="submit"
                    class="btn btn-primary"
                    {{ $pelanggan->isEmpty() || $layanan->isEmpty() ? 'disabled' : '' }}>
                Simpan Pesanan
            </button>
        </div>

    </form>
</div>

<script>
const daftar = document.getElementById('daftarLayanan');
const tombolTambah = document.getElementById('tambahLayanan');
const totalPesanan = document.getElementById('totalPesanan');

let nomorBaris = 1;

function formatRupiah(angka) {
    return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
}

function hitungTotal() {
    let total = 0;

    daftar.querySelectorAll('tr').forEach(function(row) {
        const select = row.querySelector('.layanan-select');
        const jumlah = row.querySelector('.jumlah-input');

        const option = select.options[select.selectedIndex];

        const tarif = Number(option?.dataset.tarif || 0);
        const nilaiJumlah = Number(jumlah.value || 0);

        const subtotal = tarif * nilaiJumlah;

        row.querySelector('.tarif-text').textContent =
            formatRupiah(tarif);

        row.querySelector('.subtotal-text').textContent =
            formatRupiah(subtotal);

        total += subtotal;
    });

    totalPesanan.textContent = formatRupiah(total);
}

tombolTambah.addEventListener('click', function() {
    const baris = document.createElement('tr');

    baris.innerHTML = `
        <td>
            <select name="layanan[${nomorBaris}][id]"
                    class="form-select layanan-select"
                    required>
                <option value="">Pilih layanan</option>

                @foreach($layanan as $l)
                    <option value="{{ $l->id }}"
                            data-tarif="{{ $l->tarif }}"
                            data-satuan="{{ $l->satuan }}">
                        {{ $l->nama }} ({{ $l->satuan }})
                    </option>
                @endforeach
            </select>
        </td>

        <td>
            <input type="number"
                   name="layanan[${nomorBaris}][jumlah]"
                   class="form-control jumlah-input"
                   min="0.01"
                   step="0.01"
                   value="1"
                   required>
        </td>

        <td class="tarif-text">Rp 0</td>
        <td class="subtotal-text fw-bold">Rp 0</td>

        <td>
            <button type="button"
                    class="btn btn-sm btn-danger hapus-baris">
                ×
            </button>
        </td>
    `;

    daftar.appendChild(baris);
    nomorBaris++;
    hitungTotal();
});

daftar.addEventListener('change', hitungTotal);
daftar.addEventListener('input', hitungTotal);

daftar.addEventListener('click', function(event) {
    if (event.target.classList.contains('hapus-baris')) {
        const baris = event.target.closest('tr');

        if (daftar.querySelectorAll('tr').length > 1) {
            baris.remove();
            hitungTotal();
        } else {
            alert('Minimal harus ada satu layanan.');
        }
    }
});

hitungTotal();
</script>
@endsection
