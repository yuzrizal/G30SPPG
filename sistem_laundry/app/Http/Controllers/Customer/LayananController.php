<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    public function __invoke()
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

        $layanan = Layanan::where('aktif', true)->orderBy('nama')->get()
            ->map(function (Layanan $l) use ($gambarDefault, $deskripsiDefault, $fallbackImg) {
                $slug = $l->slug ?: Str::slug($l->nama);

                return [
                    'id'        => $l->id,
                    'slug'      => $slug,
                    'nama'      => $l->nama,
                    'tarif'     => (int) $l->tarif,
                    'satuan'    => $l->satuan,
                    'durasi'    => $l->durasi_jam < 24 ? $l->durasi_jam . ' jam' : round($l->durasi_jam / 24) . ' hari',
                    'gambar'    => $l->gambar ?: ($gambarDefault[$slug] ?? $fallbackImg),
                    'deskripsi' => $l->deskripsi ?: ($deskripsiDefault[$slug] ?? 'Layanan laundry profesional dengan penanganan sesuai jenis bahan.'),
                    'url'       => route('customer.orders.create', ['layanan' => $slug]),
                ];
            });

        return view('customer.layanan.index', compact('layanan'));
    }
}
