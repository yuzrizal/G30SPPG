<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
<<<<<<< HEAD
    /** Urutan status. Status hanya boleh maju satu langkah. */
    public const STATUS = [
        'diterima' => 'Diterima',
        'dicuci'   => 'Dicuci',
        'selesai'  => 'Selesai',
        'diambil'  => 'Diambil',
    ];

    protected $table = 'transaksi';
    protected $fillable = ['pelanggan_id', 'catatan'];
    protected $casts = [
        'total' => 'integer',
        'estimasi_selesai' => 'datetime',
        'dibayar_pada' => 'datetime',
        'diambil_pada' => 'datetime',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function statusBerikutnya(): ?string
    {
        $urutan = array_keys(self::STATUS);

        return $urutan[array_search($this->status, $urutan, true) + 1] ?? null;
    }

    public function lunas(): bool
    {
        return $this->dibayar_pada !== null;
    }

    /** Hanya transaksi yang belum diproses dan belum dibayar yang boleh diubah/dihapus. */
    public function bisaDiubah(): bool
    {
        return $this->status === 'diterima' && ! $this->lunas();
    }

    public function terlambat(): bool
    {
        return in_array($this->status, ['diterima', 'dicuci'], true)
            && $this->estimasi_selesai?->isPast() === true;
    }
}
=======
    //
}
>>>>>>> f5b24b2927d02c83b1aee80615da01ec9d542f92
