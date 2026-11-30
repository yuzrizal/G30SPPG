<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user     = $request->user();
        $customer = $this->cariPelanggan($user);

        $kosong = [
            'ringkasan'    => ['total_pesanan' => 0, 'diproses' => 0, 'siap_diambil' => 0, 'total_belanja' => 0],
            'pesananAktif' => [],
            'siapDiambil'  => [],
            'riwayat'      => [],
            'loyalti'      => ['stempel' => 0, 'target' => 10],
            'jadwal'       => null,
        ];

        $data = $customer ? $this->dataTransaksi($customer->id) : $kosong;

        return view('customer.dashboard', $data + [
            'customer'       => $customer,
            'daftarLayanan'  => $this->daftarLayanan(),
            'pilihanLayanan' => $this->pilihanLayanan(),
            'promo'          => null,
        ]);
    }

    private function cariPelanggan($user)
    {
        return DB::table('pelanggan')->where('user_id', $user->id)->first();
    }

    private function dataTransaksi(int $pelangganId): array
    {
        $semua = DB::table('transaksi')
            ->where('pelanggan_id', $pelangganId)
            ->orderByDesc('created_at')
            ->get();

        $detail = DB::table('detail_transaksi as d')
            ->join('layanan as l', 'l.id', '=', 'd.layanan_id')
            ->whereIn('d.transaksi_id', $semua->pluck('id'))
            ->select('d.transaksi_id', 'l.nama', 'l.satuan', 'd.jumlah')
            ->get()
            ->groupBy('transaksi_id');

        $bentuk = function ($t) use ($detail) {
            $rows = $detail->get($t->id, collect());

            return [
                'id'       => $t->id,
                'kode'     => $t->kode ?: 'TRX-' . str_pad($t->id, 4, '0', STR_PAD_LEFT),
                'layanan'  => $rows->pluck('nama')->unique()->implode(', ') ?: '-',
                'berat'    => (float) $rows->sum('jumlah'),
                'satuan'   => $rows->pluck('satuan')->unique()->count() === 1
                    ? $rows->first()->satuan
                    : 'item',
                'total'    => (int) $t->total,
                'lunas'    => ! is_null($t->dibayar_pada),
                'estimasi' => $t->estimasi_selesai
                    ? Carbon::parse($t->estimasi_selesai)->locale('id')->translatedFormat('d M, H.i')
                    : '-',
                'tgl'      => Carbon::parse($t->created_at)->locale('id')->translatedFormat('d M Y'),
            ];
        };

        $label = ['diterima' => 'Diterima', 'dicuci' => 'Dicuci', 'selesai' => 'Siap diambil', 'diambil' => 'Selesai'];
        $tahap = ['diterima' => 1, 'dicuci' => 2, 'selesai' => 5];

        $aktif = $semua->filter(
            fn ($t) => in_array($t->status, ['diterima', 'dicuci'], true)
                || ($t->status === 'selesai' && is_null($t->dibayar_pada))
        )->sortBy('estimasi_selesai');

        $siap       = $semua->where('status', 'selesai');
        $siapUnpaid = $siap->filter(fn ($t) => is_null($t->dibayar_pada));
        $riwayatSrc = $semua->filter(
            fn ($t) => $t->status === 'diambil' || ($t->status === 'selesai' && ! is_null($t->dibayar_pada))
        );

        $selesaiCount = $riwayatSrc->count();
        $stempel = $selesaiCount % 10;
        if ($selesaiCount > 0 && $stempel === 0) {
            $stempel = 10;
        }

        $jemput = $aktif->first(fn ($t) => ($t->metode ?? null) === 'jemput' && ! empty($t->jadwal_jemput));
        $jadwal = $jemput ? [
            'tipe'   => 'Jemput',
            'waktu'  => Carbon::parse($jemput->jadwal_jemput)->locale('id')->translatedFormat('l, d M Y · H.i'),
            'alamat' => $jemput->alamat_jemput ?: '-',
        ] : null;

        return [
            'ringkasan' => [
                'total_pesanan' => $semua->count(),
                'diproses'      => $semua->whereIn('status', ['diterima', 'dicuci'])->count(),
                'siap_diambil'  => $siap->count(),
                'total_belanja' => (int) $semua->sum('total'),
            ],
            'pesananAktif' => $aktif->map(fn ($t) => $bentuk($t) + ['tahap' => $tahap[$t->status] ?? 1])->values()->all(),
            'siapDiambil'  => $siapUnpaid->map(fn ($t) => $bentuk($t))->values()->all(),
            'riwayat'      => $riwayatSrc->take(5)->map(function ($t) use ($bentuk, $label) {
                $statusText = $t->status === 'selesai' && ! is_null($t->dibayar_pada)
                    ? 'Lunas'
                    : ($label[$t->status] ?? ucfirst($t->status));

                return ['status' => $statusText] + $bentuk($t);
            })->values()->all(),
            'loyalti'      => ['stempel' => $stempel, 'target' => 10],
            'jadwal'       => $jadwal,
        ];
    }

    private function daftarLayanan(): array
    {
        return DB::table('layanan')->where('aktif', true)->orderBy('nama')->get()
            ->map(fn ($l) => [
                'slug'   => $l->slug ?: \Illuminate\Support\Str::slug($l->nama),
                'nama'   => $l->nama,
                'harga'  => (int) $l->tarif,
                'satuan' => $l->satuan,
                'durasi' => $l->durasi_jam < 24 ? $l->durasi_jam . ' jam' : round($l->durasi_jam / 24) . ' hari',
            ])->all();
    }

    private function pilihanLayanan(): array
    {
        $gambarDefault = [
            'cuci-setrika'     => 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=800&q=80',
            'cuci-kering'      => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=800&q=80',
            'express-6-jam'    => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?auto=format&fit=crop&w=800&q=80',
            'selimut-bedcover' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80',
            'sepatu'           => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80',
        ];
        $fallbackImg = 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=800&q=80';

        $deskripsiDefault = [
            'cuci-setrika'     => 'Cuci bersih, pengeringan higienis, setrika uap, dan lipat rapi per kilogram.',
            'cuci-kering'      => 'Cuci bersih dan keringkan higienis siap lipat dengan deterjen pilihan.',
            'express-6-jam'    => 'Layanan kilat selesai dalam 6 jam untuk kebutuhan mendesak Anda.',
            'selimut-bedcover' => 'Cuci bersih menyeluruh, pengeringan higienis, dan pengemasan rapi bebas debu.',
            'sepatu'           => 'Deep cleaning sepatu mulai dari sol, upper, hingga tali sepatu.',
        ];

        return DB::table('layanan')->where('aktif', true)->orderBy('nama')->get()
            ->map(function ($l) use ($gambarDefault, $deskripsiDefault, $fallbackImg) {
                $slug = $l->slug ?: \Illuminate\Support\Str::slug($l->nama);

                return [
                    'slug'      => $slug,
                    'nama'      => $l->nama,
                    'harga'     => (int) $l->tarif,
                    'satuan'    => $l->satuan,
                    'durasi'    => $l->durasi_jam < 24 ? $l->durasi_jam . ' jam' : round($l->durasi_jam / 24) . ' hari',
                    'gambar'    => $l->gambar ?: ($gambarDefault[$slug] ?? $fallbackImg),
                    'deskripsi' => $l->deskripsi ?: ($deskripsiDefault[$slug] ?? 'Layanan laundry profesional dengan penanganan sesuai jenis bahan.'),
                    'url'       => route('customer.orders.create', ['layanan' => $slug]),
                ];
            })->all();
    }
}
