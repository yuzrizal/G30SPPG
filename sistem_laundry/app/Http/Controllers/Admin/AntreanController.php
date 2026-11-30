<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class AntreanController extends Controller
{
    private const STATUS_AKTIF = ['diterima', 'dicuci', 'selesai'];

    public function __invoke(Request $request)
    {
        $cari   = trim((string) $request->query('cari'));
        $status = (string) $request->query('status');
        $urutan = ['diterima' => 1, 'dicuci' => 2, 'selesai' => 3];

        $countsRaw = Transaksi::whereIn('status', self::STATUS_AKTIF)
            ->selectRaw('status, COUNT(*) as jml')
            ->groupBy('status')
            ->pluck('jml', 'status');

        $ringkas = [
            'semua'    => (int) $countsRaw->sum(),
            'diterima' => (int) ($countsRaw['diterima'] ?? 0),
            'dicuci'   => (int) ($countsRaw['dicuci'] ?? 0),
            'selesai'  => (int) ($countsRaw['selesai'] ?? 0),
        ];

        $antrean = Transaksi::with('pelanggan', 'detail.layanan')
            ->whereIn('status', self::STATUS_AKTIF)
            ->when(in_array($status, self::STATUS_AKTIF, true), fn ($q) => $q->where('status', $status))
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('kode', 'like', "%{$cari}%")
                ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$cari}%"))))
            ->latest('id')
            ->get()
            ->sortBy(fn ($t) => $urutan[$t->status] ?? 9)
            ->map(function (Transaksi $t) {
                $satuans = $t->detail->pluck('layanan.satuan')->filter()->unique();

                return [
                    'id'          => $t->id,
                    'kode'        => $t->kode ?: 'LD-' . str_pad((string) $t->id, 4, '0', STR_PAD_LEFT),
                    'pelanggan'   => $t->pelanggan?->nama ?? 'Pelanggan',
                    'telepon'     => $t->pelanggan?->telepon ?? '-',
                    'layanan'     => $t->detail->pluck('layanan.nama')->filter()->unique()->implode(', ') ?: '-',
                    'berat'       => (float) $t->detail->sum('jumlah'),
                    'satuan'      => $satuans->count() === 1 ? $satuans->first() : 'item',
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
                    'jadwal'      => $t->jadwal_jemput?->locale('id')->translatedFormat('d M, H.i'),
                ];
            })
            ->values();

        return view('admin.antrean.index', compact('antrean', 'ringkas', 'status', 'cari'));
    }
}
