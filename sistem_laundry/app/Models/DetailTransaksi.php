<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';
    protected $fillable = ['layanan_id', 'jumlah', 'tarif', 'subtotal'];
    protected $casts = ['jumlah' => 'float', 'tarif' => 'integer', 'subtotal' => 'integer'];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}