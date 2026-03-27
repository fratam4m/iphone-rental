<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Iphone;
use App\Models\Sales;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['iphone', 'sales', 'user'])->latest();

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_pinjam', [$request->tanggal_mulai, $request->tanggal_akhir]);
        }
        if ($request->filled('iphone_id')) {
            $query->where('iphone_id', $request->iphone_id);
        }
        if ($request->filled('sales_id')) {
            $query->where('sales_id', $request->sales_id);
        }
        if ($request->filled('status_transaksi')) {
            $query->where('status_transaksi', $request->status_transaksi);
        }
        if ($request->filled('nama_penyewa')) {
            $query->where('nama_penyewa', 'like', '%' . $request->nama_penyewa . '%');
        }

        $transaksis = $query->get();

        $totalTransaksi = $transaksis->count();
        $totalPendapatan = $transaksis->where('status_transaksi', 'Selesai')->sum('total_harga');
        $totalKomisi = $transaksis->where('status_transaksi', 'Selesai')->sum('komisi_rp');
        $totalPenyewaAktif = $transaksis->where('status_transaksi', 'Sedang Sewa')->unique('nama_penyewa')->count();
        $totalSelesai = $transaksis->where('status_transaksi', 'Selesai')->count();
        $totalMasaHabis = $transaksis->where('status_transaksi', 'Masa Berlaku Habis')->count();

        $iphones = Iphone::all();
        $sales = Sales::all();

        return view('laporan.index', compact(
            'transaksis', 'iphones', 'sales',
            'totalTransaksi', 'totalPendapatan', 'totalKomisi',
            'totalPenyewaAktif', 'totalSelesai', 'totalMasaHabis'
        ));
    }

    public function export(Request $request)
    {
        $filename = 'laporan-penyewaan-iphone-' . date('Y-m-d') . '.xlsx';
        return Excel::download(new LaporanExport($request->all()), $filename);
    }

    public function penyewaHarian(Request $request)
    {
        $query = Transaksi::with(['iphone'])->orderBy('tanggal_pinjam', 'asc');

        // New periode-based date filtering
        $start = null;
        $end = null;
        $periode = $request->periode ?? 'harian';

        if ($periode === 'minggu' && $request->filled('bulan_minggu')) {
            $monthCarbon = Carbon::createFromFormat('Y-m', $request->bulan_minggu)->startOfMonth();
            $weekKe = $request->minggu_ke;
            if ($weekKe && $weekKe >= 1 && $weekKe <= 4) {
                $weekStart = $monthCarbon->copy()->addDays(($weekKe - 1) * 7);
                $weekEnd = $weekStart->copy()->addDays(6);
                $start = $weekStart;
                $end = $weekEnd->lt($monthCarbon->copy()->endOfMonth()) ? $weekEnd : $monthCarbon->copy()->endOfMonth();
            } else {
                $start = $monthCarbon;
                $end = $monthCarbon->copy()->endOfMonth();
            }
        } elseif ($periode === 'bulan' && $request->filled('bulan')) {
            $start = Carbon::createFromFormat('Y-m', $request->bulan)->startOfMonth();
            $end = $start->copy()->endOfMonth();
        } elseif ($periode === 'tahun' && $request->filled('tahun')) {
            $start = Carbon::createFromFormat('Y', $request->tahun)->startOfYear();
            $end = $start->copy()->endOfYear();
        } elseif ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            // Fallback to manual harian range
            $start = $request->tanggal_mulai;
            $end = $request->tanggal_akhir;
        }

        if ($start && $end) {
            $query->whereBetween('tanggal_pinjam', [$start, $end]);
        }

        if ($request->filled('iphone_id')) {
            $query->where('iphone_id', $request->iphone_id);
        }
        if ($request->filled('status_transaksi')) {
            $query->where('status_transaksi', $request->status_transaksi);
        }

        $transaksis = $query->get();

        // Default grouping by day (keep simple for all, since week filter is now range-based)
        $grouped = $transaksis->groupBy(function($item) {
            return $item->nama_hari_indonesia;
        });
        $daysOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $sortedGroup = [];
        foreach ($daysOrder as $day) {
            if ($grouped->has($day)) {
                $sortedGroup[$day] = $grouped[$day];
            }
        }

        $iphones = Iphone::all();

        return view('laporan.penyewa_harian', [
            'groupedTransaksis' => $sortedGroup,
            'iphones' => $iphones,
            'periode' => $periode
        ]);
    }
}
