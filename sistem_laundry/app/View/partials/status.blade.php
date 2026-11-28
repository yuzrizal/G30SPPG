@php $warna = ['diterima' => 'b-gray', 'dicuci' => 'b-blue', 'selesai' => 'b-green', 'diambil' => 'b-violet']; @endphp
<span class="badge {{ $warna[$t->status] }}">{{ \App\Models\Transaksi::STATUS[$t->status] }}</span>
@if($t->terlambat())<span class="badge b-red">Terlambat</span>@endif