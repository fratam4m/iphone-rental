<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Iphone;
use App\Models\Sales;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $iphones = Iphone::all();
        $sales = Sales::all();

        if (!$admin || $iphones->isEmpty() || $sales->isEmpty()) {
            return;
        }

        $transaksis = [];

        for ($i = 1; $i <= 10; $i++) {
            $iphone = $iphones->random();
            $sale = $sales->random();
            $tgl_pinjam = Carbon::now()->subDays(rand(1, 10));
            $lama_sewa = rand(1, 5);
            $tgl_kembali = clone $tgl_pinjam;
            $tgl_kembali->addDays($lama_sewa);
            
            $harga_per_hari = $iphone->harga_sewa_per_hari;
            $total = $harga_per_hari * $lama_sewa;
            $komisi_persen = $sale->komisi_persen;
            $komisi_rp = $total * ($komisi_persen / 100);

            $statuses = ['Sedang Sewa', 'Masa Berlaku Habis', 'Selesai', 'Dibatalkan'];
            $status = $statuses[array_rand($statuses)];

            $transaksis[] = [
                'no_transaksi' => 'TRX-' . Carbon::now()->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama_penyewa' => 'Penyewa Dummy ' . $i,
                'no_hp_penyewa' => '0812' . rand(1000000, 9999999),
                'iphone_id' => $iphone->id,
                'sales_id' => $sale->id,
                'harga_per_hari' => $harga_per_hari,
                'tanggal_pinjam' => $tgl_pinjam->format('Y-m-d'),
                'tanggal_kembali' => $tgl_kembali->format('Y-m-d'),
                'lama_sewa' => $lama_sewa,
                'total_harga' => $total,
                'komisi_persen' => $komisi_persen,
                'komisi_rp' => $komisi_rp,
                'status_transaksi' => $status,
                'catatan' => 'Dummy catatan ' . $i,
                'created_by' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Transaksi::insert($transaksis);
    }
}
