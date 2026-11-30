<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Pelanggan;

class DashboardController extends Controller
{
    public function index()
    {
        $sekarang = now();
        $awalBulanIni = $sekarang->copy()->startOfMonth();
        $awalBulanLalu = $awalBulanIni->copy()->subMonth();

        // Kartu statistik
        $total = Pelanggan::count();
        $hariIni = Pelanggan::whereDate('created_at', $sekarang->toDateString())->count();
        $mingguIni = Pelanggan::where('created_at', '>=', $sekarang->copy()->startOfWeek())->count();
        $bulanIni = Pelanggan::where('created_at', '>=', $awalBulanIni)->count();
        $bulanLalu = Pelanggan::where('created_at', '>=', $awalBulanLalu)
            ->where('created_at', '<', $awalBulanIni)
            ->count();

        // null jika bulan lalu kosong (tidak bisa dibagi nol)
        $pertumbuhan = $bulanLalu > 0
            ? round((($bulanIni - $bulanLalu) / $bulanLalu) * 100, 1)
            : null;

        // Grafik 12 bulan terakhir
        $grafikLabel = [];
        $grafikBaru = [];
        $grafikTotal = [];

        $mulai = $awalBulanIni->copy()->subMonths(11);

        // Pelanggan yang sudah ada sebelum rentang grafik
        $kumulatif = Pelanggan::where('created_at', '<', $mulai)->count();

        for ($i = 0; $i < 12; $i++) {
            $awal = $mulai->copy()->addMonths($i);
            $akhir = $awal->copy()->addMonth();

            $jumlah = Pelanggan::where('created_at', '>=', $awal)
                ->where('created_at', '<', $akhir)
                ->count();

            $kumulatif += $jumlah;

            $grafikLabel[] = $awal->copy()->locale('id')->translatedFormat('M Y');
            $grafikBaru[] = $jumlah;
            $grafikTotal[] = $kumulatif;
        }

        // Tabel dan aktivitas
        $pelangganTerbaru = Pelanggan::latest()->take(10)->get();

        return view('dashboard', compact(
            'total',
            'hariIni',
            'mingguIni',
            'bulanIni',
            'bulanLalu',
            'pertumbuhan',
            'grafikLabel',
            'grafikBaru',
            'grafikTotal',
            'pelangganTerbaru'
        ));
    }
=======
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
>>>>>>> f5b24b2927d02c83b1aee80615da01ec9d542f92
}
