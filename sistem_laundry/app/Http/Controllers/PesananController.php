<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Transaksi::with('pelanggan')
            ->latest()
            ->paginate(10);

        return view('pesanan.index', compact('pesanan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::orderBy('nama')->get();

        $layanan = Layanan::where('aktif', true)
            ->orderBy('nama')
            ->get();

        return view('pesanan.create', compact(
            'pelanggan',
            'layanan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'catatan' => 'nullable|string|max:500',

            'layanan' => 'required|array|min:1',
            'layanan.*.id' => 'required|exists:layanan,id',
            'layanan.*.jumlah' => 'required|numeric|min:0.01|max:999999',
        ]);

        return DB::transaction(function () use ($request) {

            $transaksi = Transaksi::create([
                'pelanggan_id' => $request->pelanggan_id,
                'status' => 'diterima',
                'total' => 0,
                'catatan' => $request->catatan,
            ]);

            $total = 0;
            $durasiTerbesar = 0;

            foreach ($request->layanan as $item) {

                $layanan = Layanan::where('aktif', true)
                    ->find($item['id']);

                if (!$layanan) {
                    throw ValidationException::withMessages([
                        'layanan' => 'Layanan tidak tersedia atau sudah tidak aktif.',
                    ]);
                }

                $jumlah = (float) $item['jumlah'];

                $subtotal = (int) round(
                    $layanan->tarif * $jumlah
                );

                $transaksi->detail()->create([
                    'layanan_id' => $layanan->id,
                    'jumlah' => $jumlah,
                    'tarif' => $layanan->tarif,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;

                $durasiTerbesar = max(
                    $durasiTerbesar,
                    $layanan->durasi_jam
                );
            }

            $transaksi->update([
                'kode' => 'TRX-' . str_pad(
                    $transaksi->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                ),
                'total' => $total,
                'estimasi_selesai' => now()->addHours(
                    max(1, $durasiTerbesar)
                ),
            ]);

            return redirect()
                ->route('pesanan.show', $transaksi->id)
                ->with('success', 'Pesanan berhasil dibuat.');
        });
    }

    public function show(Transaksi $pesanan)
    {
        $pesanan->load([
            'pelanggan',
            'detail.layanan',
        ]);

        return view('pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Transaksi $pesanan)
    {
        $request->validate([
            'status' => 'required|in:diterima,dicuci,selesai,diambil',
        ]);

        $statusBaru = $request->status;

        if ($pesanan->status === 'diambil' && $statusBaru !== 'diambil') {
            return back()->with(
                'error',
                'Pesanan yang sudah diambil tidak dapat diubah statusnya.'
            );
        }

        $data = [
            'status' => $statusBaru,
        ];

        if ($statusBaru === 'diambil') {
            $data['diambil_pada'] = now();

            // Pembayaran dianggap lunas saat pesanan diambil.
            if (!$pesanan->dibayar_pada) {
                $data['dibayar_pada'] = now();
            }
        }

        $pesanan->update($data);

        return back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    }

    public function destroy(Transaksi $pesanan)
    {
        if ($pesanan->status === 'diambil') {
            return back()->with(
                'error',
                'Pesanan yang sudah diambil tidak dapat dihapus.'
            );
        }

        $pesanan->delete();

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
