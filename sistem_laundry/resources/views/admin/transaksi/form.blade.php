@extends('layouts.admin')
@section('title', $transaksi->exists ? 'Ubah transaksi' : 'Pesanan baru')

@section('content')
@php
    $items = old('items', $transaksi->exists
        ? $transaksi->detail->map(fn ($d) => ['layanan_id' => $d->layanan_id, 'jumlah' => $d->jumlah])->all()
        : [['layanan_id' => '', 'jumlah' => '']]);
    $items = array_values($items);
@endphp
<div class="head"><h1>{{ $transaksi->exists ? "Ubah {$transaksi->kode}" : 'Pesanan baru' }}</h1></div>

@if($pelanggan->isEmpty() || $layanan->isEmpty())
    <section class="panel">
        <p>Tambahkan minimal satu <a href="{{ route('admin.pelanggan.create') }}"><b>pelanggan</b></a> dan satu
           <a href="{{ route('admin.layanan.create') }}"><b>layanan aktif</b></a> terlebih dahulu.</p>
    </section>
@else
<section class="panel">
    <form method="post" action="{{ $transaksi->exists ? route('admin.transaksi.update', $transaksi) : route('admin.transaksi.store') }}">
        @csrf
        @if($transaksi->exists) @method('PUT') @endif

        <div class="field form">
            <label for="pelanggan_id">Pelanggan</label>
            <select id="pelanggan_id" name="pelanggan_id" required>
                <option value="">Pilih pelanggan</option>
                @foreach($pelanggan as $p)
                    <option value="{{ $p->id }}" @selected(old('pelanggan_id', $transaksi->pelanggan_id) == $p->id)>{{ $p->nama }} ({{ $p->telepon }})</option>
                @endforeach
            </select>
        </div>

        <h2>Layanan dan berat / jumlah pakaian</h2>
        <div id="items">
            @foreach($items as $i => $item)
                @include('admin.transaksi.item', ['i' => $i, 'item' => $item])
            @endforeach
        </div>
        <button type="button" class="btn sec sm" id="tambah">Tambah layanan</button>

        <div class="total"><span>Perkiraan total</span><output id="total">Rp 0</output></div>

        <div class="field form">
            <label for="catatan">Catatan (opsional)</label>
            <textarea id="catatan" name="catatan" rows="2" maxlength="500">{{ old('catatan', $transaksi->catatan) }}</textarea>
        </div>
        <button class="btn pri">Simpan transaksi</button>
        <a class="btn sec" href="{{ route('admin.transaksi.index') }}">Batal</a>
    </form>

    <template id="tpl">@include('admin.transaksi.item', ['i' => '__I__', 'item' => []])</template>
</section>
@endif
@endsection

@push('scripts')
<script>
(() => {
    const box = document.getElementById('items');
    if (!box) return;
    let next = box.children.length;
    const rp = n => 'Rp ' + n.toLocaleString('id-ID');

    // Hanya pratinjau. Total yang disimpan dihitung ulang di server.
    function hitung() {
        let total = 0;
        box.querySelectorAll('.item').forEach(row => {
            const opt = row.querySelector('select').selectedOptions[0];
            const input = row.querySelector('input');
            const pcs = opt.dataset.satuan === 'pcs';
            input.step = pcs ? '1' : '0.01';
            input.min = pcs ? '1' : '0.1';
            input.placeholder = pcs ? 'Jumlah (pcs)' : opt.dataset.satuan ? 'Berat (kg)' : 'Berat / jumlah';
            const sub = Math.round((parseFloat(input.value) || 0) * (Number(opt.dataset.tarif) || 0));
            row.querySelector('output').textContent = rp(sub);
            total += sub;
        });
        document.getElementById('total').textContent = rp(total);
    }

    document.getElementById('tambah').addEventListener('click', () => {
        if (box.children.length >= 20) return;
        box.insertAdjacentHTML('beforeend', document.getElementById('tpl').innerHTML.replaceAll('__I__', next++));
        hitung();
    });
    box.addEventListener('click', e => {
        if (e.target.matches('.buang') && box.children.length > 1) {
            e.target.closest('.item').remove();
            hitung();
        }
    });
    box.addEventListener('input', hitung);
    box.addEventListener('change', hitung);
    hitung();
})();
</script>
@endpush