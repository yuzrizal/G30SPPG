<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke()
    {
        // Pastikan semua tabel sudah ada sebelum menjalankan query.
        $belumAda = collect(['pelanggan', 'layanan', 'transaksi', 'detail_transaksi'])
            ->reject(fn ($tabel) => Schema::hasTable($tabel));

        if ($belumAda->isNotEmpty()) {
            return response(
                'Tabel belum ada: ' . $belumAda->implode(', ') . '. Cek dengan: php artisan migrate:status',
                503
            )->header('Content-Type', 'text/plain');
        }

        $hariIni = today();
        $kemarin = today()->subDay();

        // Jumlah transaksi per status (kolom transaksi.status).
        $jumlah = [];

        foreach (['diterima', 'dicuci', 'selesai'] as $status) {
            $jumlah[$status] = Transaksi::query()->where('status', $status)->count();
        }

        // Pendapatan dihitung dari tanggal pembayaran.
        $pendapatan = fn ($tgl) => (int) Transaksi::whereDate('dibayar_pada', $tgl)->sum('total');

        $kpi = [
            'pesanan_hari_ini' => Transaksi::whereDate('created_at', $hariIni)->count(),
            'pesanan_kemarin' => Transaksi::whereDate('created_at', $kemarin)->count(),
            'pendapatan_hari_ini' => $pendapatan($hariIni),
            'pendapatan_kemarin' => $pendapatan($kemarin),
            'diproses' => (int) ($jumlah['diterima'] ?? 0) + (int) ($jumlah['dicuci'] ?? 0),
            'siap_diambil' => (int) ($jumlah['selesai'] ?? 0),
        ];

        $pendapatanMingguan = collect(range(6, 0))->map(function ($i) use ($pendapatan) {
            $tgl = today()->subDays($i);

            return ['hari' => $tgl->locale('id')->translatedFormat('D'), 'nilai' => $pendapatan($tgl)];
        })->all();

        $tahap = [
            'Diterima' => (int) ($jumlah['diterima'] ?? 0),
            'Dicuci' => (int) ($jumlah['dicuci'] ?? 0),
            'Selesai' => (int) ($jumlah['selesai'] ?? 0),
        ];

        $pesananTerbaru = Transaksi::with('pelanggan', 'detail.layanan')->latest('id')->take(6)->get();

        $layananPopuler = DetailTransaksi::query()
            ->join('layanan', 'layanan.id', '=', 'detail_transaksi.layanan_id')
            ->where('detail_transaksi.created_at', '>=', now()->startOfMonth())
            ->selectRaw('layanan.nama as nama, count(*) as jumlah')
            ->groupBy('layanan.id', 'layanan.nama')
            ->orderByDesc('jumlah')->take(5)->get();

        $pelangganBaru = Pelanggan::latest('id')->take(5)->get();

        $peringatan = [];
        $terlambat = Transaksi::whereIn('status', ['diterima', 'dicuci'])->where('estimasi_selesai', '<', now())->count();
        if ($terlambat) {
            $peringatan[] = ['jenis' => 'late', 'teks' => "$terlambat pesanan melewati estimasi selesai"];
        }
        $belumBayar = Transaksi::where('status', 'selesai')->whereNull('dibayar_pada')->count();
        if ($belumBayar) {
            $peringatan[] = ['jenis' => 'pay', 'teks' => "$belumBayar pesanan siap diambil belum dibayar"];
        }

        return view('admin.dashboard', compact(
            'kpi', 'pendapatanMingguan', 'tahap', 'pesananTerbaru', 'layananPopuler', 'pelangganBaru', 'peringatan'
        ));
    }
}