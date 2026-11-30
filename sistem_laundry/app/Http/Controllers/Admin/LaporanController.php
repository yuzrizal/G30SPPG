<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Support\XlsxWriter;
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

    public function excel(Request $request)
    {
        $data = $this->siapkanData($request);
        $ringkas = $data['ringkas'];

        $rows = [
            [['v' => 'LAPORAN KEUANGAN LAUNDRY', 's' => 2]],
            [['v' => 'Periode: ' . $data['periodeLabel'], 's' => 0]],
            [['v' => 'Basis Tanggal: ' . ($data['basis'] === 'bayar' ? 'Tanggal Pembayaran' : 'Tanggal Order') . ' | Filter Pembayaran: ' . ucfirst($data['bayar']), 's' => 0]],
            [],
            [['v' => 'Total Pendapatan (Lunas)', 's' => 2], ['v' => $ringkas['pendapatan_lunas'], 's' => 4, 'n' => true]],
            [['v' => 'Tagihan Belum Dibayar', 's' => 2], ['v' => $ringkas['belum_bayar'], 's' => 4, 'n' => true]],
            [['v' => 'Total Nilai Transaksi', 's' => 2], ['v' => $ringkas['total_nilai'], 's' => 4, 'n' => true]],
            [['v' => 'Jumlah Transaksi', 's' => 2], ['v' => $ringkas['jumlah_transaksi'], 's' => 3, 'n' => true]],
            [],
            [
                ['v' => 'No', 's' => 1],
                ['v' => 'Kode', 's' => 1],
                ['v' => 'Tanggal Order', 's' => 1],
                ['v' => 'Pelanggan', 's' => 1],
                ['v' => 'Layanan', 's' => 1],
                ['v' => 'Metode', 's' => 1],
                ['v' => 'Status Pesanan', 's' => 1],
                ['v' => 'Status Bayar', 's' => 1],
                ['v' => 'Tanggal Bayar', 's' => 1],
                ['v' => 'Total (Rp)', 's' => 1],
            ],
        ];

        foreach ($data['transaksi'] as $idx => $t) {
            $kode = $t->kode ?: 'LD-' . str_pad((string) $t->id, 4, '0', STR_PAD_LEFT);
            $layanan = $t->detail->map(fn ($d) => ($d->layanan?->nama ?? '-') . ' (' . rtrim(rtrim(number_format((float) $d->jumlah, 2, ',', '.'), '0'), ',') . ' ' . ($d->layanan?->satuan ?? '') . ')')->implode(', ');
            $metode = ($t->metode ?? 'antar_sendiri') === 'jemput' ? 'Dijemput' : 'Antar sendiri';
            $status = Transaksi::STATUS[$t->status] ?? ucfirst($t->status);

            $rows[] = [
                ['v' => $idx + 1, 's' => 5, 'n' => true],
                ['v' => $kode, 's' => 5],
                ['v' => $t->created_at?->format('Y-m-d H:i') ?? '-', 's' => 5],
                ['v' => $t->pelanggan?->nama ?? 'Pelanggan', 's' => 5],
                ['v' => $layanan ?: '-', 's' => 5],
                ['v' => $metode, 's' => 5],
                ['v' => $status, 's' => 5],
                ['v' => $t->lunas() ? 'Lunas' : 'Belum lunas', 's' => 5],
                ['v' => $t->dibayar_pada?->format('Y-m-d H:i') ?? '-', 's' => 5],
                ['v' => (int) $t->total, 's' => 3, 'n' => true],
            ];
        }

        $rows[] = [
            ['v' => '', 's' => 2],
            ['v' => 'TOTAL', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => $ringkas['total_nilai'], 's' => 4, 'n' => true],
        ];

        $binary = XlsxWriter::build('Laporan Keuangan', $rows, [6, 14, 18, 22, 34, 15, 16, 15, 18, 16]);
        $filename = 'laporan-keuangan-' . $data['dari'] . '-sd-' . $data['sampai'] . '.xlsx';

        return response($binary, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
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
