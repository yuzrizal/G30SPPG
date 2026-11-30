<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function transaksi(Request $request)
    {
        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $query = DB::table('transaksi')->orderBy('created_at', 'desc');

        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereBetween('created_at', [
                $tanggalAwal . ' 00:00:00',
                $tanggalAkhir . ' 23:59:59'
            ]);
        }

        $transaksi = $query->get();

        // Menyesuaikan otomatis jika kolom total bernama total_harga, total_bayar, atau total
        $totalPendapatan = $transaksi->sum(function ($item) {
            return $item->total_harga ?? $item->total_bayar ?? $item->total ?? 0;
        });

        return view('laporan.transaksi', compact(
            'transaksi',
            'totalPendapatan',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }
}