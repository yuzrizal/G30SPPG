<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Cuci + Setrika', 'kg', 9000, 48],
            ['Cuci Kering', 'kg', 6000, 48],
            ['Express 6 Jam', 'kg', 15000, 6],
            ['Selimut & Bedcover', 'pcs', 45000, 72],
            ['Sepatu', 'pcs', 30000, 72],
        ] as [$nama, $satuan, $tarif, $jam]) {
            Layanan::updateOrCreate(
                ['nama' => $nama],
                [
                    'slug'       => Str::slug($nama),
                    'satuan'     => $satuan,
                    'tarif'      => $tarif,
                    'durasi_jam' => $jam,
                    'aktif'      => true,
                ]
            );
        }
    }
}