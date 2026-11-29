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
        ];

        $data = $customer ? $this->dataTransaksi($customer->id) : $kosong;

        return view('customer.dashboard', $data + [
            'customer'      => $customer,
            'daftarLayanan' => $this->daftarLayanan(),
            'jadwal'        => false,   // belum ada tabelnya, bagian ini disembunyikan
            'promo'         => false,
        ]);
    }

    /** SATU-SATUNYA bagian yang perlu disesuaikan: cara akun terhubung ke tabel `pelanggan`. */
    private function cariPelanggan($user)
    {
        return DB::table('pelanggan')->where('id', $user->pelanggan_id ?? 0)->first();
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
            ->select('d.transaksi_id', 'l.nama', 'd.jumlah')
            ->get()
            ->groupBy('transaksi_id');

        $bentuk = function ($t) use ($detail) {
            $rows = $detail->get($t->id, collect());

            return [
                'kode'     => $t->kode ?: 'TRX-' . str_pad($t->id, 4, '0', STR_PAD_LEFT),
                'layanan'  => $rows->pluck('nama')->unique()->implode(', ') ?: '-',
                'berat'    => (float) $rows->sum('jumlah'),
                'total'    => (int) $t->total,
                'lunas'    => ! is_null($t->dibayar_pada),
                'estimasi' => $t->estimasi_selesai
                    ? Carbon::parse($t->estimasi_selesai)->locale('id')->translatedFormat('d M, H.i')
                    : '-',
                'tgl'      => Carbon::parse($t->created_at)->locale('id')->translatedFormat('d M Y'),
            ];
        };

        $label = ['diterima' => 'Diterima', 'dicuci' => 'Dicuci', 'selesai' => 'Siap diambil', 'diambil' => 'Selesai'];
        $tahap = ['diterima' => 1, 'dicuci' => 2];

        $aktif   = $semua->whereIn('status', ['diterima', 'dicuci'])->sortBy('estimasi_selesai');
        $siap    = $semua->where('status', 'selesai');
        $diambil = $semua->where('status', 'diambil');

        $stempel = $diambil->count() % 10;
        if ($diambil->count() > 0 && $stempel === 0) {
            $stempel = 10;
        }

        return [
            'ringkasan' => [
                'total_pesanan' => $semua->count(),
                'diproses'      => $aktif->count(),
                'siap_diambil'  => $siap->count(),
                'total_belanja' => (int) $diambil->sum('total'),
            ],
            'pesananAktif' => $aktif->map(fn ($t) => $bentuk($t) + ['tahap' => $tahap[$t->status]])->values()->all(),
            'siapDiambil'  => $siap->map(fn ($t) => $bentuk($t))->values()->all(),
            'riwayat'      => $semua->take(5)->map(fn ($t) => ['status' => $label[$t->status]] + $bentuk($t))->values()->all(),
            'loyalti'      => ['stempel' => $stempel, 'target' => 10],
        ];
    }

    private function daftarLayanan(): array
    {
        return DB::table('layanan')->where('aktif', true)->orderBy('nama')->get()
            ->map(fn ($l) => [
                'nama'   => $l->nama,
                'harga'  => (int) $l->tarif,
                'satuan' => $l->satuan,
                'durasi' => $l->durasi_jam < 24 ? $l->durasi_jam . ' jam' : round($l->durasi_jam / 24) . ' hari',
            ])->all();
    }
}