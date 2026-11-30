@php
    $items = $t->detail ?? collect();
@endphp
@if ($items->isEmpty())
    <span class="sub">-</span>
@else
    @foreach ($items as $d)
        <div>
            {{ $d->layanan?->nama ?? '-' }}
            <span class="sub" style="display:inline">({{ rtrim(rtrim(number_format((float) $d->jumlah, 2, ',', '.'), '0'), ',') }} {{ $d->layanan?->satuan }})</span>
        </div>
    @endforeach
@endif
