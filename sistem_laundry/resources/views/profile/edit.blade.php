@php
    $isAdmin   = ($user->role ?? 'customer') === 'admin';
    $nama      = $user->name ?? 'Pengguna';
    $inisial   = strtoupper(mb_substr($nama, 0, 1));
    $pelanggan = $pelanggan ?? null;
    $status    = session('status');
    $backUrl   = $isAdmin ? route('admin.dashboard') : route('customer.dashboard');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Kelola Akun &amp; Kata Sandi - Laundry</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--deep:#0c3b5c;--ink:#14283a;--muted:#5d7488;--aqua:#27b5c9;--foam:#eaf7fa;--linen:#f4f8fa;--card:#fff;--line:#dbe8ee;--sun:#f5b83d;--ok:#1f9d6b;--danger:#d6453d}
*{box-sizing:border-box;margin:0}
body{font-family:'Figtree',system-ui,sans-serif;color:var(--ink);background:var(--linen);line-height:1.55}
h1,h2{font-family:'Bricolage Grotesque',sans-serif;letter-spacing:-.02em}
a{color:inherit;text-decoration:none}
:focus-visible{outline:3px solid var(--sun);outline-offset:2px}

.nav{background:{{ $isAdmin ? 'var(--deep)' : 'var(--card)' }};border-bottom:1px solid {{ $isAdmin ? 'transparent' : 'var(--line)' }};position:sticky;top:0;z-index:5}
.nav-in{max-width:1120px;margin:auto;padding:12px 24px;display:flex;align-items:center;gap:26px}
.brand{display:flex;align-items:center;gap:10px;font:800 1.2rem 'Bricolage Grotesque';color:{{ $isAdmin ? '#fff' : 'var(--deep)' }}}
.brand svg{width:32px;height:32px}
.brand em{font:600 .72rem 'Figtree';font-style:normal;background:var(--sun);color:#3a2a00;padding:2px 9px;border-radius:99px}
.links{display:flex;gap:4px;flex:1;overflow-x:auto}
.links a{padding:8px 14px;border-radius:999px;font-weight:500;color:{{ $isAdmin ? '#a9cbdc' : 'var(--muted)' }};white-space:nowrap}
.links a:hover{background:{{ $isAdmin ? '#12486d' : 'var(--foam)' }};color:{{ $isAdmin ? '#fff' : 'var(--ink)' }}}
.user{display:flex;align-items:center;gap:10px;font-weight:600;font-size:.95rem;color:{{ $isAdmin ? '#fff' : 'var(--ink)' }}}
.avatar{width:36px;height:36px;border-radius:50%;background:{{ $isAdmin ? 'var(--sun)' : 'var(--deep)' }};color:{{ $isAdmin ? '#3a2a00' : '#fff' }};display:grid;place-items:center;font-weight:700;flex:none}

.wrap{max-width:960px;margin:auto;padding:24px}
.head{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:20px}
.head h1{font-size:clamp(1.5rem,3vw,2.1rem);font-weight:800;color:var(--deep)}
.head p{color:var(--muted);font-size:.93rem}

.stack{display:grid;gap:20px}
.panel{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:24px 28px}
.panel h2{font-size:1.18rem;color:var(--deep);margin-bottom:4px}
.sub-desc{color:var(--muted);font-size:.9rem;margin-bottom:18px}

.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.field{margin-bottom:14px}
.field label{display:block;font-size:.84rem;font-weight:700;color:var(--deep);margin-bottom:6px}
.field input,.field textarea{width:100%;padding:10px 13px;border:1px solid var(--line);border-radius:12px;background:#fff;color:var(--ink);font:inherit;font-size:.94rem}
.field input:focus,.field textarea:focus{outline:2px solid rgba(39,181,201,.35);border-color:var(--aqua)}
.field textarea{min-height:80px;resize:vertical}
.err{color:var(--danger);font-size:.82rem;margin-top:5px;font-weight:600}

.btn{padding:10px 20px;border-radius:999px;font:700 .9rem 'Figtree';border:0;cursor:pointer;display:inline-block;text-align:center}
.btn.pri{background:var(--deep);color:#fff} .btn.pri:hover{background:#12486d}
.btn.sec{background:var(--foam);color:var(--deep);border:1px solid var(--line)} .btn.sec:hover{background:#d9f0f5}
.btn.del{background:#fff;color:var(--danger);border:1px solid #f1c4c1} .btn.del:hover{background:#fff1f0}

.notice{margin-bottom:16px;padding:12px 16px;border-radius:14px;font-weight:600;font-size:.9rem}
.n-ok{background:#d9f3e7;border:1px solid #a8dec4;color:#136b47}
.n-err{background:#fde9e7;border:1px solid #f3c2be;color:#8f241d}
.danger-zone{border-color:#f3c2be}
.danger-zone h2{color:var(--danger)}

@media (max-width:720px){.links{display:none}.grid-2{grid-template-columns:1fr}.panel{padding:20px}}
@media (max-width:520px){.user span{display:none}}
</style>
</head>
<body>

<header class="nav"><div class="nav-in">
    <a href="{{ $backUrl }}" class="brand">
        @if($isAdmin)
            <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#27b5c9"/><circle cx="20" cy="22" r="9.5" fill="#0c3b5c" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
            Laundry <em>Admin</em>
        @else
            <svg viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="5" y="3" width="30" height="34" rx="7" fill="#0c3b5c"/><circle cx="20" cy="22" r="9.5" fill="#27b5c9" stroke="#eaf7fa" stroke-width="2.5"/><path d="M11 22c3-2.5 6 2.5 9 0s6 2.5 9 0v7a9.5 9.5 0 0 1-18 0z" fill="#eaf7fa" opacity=".55"/><circle cx="11" cy="9" r="1.7" fill="#f5b83d"/><circle cx="16" cy="9" r="1.7" fill="#eaf7fa"/></svg>
            Laundry
        @endif
    </a>
    <nav class="links" aria-label="Menu utama">
        @if($isAdmin)
            <a href="{{ route('admin.dashboard') }}">Dasbor</a>
            <a href="{{ route('admin.antrean') }}">Antrean</a>
            <a href="{{ route('admin.transaksi.index') }}">Pesanan</a>
            <a href="{{ route('admin.layanan.index') }}">Layanan</a>
            <a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
            <a href="{{ route('admin.stok.index') }}">Stok</a>
            <a href="{{ route('admin.laporan.index') }}">Laporan</a>
        @else
            <a href="{{ route('customer.dashboard') }}">Dasbor</a>
            <a href="{{ route('customer.orders.create') }}">Pilih layanan</a>
            <a href="{{ route('customer.orders.index') }}">Pesanan saya</a>
            <a href="{{ route('customer.layanan') }}">Layanan &amp; harga</a>
            <a href="{{ route('customer.riwayat') }}">Riwayat</a>
        @endif
    </nav>
    <div class="user"><span>{{ $nama }}</span><div class="avatar">{{ $inisial }}</div></div>
</div></header>

<main class="wrap">
    <div class="head">
        <div>
            <h1>Kelola Akun &amp; Kata Sandi</h1>
            <p>Perbarui data diri, alamat email, dan kata sandi akun Anda.</p>
        </div>
        <a class="btn sec" href="{{ $backUrl }}">&larr; Kembali ke Dasbor</a>
    </div>

    <div class="stack">
        {{-- INFORMASI AKUN & DATA DIRI --}}
        <section class="panel">
            <h2>Informasi Akun &amp; Data Diri</h2>
            <p class="sub-desc">Pastikan data Anda benar agar mudah dihubungi saat cucian selesai atau diantar.</p>

            @if($status === 'profile-updated')
                <div class="notice n-ok" role="status">Profil dan data diri berhasil disimpan.</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="grid-2">
                    <div class="field">
                        <label for="name">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        @error('name') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                        @error('email') <div class="err">{{ $message }}</div> @enderror
                    </div>
                </div>

                @unless($isAdmin)
                    <div class="field">
                        <label for="telepon">No. telepon / WhatsApp</label>
                        <input id="telepon" name="telepon" type="text" value="{{ old('telepon', $pelanggan->telepon ?? '') }}" placeholder="08xxxxxxxxxx">
                        @error('telepon') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="alamat">Alamat lengkap</label>
                        <textarea id="alamat" name="alamat" placeholder="Jl. ... No. ..., Kecamatan, Kota">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
                        @error('alamat') <div class="err">{{ $message }}</div> @enderror
                    </div>
                @endunless

                <button type="submit" class="btn pri">Simpan perubahan</button>
            </form>
        </section>

        {{-- UBAH KATA SANDI --}}
        <section class="panel">
            <h2>Ubah Kata Sandi</h2>
            <p class="sub-desc">Gunakan kata sandi yang kuat minimal 8 karakter untuk menjaga keamanan akun.</p>

            @if($status === 'password-updated')
                <div class="notice n-ok" role="status">Kata sandi berhasil diperbarui.</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="field">
                    <label for="current_password">Kata sandi saat ini</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                    @foreach($errors->updatePassword->get('current_password') as $msg)
                        <div class="err">{{ $msg }}</div>
                    @endforeach
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label for="password">Kata sandi baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required>
                        @foreach($errors->updatePassword->get('password') as $msg)
                            <div class="err">{{ $msg }}</div>
                        @endforeach
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Konfirmasi kata sandi baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                        @foreach($errors->updatePassword->get('password_confirmation') as $msg)
                            <div class="err">{{ $msg }}</div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn pri">Ubah kata sandi</button>
            </form>
        </section>

        {{-- HAPUS AKUN --}}
        <section class="panel danger-zone">
            <h2>Hapus Akun</h2>
            <p class="sub-desc">Tindakan ini akan menghapus akun Anda secara permanen. Masukkan kata sandi untuk konfirmasi.</p>

            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun Anda secara permanen?')">
                @csrf
                @method('DELETE')

                <div class="field">
                    <label for="delete_password">Kata sandi konfirmasi</label>
                    <input id="delete_password" name="password" type="password" placeholder="Masukkan kata sandi saat ini" required>
                    @foreach($errors->userDeletion->get('password') as $msg)
                        <div class="err">{{ $msg }}</div>
                    @endforeach
                </div>

                <button type="submit" class="btn del">Hapus akun permanen</button>
            </form>
        </section>
    </div>
</main>

</body>
</html>
