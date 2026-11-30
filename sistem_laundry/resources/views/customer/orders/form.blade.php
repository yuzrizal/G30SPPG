{{-- resources/views/customer/orders/form.blade.php --}}
@php
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Str;

    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $rows = old('items', $order ? $order->detail->map(fn ($d) => [
        'layanan_id' => $d->layanan_id,
        'jumlah'     => $d->jumlah,
        'bahan'      => $d->bahan,
        'keterangan' => $d->keterangan,
    ])->all() : [['layanan_id' => $dipilih, 'jumlah' => '', 'bahan' => '', 'keterangan' => '']]);

    $metode = old('metode', $order->metode ?? 'antar_sendiri');

    $gambarDefault = [
        'cuci-setrika'     => 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=800&q=80',
        'cuci-kering'      => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=800&q=80',
        'express-6-jam'    => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?auto=format&fit=crop&w=800&q=80',
        'selimut-bedcover' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80',
        'sepatu'           => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80',
    ];
    $fallbackImg = 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=800&q=80';

    $layananCards = $layanan->map(function ($l) use ($gambarDefault, $fallbackImg) {
        $slug = $l->slug ?: Str::slug($l->nama);

        return [
            'id'     => $l->id,
            'slug'   => $slug,
            'nama'   => $l->nama,
            'satuan' => $l->satuan,
            'tarif'  => (int) $l->tarif,
            'durasi' => $l->durasi_jam < 24 ? $l->durasi_jam . ' jam' : round($l->durasi_jam / 24) . ' hari',
            'gambar' => $l->gambar ?: ($gambarDefault[$slug] ?? $fallbackImg),
        ];
    })->values();

    $layananJs = $layanan->map(fn ($l) => [
        'id'     => $l->id,
        'nama'   => $l->nama,
        'satuan' => $l->satuan,
        'tarif'  => (int) $l->tarif,
    ])->values();

    $user    = auth()->user();
    $nama    = $user->name ?? 'Pelanggan';
    $inisial = strtoupper(mb_substr($nama, 0, 1));
    $hari    = Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $dashUrl = Route::has('customer.dashboard') ? route('customer.dashboard') : url('/dashboard');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $order ? 'Ubah' : 'Pilih Layanan &' }} Pesan Laundry</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--deep:#0c3b5c;--ink:#14283a;--muted:#5d7488;--aqua:#27b5c9;--foam:#eaf7fa;--linen:#f4f8fa;--card:#fff;--line:#dbe8ee;--sun:#f5b83d;--ok:#1f9d6b;--danger:#d6453d;--blue:#1877f2;--blue-h:#0f62d1}
*{box-sizing:border-box;margin:0}
body{font-family:'Figtree',system-ui,sans-serif;color:var(--ink);background:var(--linen);line-height:1.55}
h1,h2,h3{font-family:'Bricolage Grotesque',sans-serif;letter-spacing:-.02em}
a{color:inherit;text-decoration:none}
:focus-visible{outline:3px solid var(--sun);outline-offset:2px}

