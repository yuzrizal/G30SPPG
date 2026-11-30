@php
    $badgeMap = [
        'diterima' => 'b-gray',
        'dicuci'   => 'b-blue',
        'selesai'  => 'b-green',
        'diambil'  => 'b-gray',
    ];
    $label = \App\Models\Transaksi::STATUS[$t->status] ?? ucfirst((string) $t->status);
@endphp
<span class="badge {{ $badgeMap[$t->status] ?? 'b-gray' }}">{{ $label }}</span>
