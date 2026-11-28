<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $fillable = ['nama', 'satuan', 'tarif', 'durasi_jam', 'aktif'];
    protected $casts = ['aktif' => 'boolean', 'tarif' => 'integer', 'durasi_jam' => 'integer'];

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}