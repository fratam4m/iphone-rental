<?php

namespace App\Http\Controllers;

use App\Models\Iphone;
use App\Models\Sales;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalIphone = Iphone::count();
        $totalStok = Iphone::sum('stok');
        $totalDisewa = Transaksi::whereIn('status_transaksi', ['Sedang Sewa', 'Masa Berlaku Habis'])->count();
        
        $today = Carbon::today();
        $totalTransaksiHariIni = Transaksi::whereDate('tanggal_pinjam', $today)
            ->orWhereDate('created_at', $today)
            ->count();
            
        $thisMonth = Carbon::now()->month;
        $totalTransaksiBulanIni = Transaksi::whereMonth('created_at', $thisMonth)->count();
        
        $totalPendapatan = Transaksi::where('status_transaksi', 'Selesai')->sum('total_harga');
        $totalKomisi = Transaksi::where('status_transaksi', 'Selesai')->sum('komisi_rp');
        
        $totalPenyewaAktif = Transaksi::where('status_transaksi', 'Sedang Sewa')->distinct('nama_penyewa')->count('nama_penyewa');
        $totalMasaHabis = Transaksi::where('status_transaksi', 'Masa Berlaku Habis')->count();

        $latestTransactions = Transaksi::with(['iphone'])->orderBy('created_at', 'desc')->take(5)->get();
        $masaHabisTransactions = Transaksi::with(['iphone', 'user'])
            ->whereIn('status_transaksi', ['Sedang Sewa', 'Masa Berlaku Habis'])
            ->whereDate('tanggal_kembali', '<=', Carbon::today())
            ->orderBy('tanggal_kembali', 'asc')
            ->get();

        return view('dashboard.index', compact(
            'totalIphone',
            'totalStok',
            'totalDisewa',
            'totalTransaksiHariIni',
            'totalTransaksiBulanIni',
            'totalPendapatan',
            'totalKomisi',
            'totalPenyewaAktif',
            'totalMasaHabis',
            'latestTransactions',
            'masaHabisTransactions'
        ));
    }
}
