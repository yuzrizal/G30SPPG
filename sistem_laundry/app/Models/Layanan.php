<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'nama',
        'slug',
        'satuan',
        'tarif',
        'durasi_jam',
        'aktif',
        'gambar',
        'deskripsi',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function detail(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}