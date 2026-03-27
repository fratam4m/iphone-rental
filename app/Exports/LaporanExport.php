<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Transaksi::with(['iphone', 'sales', 'user'])->latest();

        if (!empty($this->filters['tanggal_mulai']) && !empty($this->filters['tanggal_akhir'])) {
            $query->whereBetween('tanggal_pinjam', [$this->filters['tanggal_mulai'], $this->filters['tanggal_akhir']]);
        }
        if (!empty($this->filters['iphone_id'])) {
            $query->where('iphone_id', $this->filters['iphone_id']);
        }
        if (!empty($this->filters['sales_id'])) {
            $query->where('sales_id', $this->filters['sales_id']);
        }
        if (!empty($this->filters['status_transaksi'])) {
            $query->where('status_transaksi', $this->filters['status_transaksi']);
        }
        if (!empty($this->filters['nama_penyewa'])) {
            $query->where('nama_penyewa', 'like', '%' . $this->filters['nama_penyewa'] . '%');
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No Transaksi',
            'Nama Penyewa',
            'No HP',
            'Jenis iPhone',
            'Sales',
            'Harga Per Hari',
            'Lama Sewa',
            'Total Harga',
            'Komisi Persen',
            'Komisi Rp',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Hari',
            'Status',
            'Dibuat Oleh',
        ];
    }

    public function map($transaksi): array
    {
        return [
            $transaksi->no_transaksi,
            $transaksi->nama_penyewa,
            $transaksi->no_hp_penyewa,
            $transaksi->iphone->nama_iphone ?? '-',
            $transaksi->sales->nama_sales ?? '-',
            $transaksi->harga_per_hari,
            $transaksi->lama_sewa,
            $transaksi->total_harga,
            $transaksi->komisi_persen,
            $transaksi->komisi_rp,
            $transaksi->tanggal_pinjam->format('Y-m-d'),
            $transaksi->tanggal_kembali->format('Y-m-d'),
            $transaksi->nama_hari_indonesia,
            $transaksi->status_transaksi,
            $transaksi->user->name ?? '-',
        ];
    }
}
