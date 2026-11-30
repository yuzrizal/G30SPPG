<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokBahan extends Model
{
    protected $table = 'stok_bahan';

    protected $fillable = [
        'nama',
        'sisa',
        'min',
        'satuan',
        'keterangan',
    ];

    protected $casts = [
        'sisa' => 'float',
        'min'  => 'float',
    ];

    public function menipis(): bool
    {
        return $this->sisa < $this->min;
    }
}
