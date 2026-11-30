<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.laporan.index', $this->siapkanData($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->siapkanData($request);
        $data['autoPrint'] = $request->boolean('print');

        return view('admin.laporan.pdf', $data);
    }

    private function siapkanData(Request $request): array
    {
        $dari = $this->parseDate($request->query('dari'), now()->startOfMonth()->toDateString());
        $sampai = $this->parseDate($request->query('sampai'), now()->toDateString());
        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $bayar = in_array($request->query('bayar'), ['semua', 'lunas', 'belum'], true)
            ? (string) $request->query('bayar')
            : 'semua';

        $basis = $request->query('basis') === 'bayar' ? 'bayar' : 'order';
        $kolomTgl = $basis === 'bayar' ? 'dibayar_pada' : 'created_at';

        $transaksi = Transaksi::with('pelanggan', 'detail.layanan')
            ->whereBetween($kolomTgl, [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->when($bayar === 'lunas', fn ($q) => $q->whereNotNull('dibayar_pada'))
            ->when($bayar === 'belum', fn ($q) => $q->whereNull('dibayar_pada'))
            ->orderByDesc($kolomTgl)
            ->orderByDesc('id')
            ->get();

        $lunas = $transaksi->filter(fn (Transaksi $t) => $t->lunas());
        $belum = $transaksi->reject(fn (Transaksi $t) => $t->lunas());

        $rekapLayanan = $transaksi->flatMap->detail
            ->groupBy(fn ($d) => $d->layanan?->nama ?? 'Lainnya')
            ->map(function ($items, $nama) {
                $satuan = $items->first()?->layanan?->satuan ?? 'item';

                return [
                    'nama'     => $nama,
                    'jumlah'   => (float) $items->sum('jumlah'),
                    'satuan'   => $satuan,
                    'subtotal' => (int) $items->sum('subtotal'),
                    'transaksi'=> $items->pluck('transaksi_id')->unique()->count(),
                ];
            })
            ->sortByDesc('subtotal')
            ->values();

        $ringkas = [
            'pendapatan_lunas' => (int) $lunas->sum('total'),
            'belum_bayar'      => (int) $belum->sum('total'),
            'total_nilai'      => (int) $transaksi->sum('total'),
            'jumlah_transaksi' => $transaksi->count(),
            'jumlah_lunas'     => $lunas->count(),
            'jumlah_belum'     => $belum->count(),
        ];

        $periodeLabel = Carbon::parse($dari)->locale('id')->translatedFormat('d M Y')
            . ' – '
            . Carbon::parse($sampai)->locale('id')->translatedFormat('d M Y');

        return compact('transaksi', 'rekapLayanan', 'ringkas', 'dari', 'sampai', 'bayar', 'basis', 'periodeLabel');
    }

    private function parseDate(?string $value, string $fallback): string
    {
        if (! $value || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $fallback;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value)->toDateString();
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
