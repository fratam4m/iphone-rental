<?php

namespace App\Http\Controllers;

use App\Models\Iphone;
use App\Http\Requests\IphoneStoreRequest;
use App\Http\Requests\IphoneUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IphoneController extends Controller
{
    public function index(Request $request)
    {
        $query = Iphone::query();
        if ($request->filled('search')) {
            $query->where('nama_iphone', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status_unit', $request->status);
        }
        $iphones = $query->paginate(10)->withQueryString();
        return view('iphones.index', compact('iphones'));
    }

    public function create()
    {
        return view('iphones.create');
    }

    public function store(IphoneStoreRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('iphones', 'public');
        }
        Iphone::create($data);
        return redirect()->route('iphones.index')->with('success', 'Data iPhone berhasil ditambahkan.');
    }

    public function show(Iphone $iphone)
    {
        return view('iphones.show', compact('iphone'));
    }

    public function edit(Iphone $iphone)
    {
        return view('iphones.edit', compact('iphone'));
    }

    public function update(IphoneUpdateRequest $request, Iphone $iphone)
    {
        $data = $request->validated();
        if ($request->hasFile('foto')) {
            if ($iphone->foto) {
                Storage::disk('public')->delete($iphone->foto);
            }
            $data['foto'] = $request->file('foto')->store('iphones', 'public');
        }
        $iphone->update($data);
        return redirect()->route('iphones.index')->with('success', 'Data iPhone berhasil diubah.');
    }

    public function destroy(Iphone $iphone)
    {
        if ($iphone->foto) {
            Storage::disk('public')->delete($iphone->foto);
        }
        $iphone->delete();
        return redirect()->route('iphones.index')->with('success', 'Data iPhone berhasil dihapus.');
    }
}