/* NAV */
.nav{background:var(--card);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5}
.nav-in{max-width:1120px;margin:auto;padding:12px 24px;display:flex;align-items:center;gap:26px}
.brand{display:flex;align-items:center;gap:10px;font:800 1.2rem 'Bricolage Grotesque';color:var(--deep)}
.brand svg{width:32px;height:32px}
.links{display:flex;gap:4px;flex:1;overflow-x:auto}
.links a{padding:8px 14px;border-radius:999px;font-weight:500;color:var(--muted);white-space:nowrap}
.links a:hover{background:var(--foam)} .links a.on{background:var(--deep);color:#fff}
.user{display:flex;align-items:center;gap:10px;font-weight:600;font-size:.95rem}
.avatar{width:36px;height:36px;border-radius:50%;background:var(--deep);color:#fff;display:grid;place-items:center;font-weight:700;flex:none}

.wrap{max-width:1120px;margin:auto;padding:24px}

/* HERO */
.hero{position:relative;overflow:hidden;background:var(--deep);color:#fff;border-radius:28px;padding:34px 40px;display:grid;grid-template-columns:1fr 180px;gap:28px;align-items:center}
.hero .date{font-size:.9rem;color:#8fbbd0;margin-bottom:8px}
.hero h1{font-size:clamp(1.7rem,3.2vw,2.35rem);font-weight:800;line-height:1.1}
.hero p{margin-top:8px;color:#bcd8e6;max-width:50ch}
.porthole{position:relative;width:160px;height:160px;margin-inline:auto;border-radius:50%;background:#0a2f4a;border:10px solid #d5e6ee;box-shadow:inset 0 0 0 6px #8fb6c8,0 14px 30px rgba(0,0,0,.35);overflow:hidden}
.water{position:absolute;left:-50%;width:200%;height:200%;top:48%;background:rgba(39,181,201,.55);border-radius:42%;animation:spin 7s linear infinite}
.water.b{top:54%;background:rgba(39,181,201,.35);animation-duration:11s}
.bubble{position:absolute;bottom:-14px;border-radius:50%;background:rgba(255,255,255,.55);animation:rise 5s ease-in infinite}
.bubble:nth-child(3){left:28%;width:12px;height:12px}.bubble:nth-child(4){left:55%;width:9px;height:9px;animation-delay:1.6s}.bubble:nth-child(5){left:72%;width:15px;height:15px;animation-delay:3s}
@keyframes spin{to{transform:rotate(360deg)}}@keyframes rise{to{transform:translateY(-200px);opacity:0}}
@media (prefers-reduced-motion:reduce){.water,.bubble{animation:none}}

/* GRID & PANEL */
.row{display:grid;gap:20px;margin-top:20px}
.r1{grid-template-columns:1.7fr 1fr;align-items:start}
.stack{display:grid;gap:20px;align-content:start}
.panel{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:22px 26px}
.panel h2{font-size:1.15rem;color:var(--deep)}
.ph{display:flex;justify-content:space-between;align-items:baseline;gap:10px;margin-bottom:16px;flex-wrap:wrap}
.ph small{color:var(--muted)}
.sub-desc{color:var(--muted);font-size:.9rem;margin:-10px 0 16px}

/* PILIH LAYANAN (GRID KARTU BERGAMBAR SAMA SEPERTI DASBOR) */
.svc-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.svc-card{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:14px;display:flex;flex-direction:column;cursor:pointer;transition:transform .16s ease,box-shadow .16s ease,border-color .16s ease}
.svc-card:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(12,59,92,.08);border-color:#b9d7e4}
.svc-card.selected{border-color:var(--blue);box-shadow:0 0 0 3px rgba(24,119,242,.18);background:#f7fbff}
.svc-thumb{width:100%;aspect-ratio:16/10;border-radius:12px;overflow:hidden;background:var(--foam);margin-bottom:12px}
.svc-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.svc-title{font-family:'Bricolage Grotesque',sans-serif;font-weight:700;font-size:1.05rem;color:var(--ink);margin-bottom:4px}
.svc-meta{font-size:.82rem;color:var(--muted);margin-bottom:12px;display:flex;justify-content:space-between;gap:8px}
.svc-meta b{color:var(--deep)}
.svc-btn{margin-top:auto;width:100%;padding:10px 14px;border-radius:8px;border:0;background:var(--blue);color:#fff;font:700 .78rem 'Figtree',sans-serif;letter-spacing:.05em;text-transform:uppercase;cursor:pointer;text-align:center;display:block;transition:background .15s ease}
.svc-btn:hover{background:var(--blue-h)}
.svc-card.selected .svc-btn{background:var(--ok)}

/* ALERTS */
.notice{margin-top:18px;display:flex;gap:12px;align-items:flex-start;padding:13px 18px;border-radius:16px;font-weight:500;font-size:.92rem}
.n-err{background:#fde9e7;border:1px solid #f3c2be;color:#8f241d}
.n-err ul{padding-left:18px;margin:0}

/* FORM FIELDS */
label.f{display:block;font-size:.82rem;font-weight:700;color:var(--deep);margin-bottom:6px}
input[type=text],input[type=number],input[type=datetime-local],input:not([type]),select,textarea{
    width:100%;padding:10px 13px;border:1px solid var(--line);border-radius:12px;
    background:#fff;color:var(--ink);font:inherit;font-size:.93rem
}
input:focus,select:focus,textarea:focus{outline:2px solid rgba(39,181,201,.35);border-color:var(--aqua)}
textarea{min-height:84px;resize:vertical}
.field{margin-bottom:14px}

/* ITEM CUCIAN */
.item{border:1px solid var(--line);background:var(--linen);border-radius:18px;padding:16px;margin-bottom:12px;display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:12px}
.item .full{grid-column:1 / -1}
.item .row-end{display:flex;justify-content:space-between;align-items:center;gap:10px}
.unit{color:var(--muted);font-weight:500}
.sub-item{font-weight:700;color:var(--deep);font-size:.92rem}

/* METODE */
.opts{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px}
.opt{border:1.5px solid var(--line);border-radius:16px;padding:14px 16px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;background:#fff;transition:border-color .15s ease,background .15s ease}
.opt input{margin-top:3px;accent-color:var(--deep)}
.opt b{display:block;font-size:.95rem;color:var(--deep)}
.opt span{font-size:.82rem;color:var(--muted)}
.opt:has(input:checked){border-color:var(--deep);background:var(--foam)}

/* BUTTONS */
.btn{padding:11px 20px;border-radius:999px;font:700 .92rem 'Figtree';border:0;cursor:pointer;display:inline-block;text-align:center}
.btn.sun{background:var(--sun);color:#3a2a00} .btn.sun:hover{background:#ffc85a}
.btn.sec{background:var(--foam);color:var(--deep);border:1px solid var(--line)} .btn.sec:hover{background:#d9f0f5}
.btn.sm{padding:8px 16px;font-size:.84rem}
.btn-del{background:#fff;color:var(--danger);border:1px solid #f1c4c1;padding:6px 14px;font-size:.82rem;border-radius:999px;cursor:pointer;font:700 .82rem 'Figtree'}
.btn-del:hover{background:#fff1f0}

/* RINGKASAN */
.side{position:sticky;top:82px}
.tag{display:inline-block;margin-bottom:10px;font-size:.78rem;font-weight:700;padding:3px 10px;border-radius:99px;background:#d6f3f7;color:#0d7686}
.total-lbl{color:var(--muted);font-size:.86rem}
.total{font:800 2rem 'Bricolage Grotesque';color:var(--deep);margin:4px 0 6px;line-height:1.15}
.hint{color:var(--muted);font-size:.86rem;line-height:1.5}
.actions{display:flex;gap:10px;margin-top:18px;flex-wrap:wrap}
.actions .btn{flex:1}

@media (max-width:900px){
 .hero{grid-template-columns:1fr;padding:28px 24px}.porthole{order:-1;width:120px;height:120px;border-width:8px;margin:0}
 .r1{grid-template-columns:1fr}.side{position:static}.links{display:none}
 .svc-grid{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:560px){
 .user span{display:none}.panel{padding:18px}
 .item,.opts,.svc-grid{grid-template-columns:1fr}
}
</style>
</head>
<body>

<header class="nav"><div class="nav-in">
    <a href="{{ $dashUrl }}" class="brand">
        <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#0c3b5c"/><circle cx="20" cy="22" r="9.5" fill="#27b5c9" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
        Laundry
    </a>
    <nav class="links" aria-label="Menu utama">
        <a href="{{ $dashUrl }}">Dasbor</a>
        <a href="{{ route('customer.orders.create') }}" class="{{ $order ? '' : 'on' }}">Pilih layanan</a>
        <a href="{{ route('customer.orders.index') }}" class="{{ $order ? 'on' : '' }}">Pesanan saya</a>
        <a href="{{ $dashUrl }}#harga">Layanan &amp; harga</a>
        <a href="{{ $dashUrl }}#riwayat">Riwayat</a>
    </nav>
    <div class="user"><span>{{ $nama }}</span><div class="avatar">{{ $inisial }}</div></div>
</div></header>

<main class="wrap">
    <section class="hero">
        <div>
            <div class="date">{{ $hari }}</div>
            <h1>{{ $order ? 'Ubah pesanan '.$order->kode : 'Pilih layanan & pesan' }}</h1>
            <p>{{ $order ? 'Pesanan masih bisa diubah selama statusnya "diterima".' : 'Klik layanan bergambar di bawah atau pilih lewat dropdown, lalu isi berat cucian.' }}</p>
        </div>
        <div class="porthole" aria-hidden="true"><div class="water"></div><div class="water b"></div><span class="bubble"></span><span class="bubble"></span><span class="bubble"></span></div>
    </section>

    @if($errors->any())
        <div class="notice n-err" role="alert">
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ $order ? route('customer.orders.update', $order) : route('customer.orders.store') }}">
        @csrf
        @if($order) @method('PUT') @endif

        <div class="row r1">
            <div class="stack">
                {{-- PILIH LAYANAN KAMI (MENU BERGAMBAR SINKRON DENGAN DROPDOWN) --}}
                <section class="panel" id="menu-layanan">
                    <div class="ph">
                        <h2>Pilih layanan kami</h2>
                        <small>Klik kartu untuk memilih ke form cucian</small>
                    </div>
                    <div class="svc-grid">
                        @foreach($layananCards as $card)
                            <article class="svc-card" data-id="{{ $card['id'] }}" onclick="pilihDariKartu({{ $card['id'] }})">
                                <div class="svc-thumb">
                                    <img src="{{ $card['gambar'] }}" alt="{{ $card['nama'] }}" loading="lazy">
                                </div>
                                <h3 class="svc-title">{{ $card['nama'] }}</h3>
                                <div class="svc-meta">
                                    <span>{{ $card['durasi'] }}</span>
                                    <b>{{ $rp($card['tarif']) }}/{{ $card['satuan'] }}</b>
                                </div>
                                <button type="button" class="svc-btn">Pilih layanan</button>
                            </article>
                        @endforeach
                    </div>
                </section>

                @unless($pelanggan)
                    <section class="panel">
                        <div class="ph"><h2>Kontak</h2><small>Wajib untuk pesanan pertama</small></div>
                        <p class="sub-desc">Nomor ini dipakai untuk menghubungi Anda saat cucian siap.</p>
                        <div class="field" style="margin-bottom:0">
                            <label class="f" for="telepon">No. telepon</label>
                            <input id="telepon" type="text" name="telepon" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx" required>
                        </div>
                    </section>
                @endunless

                <section class="panel" id="cucian-form">
                    <div class="ph"><h2>Cucian</h2><small>Sesuai menu layanan</small></div>
                    <p class="sub-desc">Tambahkan satu atau beberapa item cucian.</p>
                    <div id="items"></div>
                    <button type="button" class="btn sec sm" onclick="tambah()">+ Tambah item</button>
                </section>

                <section class="panel">
                    <div class="ph"><h2>Pengambilan</h2></div>
                    <p class="sub-desc">Antar sendiri ke kasir atau minta dijemput.</p>
                    <div class="opts">
                        <label class="opt">
                            <input type="radio" name="metode" value="antar_sendiri" {{ $metode=='antar_sendiri' ? 'checked' : '' }} onchange="toggle()">
                            <div><b>Antar sendiri</b><span>Bawa cucian ke outlet kami</span></div>
                        </label>
                        <label class="opt">
                            <input type="radio" name="metode" value="jemput" {{ $metode=='jemput' ? 'checked' : '' }} onchange="toggle()">
                            <div><b>Dijemput</b><span>Kurir mengambil ke alamat Anda</span></div>
                        </label>
                    </div>

                    <div id="jemput" style="display:none">
                        <div class="field">
                            <label class="f" for="alamat_jemput">Alamat jemput</label>
                            <input id="alamat_jemput" type="text" name="alamat_jemput" value="{{ old('alamat_jemput', $order->alamat_jemput ?? '') }}" placeholder="Jl. ... No. ...">
                        </div>
                        <div class="field">
                            <label class="f" for="jadwal_jemput">Jadwal jemput</label>
                            <input id="jadwal_jemput" type="datetime-local" name="jadwal_jemput" value="{{ old('jadwal_jemput', optional($order?->jadwal_jemput)->format('Y-m-d\TH:i')) }}">
                        </div>
                    </div>

                    <div class="field" style="margin-bottom:0">
                        <label class="f" for="catatan">Catatan</label>
                        <textarea id="catatan" name="catatan" placeholder="Opsional">{{ old('catatan', $order->catatan ?? '') }}</textarea>
                    </div>
                </section>
            </div>

            <aside class="side">
                <div class="panel">
                    <span class="tag">Ringkasan</span>
                    <div class="total-lbl">Perkiraan total</div>
                    <div class="total" id="total">Rp 0</div>
                    <p class="hint">Harga akhir dihitung ulang oleh sistem saat pesanan dikirim. Pembayaran dilakukan saat pengambilan di kasir.</p>
                    <div class="actions">
                        <button type="submit" class="btn sun">{{ $order ? 'Simpan perubahan' : 'Kirim pesanan' }}</button>
                        <a class="btn sec" href="{{ route('customer.orders.index') }}">Batal</a>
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
let barisAktif = null;

const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

function tambah(d = {}) {
    const opsiL = ['<option value="">- pilih layanan -</option>'].concat(
        layanan.map(l => `<option value="${l.id}" ${l.id == d.layanan_id ? 'selected' : ''}>${l.nama} (${rp(l.tarif)}/${l.satuan})</option>`)
    ).join('');
    const opsiB = ['<option value="">- bahan -</option>'].concat(
        bahan.map(b => `<option ${b == d.bahan ? 'selected' : ''}>${b}</option>`)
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

function pilihDariKartu(layananId) {
    const rows = Array.from(document.querySelectorAll('#items .item'));
    let target = rows.find(r => !r.querySelector('select').value);

    if (!target) {
        if (rows.length === 1) {
            target = rows[0];
        } else if (barisAktif && document.body.contains(barisAktif)) {
            target = barisAktif;
        } else {
            tambah({ layanan_id: layananId });
            const allRows = document.querySelectorAll('#items .item');
            target = allRows[allRows.length - 1];
        }
    }

    const select = target.querySelector('select');
    select.value = String(layananId);
    barisAktif = target;
    hitung();

    const jumlahInput = target.querySelector('input[type=number]');
    document.getElementById('cucian-form').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    setTimeout(() => jumlahInput.focus(), 180);
}

function hapus(btn) {
    const rows = document.querySelectorAll('#items .item');
    if (rows.length <= 1) {
        const row = rows[0];
        row.querySelector('select').value = '';
        row.querySelector('input[type=number]').value = '';
        row.querySelector('select[name*="[bahan]"]').value = '';
        row.querySelector('input[name*="[keterangan]"]').value = '';
    } else {
        const removed = btn.closest('.item');
        if (barisAktif === removed) barisAktif = null;
        removed.remove();
    }
    hitung();
}

function sinkronKartu(terpilihIds) {
    document.querySelectorAll('.svc-card').forEach(card => {
        const aktif = terpilihIds.has(String(card.dataset.id));
        card.classList.toggle('selected', aktif);
        card.querySelector('.svc-btn').textContent = aktif ? '✓ Dipilih' : 'Pilih layanan';
    });
}

function hitung() {
    let total = 0;
    const terpilih = new Set();

    document.querySelectorAll('#items .item').forEach(el => {
        const val = el.querySelector('select').value;
        if (val) terpilih.add(String(val));
        const l = layanan.find(x => x.id == val);
        const jml = parseFloat(el.querySelector('input[type=number]').value) || 0;
        const sub = l ? l.tarif * jml : 0;
        el.querySelector('.unit').textContent = l ? '(' + l.satuan + ')' : '';
        el.querySelector('.subtotal').textContent = rp(sub);
        total += sub;
    });

    document.getElementById('total').textContent = rp(total);
    sinkronKartu(terpilih);
}

function toggle() {
    document.getElementById('jemput').style.display =
        document.querySelector('[name=metode]:checked').value === 'jemput' ? 'block' : 'none';
}

const itemsBox = document.getElementById('items');
itemsBox.addEventListener('input', hitung);
itemsBox.addEventListener('change', hitung);
itemsBox.addEventListener('focusin', e => {
    const row = e.target.closest('.item');
    if (row) barisAktif = row;
});

@json($rows).forEach(tambah);
toggle();
hitung();
</script>
</body>
</html>
