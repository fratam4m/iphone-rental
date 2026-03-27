<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sales;

class SalesSeeder extends Seeder
{
    public function run(): void
    {
        $sales = [
            ['nama_sales' => 'Adi Sales', 'no_hp' => '08122334455', 'komisi_persen' => 10.00, 'keterangan' => 'Sales Utama'],
            ['nama_sales' => 'Tono Affiliate', 'no_hp' => '08199887766', 'komisi_persen' => 15.00, 'keterangan' => 'Affiliate Luar'],
            ['nama_sales' => 'Banu Marketing', 'no_hp' => '08111223344', 'komisi_persen' => 12.00, 'keterangan' => 'Marketing Online'],
        ];

        foreach ($sales as $sale) {
            Sales::create($sale);
        }
    }
}
