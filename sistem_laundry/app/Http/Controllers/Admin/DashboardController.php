<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\StokBahan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $belumAda = collect(['pelanggan', 'layanan', 'transaksi', 'detail_transaksi'])
            ->reject(fn ($tabel) => Schema::hasTable($tabel));

        if ($belumAda->isNotEmpty()) {
            return response(
                'Tabel belum ada: ' . $belumAda->implode(', ') . '. Cek dengan: php artisan migrate:status',
                503
            )->header('Content-Type', 'text/plain');
        }

        $hariIni = today();

        $ringkasan = [
            'pesanan_hari_ini'    => Transaksi::whereDate('created_at', $hariIni)->count(),
            'pendapatan_hari_ini' => (int) Transaksi::whereDate('dibayar_pada', $hariIni)->sum('total'),
            'diproses'            => Transaksi::whereIn('status', ['diterima', 'dicuci'])->count(),
            'siap_diambil'        => Transaksi::where('status', 'selesai')->count(),
            'belum_bayar'         => Transaksi::whereNull('dibayar_pada')->count(),
            'belum_bayar_total'   => (int) Transaksi::whereNull('dibayar_pada')->sum('total'),
            'pelanggan_total'     => Pelanggan::count(),
            'pelanggan_baru'      => Pelanggan::where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        $formatDetail = function (Transaksi $t): array {
            $satuans = $t->detail->pluck('layanan.satuan')->filter()->unique();

            return [
                'layanan' => $t->detail->pluck('layanan.nama')->filter()->unique()->implode(', ') ?: '-',
                'berat'   => (float) $t->detail->sum('jumlah'),
                'satuan'  => $satuans->count() === 1 ? $satuans->first() : 'item',
            ];
        };

        $urutanStatus = ['diterima' => 1, 'dicuci' => 2, 'selesai' => 3];

        $antrean = Transaksi::with('pelanggan', 'detail.layanan')
            ->whereIn('status', ['diterima', 'dicuci', 'selesai'])
            ->latest('id')
            ->get()
            ->sortBy(fn ($t) => $urutanStatus[$t->status] ?? 9)
            ->map(function (Transaksi $t) use ($formatDetail) {
                $info = $formatDetail($t);

                return [
                    'id'          => $t->id,
                    'kode'        => $t->kode ?: 'LD-' . str_pad((string) $t->id, 4, '0', STR_PAD_LEFT),
                    'pelanggan'   => $t->pelanggan?->nama ?? 'Pelanggan',
                    'layanan'     => $info['layanan'],
                    'berat'       => $info['berat'],
                    'satuan'      => $info['satuan'],
                    'tahap'       => match ($t->status) {
                        'diterima' => 1,
                        'dicuci'   => 2,
                        'selesai'  => 5,
                        default    => 5,
                    },
                    'next_status' => $t->statusBerikutnya(),
                    'next_label'  => match ($t->status) {
                        'diterima' => 'Terima & Cuci',
                        'dicuci'   => 'Selesai (Siap diambil)',
                        'selesai'  => 'Serahkan ke pelanggan',
                        default    => null,
                    },
                    'estimasi'    => $t->estimasi_selesai
                        ? $t->estimasi_selesai->locale('id')->translatedFormat('d M, H.i')
                        : '-',
                    'total'       => (int) $t->total,
                    'lunas'       => $t->lunas(),
                    'metode'      => $t->metode ?? 'antar_sendiri',
                ];
            })
            ->values()
            ->all();

        $pesananTerbaru = Transaksi::with('pelanggan', 'detail.layanan')
            ->latest('id')
            ->take(8)
            ->get()
            ->map(fn (Transaksi $t) => [
                'id'        => $t->id,
                'kode'      => $t->kode ?: 'LD-' . str_pad((string) $t->id, 4, '0', STR_PAD_LEFT),
                'tgl'       => $t->created_at?->locale('id')->translatedFormat('d M Y') ?? '-',
                'pelanggan' => $t->pelanggan?->nama ?? 'Pelanggan',
                'layanan'   => $t->detail->pluck('layanan.nama')->filter()->unique()->implode(', ') ?: '-',
                'total'     => (int) $t->total,
                'status'    => Transaksi::STATUS[$t->status] ?? ucfirst($t->status),
                'lunas'     => $t->lunas(),
            ])
            ->all();

        $pendapatan7 = collect(range(6, 0))->map(function ($i) {
            $tgl = today()->subDays($i);

            return [
                'hari'  => $tgl->locale('id')->translatedFormat('D'),
                'nilai' => (int) Transaksi::whereDate('dibayar_pada', $tgl)->sum('total'),
            ];
        })->all();

        $daftarLayanan = Layanan::orderBy('nama')->get()
            ->map(fn (Layanan $l) => [
                'nama'   => $l->nama,
                'harga'  => (int) $l->tarif,
                'satuan' => $l->satuan,
                'aktif'  => (bool) $l->aktif,
            ])
            ->all();

        $jadwal = Transaksi::with('pelanggan')
            ->whereIn('status', ['diterima', 'dicuci', 'selesai'])
            ->where('metode', 'jemput')
            ->whereDate('jadwal_jemput', $hariIni)
            ->orderBy('jadwal_jemput')
            ->get()
            ->map(fn (Transaksi $t) => [
                'jam'    => $t->jadwal_jemput?->format('H.i') ?? '-',
                'tipe'   => 'Jemput',
                'nama'   => $t->pelanggan?->nama ?? 'Pelanggan',
                'alamat' => $t->alamat_jemput ?: '-',
            ])
            ->all();

        $stok = Schema::hasTable('stok_bahan')
            ? StokBahan::orderByRaw('CASE WHEN sisa < min THEN 0 ELSE 1 END')
                ->orderBy('nama')
                ->get()
                ->map(fn (StokBahan $s) => [
                    'nama'   => $s->nama,
                    'sisa'   => $s->sisa,
                    'min'    => $s->min,
                    'satuan' => $s->satuan,
                ])
                ->all()
            : [];

        $pelangganBaru = Pelanggan::with('user')
            ->latest('id')
            ->take(5)
            ->get()
            ->map(fn (Pelanggan $c) => [
                'nama'  => $c->nama,
                'email' => $c->user?->email ?? $c->telepon ?? '-',
                'tgl'   => $c->created_at?->locale('id')->translatedFormat('d M Y') ?? '-',
            ])
            ->all();

        return view('admin.dashboard', compact(
            'ringkasan',
            'antrean',
            'pesananTerbaru',
            'pendapatan7',
            'daftarLayanan',
            'jadwal',
            'stok',
            'pelangganBaru'
        ));
    }
}
