<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Pesanan Saya</title></head>
<body style="font-family:system-ui;max-width:900px;margin:24px auto;padding:0 16px">
<p><a href="{{ route('customer.dashboard') }}">&larr; Dasbor</a></p>
<h1>Pesanan Saya</h1>

@if(session('success'))<p style="color:#1f9d6b">{{ session('success') }}</p>@endif

<p><a href="{{ route('customer.orders.create') }}">+ Pesanan baru</a></p>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
  <thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
  @forelse($orders as $o)
    <tr>
      <td>{{ $o->kode }}</td>
      <td>{{ $o->created_at->format('d M Y') }}</td>
      <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
      <td>{{ ucfirst($o->status) }}</td>
      <td>
        <a href="{{ route('customer.orders.show', $o) }}">Detail</a>
        @if($o->status === 'diterima')
          | <a href="{{ route('customer.orders.edit', $o) }}">Ubah</a>
          | <form method="POST" action="{{ route('customer.orders.destroy', $o) }}" style="display:inline"
                  onsubmit="return confirm('Batalkan pesanan ini?')">@csrf @method('DELETE')
              <button type="submit">Batalkan</button></form>
        @endif
      </td>
    </tr>
  @empty
    <tr><td colspan="5">Belum ada pesanan.</td></tr>
  @endforelse
  </tbody>
</table>

{{ $orders->links() }}
</body></html>