<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Iphone extends Model
{
    protected $fillable = [
        'nama_iphone',
        'merek',
        'warna',
        'kapasitas',
        'harga_sewa_per_hari',
        'stok',
        'foto',
        'status_unit',
        'deskripsi',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
