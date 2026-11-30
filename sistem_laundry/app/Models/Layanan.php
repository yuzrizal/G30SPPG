<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
<<<<<<< HEAD
    protected $table = 'layanan';
    protected $fillable = ['nama', 'satuan', 'tarif', 'durasi_jam', 'aktif'];
    protected $casts = ['aktif' => 'boolean', 'tarif' => 'integer', 'durasi_jam' => 'integer'];

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}
=======
    //
}
>>>>>>> f5b24b2927d02c83b1aee80615da01ec9d542f92
