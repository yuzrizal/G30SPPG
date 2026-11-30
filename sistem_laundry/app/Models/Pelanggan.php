<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
<<<<<<< HEAD
    protected $table = 'pelanggan';
    protected $fillable = ['nama', 'telepon', 'alamat'];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
=======
    //
}
>>>>>>> f5b24b2927d02c83b1aee80615da01ec9d542f92
