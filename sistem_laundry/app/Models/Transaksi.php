<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    public const STATUS = [
        'diterima' => 'Diterima',
        'dicuci'   => 'Dicuci',
        'selesai'  => 'Siap diambil',
        'diambil'  => 'Selesai',
    ];

    protected $fillable = [
        'kode',
        'pelanggan_id',
        'status',
        'metode',
        'alamat_jemput',
        'jadwal_jemput',
        'total',
        'estimasi_selesai',
        'dibayar_pada',
        'diambil_pada',
        'catatan',
    ];

    protected $casts = [
        'jadwal_jemput'    => 'datetime',
        'estimasi_selesai' => 'datetime',
        'dibayar_pada'     => 'datetime',
        'diambil_pada'     => 'datetime',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function lunas(): bool
    {
        return ! is_null($this->dibayar_pada);
    }

    public function bisaDiubah(): bool
    {
        return $this->status === 'diterima' && ! $this->lunas();
    }

    public function statusBerikutnya(): ?string
    {
        return match ($this->status) {
            'diterima' => 'dicuci',
            'dicuci'   => 'selesai',
            'selesai'  => 'diambil',
            default    => null,
        };
    }
}
