<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'no_transaksi',
        'nama_penyewa',
        'no_hp_penyewa',
        'alamat_penyewa',
        'iphone_id',
        'sales_id',
        'harga_per_hari',
        'tanggal_pinjam',
        'tanggal_kembali',
        'lama_sewa',
        'total_harga',
        'komisi_persen',
        'komisi_rp',
        'status_transaksi',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function iphone()
    {
        return $this->belongsTo(Iphone::class);
    }

    public function sales()
    {
        return $this->belongsTo(Sales::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga_per_hari, 0, ',', '.');
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function getFormattedKomisiAttribute()
    {
        return 'Rp ' . number_format($this->komisi_rp, 0, ',', '.');
    }

    public function getNamaHariIndonesiaAttribute()
    {
        if (!$this->tanggal_pinjam) return '-';
        $hari_map = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        return $hari_map[$this->tanggal_pinjam->format('l')] ?? '-';
    }

    public function getStatusBadgeClassAttribute()
    {
        switch ($this->status_transaksi) {
            case 'Selesai':
                return 'bg-emerald-100 text-emerald-800';
            case 'Masa Berlaku Habis':
                return 'bg-red-100 text-red-800';
            case 'Dibatalkan':
                return 'bg-gray-100 text-gray-800';
            case 'Sedang Sewa':
            default:
                return 'bg-amber-100 text-amber-800';
        }
    }
}
