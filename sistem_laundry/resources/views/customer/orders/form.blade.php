@php
    use Illuminate\Support\Facades\Route;

    $rows = old('items', $order ? $order->detail->map(fn($d) => [
        'layanan_id' => $d->layanan_id,
        'jumlah'     => $d->jumlah,
        'bahan'      => $d->bahan,
        'keterangan' => $d->keterangan,
    ])->all() : [['layanan_id' => $dipilih, 'jumlah' => '', 'bahan' => '', 'keterangan' => '']]);

    $metode = old('metode', $order->metode ?? 'antar_sendiri');

    $layananJs = $layanan->map(fn ($l) => [
        'id'     => $l->id,
        'nama'   => $l->nama,
        'satuan' => $l->satuan,
        'tarif'  => (int) $l->tarif,
    ])->values();

    // Sesuaikan nama route ini dengan route di proyekmu. Kalau belum ada, link jadi '#'.
    $link = fn ($nama) => Route::has($nama) ? route($nama) : '#';
    $namaUser = auth()->user()->name ?? 'Pelanggan';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $order ? 'Ubah' : 'Pesan' }} Laundry</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root {
    --navy: #0b3b5b;
    --navy-2: #0e4a70;
    --teal: #2a9db5;
    --bg: #f3f7fa;
    --card: #ffffff;
    --line: #e2ebf1;
    --text: #12354d;
    --muted: #6b8294;
    --yellow: #f6b93b;
    --danger-bg: #fdeaea;
    --danger: #a32121;
  }
  * { box-sizing: border-box; }
  body {
    margin: 0; background: var(--bg); color: var(--text);
    font-family: 'Figtree', system-ui, -apple-system, 'Segoe UI', sans-serif;
  }

  /* Navbar */
  .nav { background: #fff; border-bottom: 1px solid var(--line); }
  .nav-in {
    max-width: 1120px; margin: 0 auto; padding: 14px 20px;
    display: flex; align-items: center; gap: 28px;
  }
  .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 20px; color: var(--navy); text-decoration: none; }
  .logo { width: 34px; height: 34px; border-radius: 9px; background: var(--navy); display: grid; place-items: center; }
  .logo i { width: 16px; height: 16px; border-radius: 50%; border: 3px solid #7fd3e3; display: block; }
  .menu { display: flex; gap: 6px; flex: 1; flex-wrap: wrap; }
  .menu a { padding: 10px 18px; border-radius: 999px; color: var(--muted); text-decoration: none; font-weight: 600; font-size: 15px; }
  .menu a:hover { color: var(--navy); }
  .menu a.on { background: var(--navy); color: #fff; }
  .user { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 14px; }
  .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--navy); color: #fff; display: grid; place-items: center; font-weight: 700; }

  /* Layout */
  .wrap { max-width: 1120px; margin: 0 auto; padding: 24px 20px 60px; }
  .hero {
    background: var(--navy); color: #fff; border-radius: 24px;
    padding: 32px 36px; margin-bottom: 22px; position: relative; overflow: hidden;
  }
  .hero small { color: #9fd3e6; font-size: 14px; }
  .hero h1 { margin: 6px 0 6px; font-size: 34px; font-weight: 800; letter-spacing: -.5px; }
  .hero p { margin: 0; color: #cfe6f1; font-size: 15px; }
  .hero::after {
    content: ""; position: absolute; right: 36px; top: 50%; transform: translateY(-50%);
    width: 120px; height: 120px; border-radius: 50%;
    border: 10px solid #dbe9f0; background: radial-gradient(circle at 50% 80%, #2a9db5 0 45%, #0a3250 46%);
    opacity: .95;
  }
  .grid { display: grid; grid-template-columns: 1fr 320px; gap: 22px; align-items: start; }
  .card { background: var(--card); border: 1px solid var(--line); border-radius: 20px; padding: 24px; margin-bottom: 20px; }
  .card h2 { margin: 0 0 4px; font-size: 19px; font-weight: 800; color: var(--navy); }
  .card .sub { margin: 0 0 18px; color: var(--muted); font-size: 14px; }

  /* Alerts */
  .alert { background: var(--danger-bg); color: var(--danger); border: 1px solid #f3c6c6; border-radius: 14px; padding: 14px 18px; margin-bottom: 20px; font-size: 14px; }
  .alert ul { margin: 0; padding-left: 18px; }

  /* Fields */
  label.f { display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
  input[type=text], input[type=number], input[type=datetime-local], input:not([type]), select, textarea {
    width: 100%; padding: 11px 13px; border: 1px solid #d3e0e9; border-radius: 12px;
    background: #fff; color: var(--text); font: inherit; font-size: 14px;
  }
  input:focus, select:focus, textarea:focus { outline: 2px solid rgba(42,157,181,.35); border-color: var(--teal); }
  textarea { min-height: 84px; resize: vertical; }
  .field { margin-bottom: 16px; }

  /* Item cucian */
  .item {
    border: 1px solid var(--line); background: #f8fbfd; border-radius: 16px;
    padding: 16px; margin-bottom: 12px;
    display: grid; grid-template-columns: 1.6fr 1fr 1fr; gap: 12px;
  }
  .item .full { grid-column: 1 / -1; }
  .item .row-end { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
  .unit { color: var(--muted); font-size: 13px; }
  .sub-item { font-weight: 800; color: var(--navy); font-size: 14px; }

  /* Buttons */
  .btn { border: 0; cursor: pointer; font: inherit; font-weight: 700; border-radius: 999px; padding: 12px 24px; text-decoration: none; display: inline-block; font-size: 14px; }
  .btn-yellow { background: var(--yellow); color: #3b2a00; }
  .btn-yellow:hover { filter: brightness(.96); }
  .btn-ghost { background: transparent; color: var(--navy); border: 1px solid #c3d5e0; }
  .btn-ghost:hover { background: #fff; }
  .btn-sm { padding: 8px 16px; font-size: 13px; }
  .btn-del { background: #fff; color: var(--danger); border: 1px solid #f0c9c9; padding: 7px 14px; font-size: 13px; border-radius: 999px; cursor: pointer; font-weight: 700; font-family: inherit; }
  .btn-del:hover { background: var(--danger-bg); }

  /* Metode */
  .opts { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; }
  .opt { border: 1.5px solid var(--line); border-radius: 14px; padding: 14px 16px; cursor: pointer; display: flex; gap: 10px; align-items: flex-start; background: #fff; }
  .opt input { margin-top: 3px; accent-color: var(--navy); }
  .opt b { display: block; font-size: 15px; color: var(--navy); }
  .opt span { font-size: 13px; color: var(--muted); }
  .opt:has(input:checked) { border-color: var(--navy); background: #eef6fa; }

  /* Ringkasan */
  .side { position: sticky; top: 16px; }
  .chip { display: inline-block; background: #d9f1f6; color: #0d6a80; font-weight: 700; font-size: 13px; padding: 5px 14px; border-radius: 999px; margin-bottom: 12px; }
  .total { font-size: 30px; font-weight: 800; color: var(--navy); margin: 4px 0 2px; }
  .note { color: var(--muted); font-size: 13px; line-height: 1.5; }
  .actions { display: flex; gap: 10px; margin-top: 18px; flex-wrap: wrap; }

  @media (max-width: 860px) {
    .grid { grid-template-columns: 1fr; }
    .side { position: static; }
    .item { grid-template-columns: 1fr; }
    .hero::after { display: none; }
    .menu { display: none; }
  }
</style>
</head>
<body>

<header class="nav">
  <div class="nav-in">
    <a class="brand" href="{{ $link('customer.dashboard') }}"><span class="logo"><i></i></span> Laundry</a>
    <nav class="menu">
      <a href="{{ $link('customer.dashboard') }}">Dasbor</a>
      <a href="{{ route('customer.orders.create') }}" class="{{ $order ? '' : 'on' }}">Pilih layanan</a>
      <a href="{{ route('customer.orders.index') }}" class="{{ $order ? 'on' : '' }}">Pesanan saya</a>
      <a href="{{ $link('customer.dashboard') }}#harga">Layanan &amp; harga</a>
      <a href="{{ $link('customer.dashboard') }}#riwayat">Riwayat</a>
    </nav>
    <div class="user">{{ $namaUser }} <span class="avatar">{{ strtoupper(mb_substr($namaUser, 0, 1)) }}</span></div>
  </div>
</header>

<main class="wrap">

  <section class="hero">
    <small>{{ now()->translatedFormat('l, d F Y') }}</small>
    <h1>{{ $order ? 'Ubah pesanan '.$order->kode : 'Pesan jemput cucian' }}</h1>
    <p>{{ $order ? 'Pesanan masih bisa diubah selama statusnya "diterima".' : 'Pilih layanan, isi berat cucian, lalu kami urus sisanya.' }}</p>
  </section>

  @if($errors->any())
    <div class="alert">
      <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ $order ? route('customer.orders.update', $order) : route('customer.orders.store') }}">
    @csrf
    @if($order) @method('PUT') @endif

    <div class="grid">
      <div>

        @unless($pelanggan)
          <div class="card">
            <h2>Kontak</h2>
            <p class="sub">Nomor ini dipakai untuk menghubungi Anda saat cucian siap.</p>
            <div class="field" style="margin-bottom:0">
              <label class="f">No. telepon</label>
              <input type="text" name="telepon" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx" required>
            </div>
          </div>
        @endunless

        <div class="card">
          <h2>Cucian</h2>
          <p class="sub">Tambahkan satu atau beberapa item cucian.</p>
          <div id="items"></div>
          <button type="button" class="btn btn-ghost btn-sm" onclick="tambah()">+ Tambah item</button>
        </div>

        <div class="card">
          <h2>Pengambilan</h2>
          <p class="sub">Antar sendiri ke kasir atau minta dijemput.</p>
          <div class="opts">
            <label class="opt">
              <input type="radio" name="metode" value="antar_sendiri" {{ $metode=='antar_sendiri'?'checked':'' }} onchange="toggle()">
              <div><b>Antar sendiri</b><span>Bawa cucian ke outlet kami</span></div>
            </label>
            <label class="opt">
              <input type="radio" name="metode" value="jemput" {{ $metode=='jemput'?'checked':'' }} onchange="toggle()">
              <div><b>Dijemput</b><span>Kurir mengambil ke alamat Anda</span></div>
            </label>
          </div>

          <div id="jemput" style="display:none">
            <div class="field">
              <label class="f">Alamat jemput</label>
              <input type="text" name="alamat_jemput" value="{{ old('alamat_jemput', $order->alamat_jemput ?? '') }}" placeholder="Jl. ... No. ...">
            </div>
            <div class="field">
              <label class="f">Jadwal jemput</label>
              <input type="datetime-local" name="jadwal_jemput" value="{{ old('jadwal_jemput', optional($order?->jadwal_jemput)->format('Y-m-d\TH:i')) }}">
            </div>
          </div>

          <div class="field" style="margin-bottom:0">
            <label class="f">Catatan</label>
            <textarea name="catatan" placeholder="Opsional">{{ old('catatan', $order->catatan ?? '') }}</textarea>
          </div>
        </div>
      </div>

      <aside class="side">
        <div class="card">
          <span class="chip">Ringkasan</span>
          <div class="note">Perkiraan total</div>
          <div class="total" id="total">Rp 0</div>
          <p class="note">Harga akhir dihitung ulang oleh sistem saat pesanan dikirim. Pembayaran dilakukan saat pengambilan di kasir.</p>
          <div class="actions">
            <button type="submit" class="btn btn-yellow">{{ $order ? 'Simpan perubahan' : 'Kirim pesanan' }}</button>
            <a class="btn btn-ghost" href="{{ route('customer.orders.index') }}">Batal</a>
          </div>
        </div>
      </aside>
    </div>
  </form>
</main>

<script>
const layanan = @json($layananJs);
const bahan   = @json($bahan);
let i = 0;

const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

function tambah(d = {}) {
  const opsiL = ['<option value="">- pilih layanan -</option>'].concat(
    layanan.map(l => `<option value="${l.id}" ${l.id==d.layanan_id?'selected':''}>${l.nama} (${rp(l.tarif)}/${l.satuan})</option>`)
  ).join('');
  const opsiB = ['<option value="">- bahan -</option>'].concat(
    bahan.map(b => `<option ${b==d.bahan?'selected':''}>${b}</option>`)
  ).join('');

  document.getElementById('items').insertAdjacentHTML('beforeend', `
    <div class="item">
      <div>
        <label class="f">Layanan</label>
        <select name="items[${i}][layanan_id]" required>${opsiL}</select>
      </div>
      <div>
        <label class="f">Berat / jumlah <span class="unit"></span></label>
        <input name="items[${i}][jumlah]" type="number" step="0.1" min="0.1" placeholder="0" value="${d.jumlah ?? ''}" required>
      </div>
      <div>
        <label class="f">Bahan</label>
        <select name="items[${i}][bahan]">${opsiB}</select>
      </div>
      <div class="full">
        <label class="f">Keterangan</label>
        <input type="text" name="items[${i}][keterangan]" placeholder="mis. ada noda, pisahkan yang putih" value="${d.keterangan ?? ''}">
      </div>
      <div class="full row-end">
        <span class="sub-item">Subtotal: <span class="subtotal">Rp 0</span></span>
        <button type="button" class="btn-del" onclick="hapus(this)">Hapus</button>
      </div>
    </div>`);
  i++;
  hitung();
}

function hapus(btn) {
  btn.closest('.item').remove();
  hitung();
}

function hitung() {
  let total = 0;
  document.querySelectorAll('#items .item').forEach(el => {
    const l = layanan.find(x => x.id == el.querySelector('select').value);
    const jml = parseFloat(el.querySelector('input[type=number]').value) || 0;
    const sub = l ? l.tarif * jml : 0;
    el.querySelector('.unit').textContent = l ? '(' + l.satuan + ')' : '';
    el.querySelector('.subtotal').textContent = rp(sub);
    total += sub;
  });
  document.getElementById('total').textContent = rp(total);
}

function toggle() {
  document.getElementById('jemput').style.display =
    document.querySelector('[name=metode]:checked').value === 'jemput' ? 'block' : 'none';
}

document.getElementById('items').addEventListener('input', hitung);
document.getElementById('items').addEventListener('change', hitung);

@json($rows).forEach(tambah);
toggle();
hitung();
</script>
</body>
</html>