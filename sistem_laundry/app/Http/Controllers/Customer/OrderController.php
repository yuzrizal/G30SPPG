<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    const BAHAN = ['Katun', 'Jeans', 'Sutra', 'Wol', 'Linen', 'Sintetis', 'Kulit/Suede', 'Campuran'];

    private function pelanggan(): ?Pelanggan
    {
        return Pelanggan::where('user_id', auth()->id())->first();
    }

    private function milikSaya(Transaksi $transaksi): void
    {
        abort_unless($transaksi->pelanggan?->user_id === auth()->id(), 403);
    }

    private function bolehDiubah(Transaksi $transaksi): void
    {
        abort_unless($transaksi->status === 'diterima', 403, 'Pesanan sudah diproses, tidak bisa diubah.');
    }

    public function index()
    {
        $orders = Transaksi::with('detail.layanan')
            ->whereHas('pelanggan', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function riwayat()
    {
        $orders = Transaksi::with('detail.layanan')
            ->whereHas('pelanggan', fn ($q) => $q->where('user_id', auth()->id()))
            ->where(function ($q) {
                $q->where('status', 'diambil')
                    ->orWhere(fn ($w) => $w->where('status', 'selesai')->whereNotNull('dibayar_pada'));
            })
            ->latest('id')
            ->paginate(10);

        return view('customer.orders.riwayat', compact('orders'));
    }

    public function create(Request $request)
    {
        return view('customer.orders.form', [
            'order'     => null,
            'layanan'   => Layanan::where('aktif', true)->orderBy('nama')->get(),
            'bahan'     => self::BAHAN,
            'pelanggan' => $this->pelanggan(),
            'dipilih'   => Layanan::where('slug', $request->query('layanan'))->value('id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $pelanggan = Pelanggan::firstOrCreate(
                ['user_id' => auth()->id()],
                ['nama' => auth()->user()->name, 'telepon' => $data['telepon'] ?? '']
            );

            $trx = Transaksi::create([
                'pelanggan_id'  => $pelanggan->id,
                'status'        => 'diterima',
                'metode'        => $data['metode'],
                'alamat_jemput' => $data['alamat_jemput'] ?? null,
                'jadwal_jemput' => $data['jadwal_jemput'] ?? null,
                'catatan'       => $data['catatan'] ?? null,
            ]);

            $this->simpanItem($trx, $data['items']);
            $trx->update(['kode' => 'LD-' . str_pad($trx->id, 4, '0', STR_PAD_LEFT)]);
        });

        return redirect()->route('customer.orders.index')->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Transaksi $transaksi)
    {
        $this->milikSaya($transaksi);
        return view('customer.orders.show', ['order' => $transaksi->load('detail.layanan')]);
    }

    public function edit(Transaksi $transaksi)
    {
        $this->milikSaya($transaksi);
        $this->bolehDiubah($transaksi);

        return view('customer.orders.form', [
            'order'     => $transaksi->load('detail'),
            'layanan'   => Layanan::where('aktif', true)->orderBy('nama')->get(),
            'bahan'     => self::BAHAN,
            'pelanggan' => $this->pelanggan(),
            'dipilih'   => null,
        ]);
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $this->milikSaya($transaksi);
        $this->bolehDiubah($transaksi);
        $data = $this->validasi($request, false);

        DB::transaction(function () use ($transaksi, $data) {
            $transaksi->update([
                'metode'        => $data['metode'],
                'alamat_jemput' => $data['alamat_jemput'] ?? null,
                'jadwal_jemput' => $data['jadwal_jemput'] ?? null,
                'catatan'       => $data['catatan'] ?? null,
            ]);
            $transaksi->detail()->delete();
            $this->simpanItem($transaksi, $data['items']);
        });

        return redirect()->route('customer.orders.index')->with('success', 'Pesanan diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $this->milikSaya($transaksi);
        $this->bolehDiubah($transaksi);
        $transaksi->delete(); // detail ikut terhapus (cascade)

        return redirect()->route('customer.orders.index')->with('success', 'Pesanan dibatalkan.');
    }

    public function bayar(Transaksi $transaksi)
    {
        $this->milikSaya($transaksi);

        if ($transaksi->lunas()) {
            return redirect()->route('customer.orders.nota', $transaksi)
                ->with('success', 'Pesanan ini sudah lunas.');
        }

        if (! in_array($transaksi->status, ['selesai', 'diambil'], true)) {
            return back()->with('error', 'Pembayaran dapat dilakukan setelah pesanan selesai diproses.');
        }

        $transaksi->update(['dibayar_pada' => now()]);

        return redirect()->route('customer.orders.nota', $transaksi)
            ->with('success', 'Pembayaran berhasil! Silakan cetak atau simpan nota PDF Anda.');
    }

    public function nota(Transaksi $transaksi)
    {
        $this->milikSaya($transaksi);

        return view('customer.orders.nota', [
            'order' => $transaksi->load('pelanggan', 'detail.layanan'),
        ]);
    }

    private function validasi(Request $request, bool $cekTelepon = true): array
    {
        return $request->validate([
            'telepon'               => [$cekTelepon && ! $this->pelanggan() ? 'required' : 'nullable', 'string', 'max:20', 'unique:pelanggan,telepon'],
            'metode'                => 'required|in:antar_sendiri,jemput',
            'alamat_jemput'         => 'required_if:metode,jemput|nullable|string|max:255',
            'jadwal_jemput'         => 'required_if:metode,jemput|nullable|date|after:now',
            'catatan'               => 'nullable|string|max:500',
            'items'                 => 'required|array|min:1',
            'items.*.layanan_id'    => 'required|exists:layanan,id',
            'items.*.jumlah'        => 'required|numeric|min:0.1|max:999',
            'items.*.bahan'         => 'nullable|in:' . implode(',', self::BAHAN),
            'items.*.keterangan'    => 'nullable|string|max:255',
        ]);
    }

    /** Harga SELALU dihitung server, jangan percaya angka dari form. */
    private function simpanItem(Transaksi $trx, array $items): void
    {
        $total = 0; $maxJam = 0;

        foreach ($items as $it) {
            $layanan  = Layanan::findOrFail($it['layanan_id']);
            $subtotal = (int) round($layanan->tarif * $it['jumlah']);
            $total   += $subtotal;
            $maxJam   = max($maxJam, $layanan->durasi_jam);

            $trx->detail()->create([
                'layanan_id' => $layanan->id,
                'jumlah'     => $it['jumlah'],
                'tarif'      => $layanan->tarif,
                'subtotal'   => $subtotal,
                'bahan'      => $it['bahan'] ?? null,
                'keterangan' => $it['keterangan'] ?? null,
            ]);
        }

        $trx->update(['total' => $total, 'estimasi_selesai' => now()->addHours($maxJam)]);
    }
}