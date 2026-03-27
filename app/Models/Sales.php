<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = [
        'nama_sales',
        'no_hp',
        'komisi_persen',
        'keterangan',
        'status_aktif',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
