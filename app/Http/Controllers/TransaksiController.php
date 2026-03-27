<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Iphone;
use App\Models\Sales;
use App\Http\Requests\TransaksiStoreRequest;
use App\Http\Requests\TransaksiUpdateRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['iphone', 'sales', 'user'])->latest();

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_pinjam', [$request->tanggal_mulai, $request->tanggal_akhir]);
        }
        if ($request->filled('search_nama')) {
            $query->where('nama_penyewa', 'like', '%' . $request->search_nama . '%');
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

        $transaksis = $query->paginate(10)->withQueryString();
        $iphones = Iphone::all();
        $sales = Sales::all();
        
        return view('transaksi.index', compact('transaksis', 'iphones', 'sales'));
    }

    public function create()
    {
        $iphones = Iphone::where('status_unit', 'Tersedia')->where('stok', '>', 0)->get();
        $sales = Sales::where('status_aktif', true)->get();
        return view('transaksi.create', compact('iphones', 'sales'));
    }

    public function store(TransaksiStoreRequest $request)
    {
        try {
            DB::beginTransaction();
            $data = $request->validated();
            
            $iphone = Iphone::findOrFail($data['iphone_id']);
            if ($iphone->stok <= 0 || $iphone->status_unit !== 'Tersedia') {
                return back()->with('error', 'iPhone tidak tersedia atau stok habis.')->withInput();
            }

            $tgl_pinjam = Carbon::parse($data['tanggal_pinjam']);
            $tgl_kembali = Carbon::parse($data['tanggal_kembali']);
            $lama_sewa = $tgl_pinjam->diffInDays($tgl_kembali) ?: 1;

            $harga_per_hari = $iphone->harga_sewa_per_hari;
            $total_harga = $harga_per_hari * $lama_sewa;

            $komisi_persen = 0;
            if (!empty($data['sales_id'])) {
                $sale = Sales::find($data['sales_id']);
                if ($sale) $komisi_persen = $sale->komisi_persen;
            }
            $komisi_rp = $total_harga * ($komisi_persen / 100);

            $data['no_transaksi'] = 'TRX-' . now()->format('Ymd') . '-' . rand(1000, 9999);
            $data['harga_per_hari'] = $harga_per_hari;
            $data['lama_sewa'] = $lama_sewa;
            $data['total_harga'] = $total_harga;
            $data['komisi_persen'] = $komisi_persen;
            $data['komisi_rp'] = $komisi_rp;
            $data['status_transaksi'] = 'Sedang Sewa';
            $data['created_by'] = auth()->id();

            Transaksi::create($data);
            $iphone->decrement('stok');

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Transaksi $transaksi)
    {
        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $iphones = Iphone::all();
        $sales = Sales::where('status_aktif', true)->get();
        return view('transaksi.edit', compact('transaksi', 'iphones', 'sales'));
    }

    public function update(TransaksiUpdateRequest $request, Transaksi $transaksi)
    {
        try {
            DB::beginTransaction();
            $data = $request->validated();
            
            $iphone = Iphone::findOrFail($data['iphone_id']);
            $tgl_pinjam = Carbon::parse($data['tanggal_pinjam']);
            $tgl_kembali = Carbon::parse($data['tanggal_kembali']);
            $lama_sewa = $tgl_pinjam->diffInDays($tgl_kembali) ?: 1;

            $harga_per_hari = $iphone->harga_sewa_per_hari;
            $total_harga = $harga_per_hari * $lama_sewa;

            $komisi_persen = 0;
            if (!empty($data['sales_id'])) {
                $sale = Sales::find($data['sales_id']);
                if ($sale) $komisi_persen = $sale->komisi_persen;
            }
            $komisi_rp = $total_harga * ($komisi_persen / 100);

            $data['harga_per_hari'] = $harga_per_hari;
            $data['lama_sewa'] = $lama_sewa;
            $data['total_harga'] = $total_harga;
            $data['komisi_persen'] = $komisi_persen;
            $data['komisi_rp'] = $komisi_rp;

            if ($transaksi->iphone_id != $iphone->id && in_array($transaksi->status_transaksi, ['Sedang Sewa', 'Masa Berlaku Habis'])) {
                Iphone::where('id', $transaksi->iphone_id)->increment('stok');
                $iphone->decrement('stok');
            }

            $transaksi->update($data);

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diubah.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Transaksi $transaksi)
    {
        if (in_array($transaksi->status_transaksi, ['Sedang Sewa', 'Masa Berlaku Habis'])) {
            $transaksi->iphone()->increment('stok');
        }
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate(['status_transaksi' => 'required|in:Sedang Sewa,Masa Berlaku Habis,Selesai,Dibatalkan']);
        $newStatus = $request->status_transaksi;
        $oldStatus = $transaksi->status_transaksi;

        if ($newStatus == $oldStatus) return back();

        try {
            DB::beginTransaction();

            if (in_array($newStatus, ['Selesai', 'Dibatalkan']) && in_array($oldStatus, ['Sedang Sewa', 'Masa Berlaku Habis'])) {
                $transaksi->iphone()->increment('stok');
            }
            
            if (in_array($oldStatus, ['Selesai', 'Dibatalkan']) && in_array($newStatus, ['Sedang Sewa', 'Masa Berlaku Habis'])) {
                if ($transaksi->iphone->stok <= 0) {
                    throw new \Exception('Stok iPhone tidak memadai untuk mengaktifkan kembali transaksi.');
                }
                $transaksi->iphone()->decrement('stok');
            }

            $transaksi->update(['status_transaksi' => $newStatus]);

            DB::commit();
            return back()->with('success', 'Status transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
