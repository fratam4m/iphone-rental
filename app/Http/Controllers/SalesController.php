<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use App\Http\Requests\SalesStoreRequest;
use App\Http\Requests\SalesUpdateRequest;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $query = Sales::query();
        if ($request->filled('search')) {
            $query->where('nama_sales', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status_aktif', $request->status);
        }
        $salesList = $query->paginate(10)->withQueryString();
        return view('sales.index', compact('salesList'));
    }

    public function create()
    {
        return view('sales.create');
    }

    public function store(SalesStoreRequest $request)
    {
        Sales::create($request->validated());
        return redirect()->route('sales.index')->with('success', 'Data Sales berhasil ditambahkan.');
    }

    public function show(Sales $sale)
    {
        return view('sales.show', compact('sale'));
    }

    public function edit(Sales $sale)
    {
        return view('sales.edit', compact('sale'));
    }

    public function update(SalesUpdateRequest $request, Sales $sale)
    {
        $sale->update($request->validated());
        return redirect()->route('sales.index')->with('success', 'Data Sales berhasil diubah.');
    }

    public function destroy(Sales $sale)
    {
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Data Sales berhasil dihapus.');
    }
}
