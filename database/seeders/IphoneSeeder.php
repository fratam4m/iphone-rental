<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Iphone;

class IphoneSeeder extends Seeder
{
    public function run(): void
    {
        $iphones = [
            ['nama_iphone' => 'iPhone 11', 'merek' => 'Apple', 'warna' => 'Black', 'kapasitas' => '128GB', 'harga_sewa_per_hari' => 150000, 'stok' => 5],
            ['nama_iphone' => 'iPhone 12 Pro', 'merek' => 'Apple', 'warna' => 'Pacific Blue', 'kapasitas' => '256GB', 'harga_sewa_per_hari' => 250000, 'stok' => 4],
            ['nama_iphone' => 'iPhone 13 Pro Max', 'merek' => 'Apple', 'warna' => 'Sierra Blue', 'kapasitas' => '256GB', 'harga_sewa_per_hari' => 350000, 'stok' => 3],
            ['nama_iphone' => 'iPhone 14', 'merek' => 'Apple', 'warna' => 'Midnight', 'kapasitas' => '128GB', 'harga_sewa_per_hari' => 300000, 'stok' => 5],
            ['nama_iphone' => 'iPhone 15 Pro', 'merek' => 'Apple', 'warna' => 'Natural Titanium', 'kapasitas' => '256GB', 'harga_sewa_per_hari' => 500000, 'stok' => 2],
        ];

        foreach ($iphones as $iphone) {
            Iphone::create($iphone);
        }
    }
}
