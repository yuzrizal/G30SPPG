<?php

namespace Database\Seeders;

use App\Models\StokBahan;
use Illuminate\Database\Seeder;

class StokBahanSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Deterjen cair', 12, 10, 'liter', 'Untuk mesin cuci utama'],
            ['Pelembut', 5, 8, 'liter', 'Pewangi dan pelembut pakaian'],
            ['Pewangi', 3, 5, 'liter', 'Finishing sebelum packing'],
            ['Plastik kemasan', 140, 100, 'pcs', 'Kemasan lipat & gantung'],
            ['Pemutih pakaian', 8, 5, 'liter', 'Khusus pakaian putih'],
        ] as [$nama, $sisa, $min, $satuan, $ket]) {
            StokBahan::updateOrCreate(
                ['nama' => $nama],
                [
                    'sisa'       => $sisa,
                    'min'        => $min,
                    'satuan'     => $satuan,
                    'keterangan' => $ket,
                ]
            );
        }
    }
}
