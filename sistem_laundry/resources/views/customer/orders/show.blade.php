<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Detail {{ $order->kode }}</title></head>
<body style="font-family:system-ui;max-width:760px;margin:24px auto;padding:0 16px">
<p><a href="{{ route('customer.orders.index') }}">&larr; Pesanan saya</a></p>
<h1>{{ $order->kode }}</h1>
<p>Status: <b>{{ ucfirst($order->status) }}</b><br>
   Metode: {{ $order->metode === 'jemput' ? 'Dijemput' : 'Antar sendiri' }}
   @if($order->metode === 'jemput')<br>Alamat: {{ $order->alamat_jemput }}<br>Jadwal: {{ optional($order->jadwal_jemput)->format('d M Y H:i') }}@endif
   <br>Estimasi selesai: {{ optional($order->estimasi_selesai)->format('d M Y H:i') ?? '-' }}
   @if($order->catatan)<br>Catatan: {{ $order->catatan }}@endif
</p>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
  <thead><tr><th>Layanan</th><th>Jumlah</th><th>Bahan</th><th>Keterangan</th><th>Subtotal</th></tr></thead>
  <tbody>
  @foreach($order->detail as $d)
    <tr>
      <td>{{ $d->layanan->nama }}</td>
      <td>{{ rtrim(rtrim(number_format($d->jumlah, 2, ',', '.'), '0'), ',') }} {{ $d->layanan->satuan }}</td>
      <td>{{ $d->bahan ?? '-' }}</td>
      <td>{{ $d->keterangan ?? '-' }}</td>
      <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
    </tr>
  @endforeach
  </tbody>
  <tfoot><tr><td colspan="4" align="right"><b>Total</b></td><td><b>Rp {{ number_format($order->total, 0, ',', '.') }}</b></td></tr></tfoot>
</table>
</body></html>