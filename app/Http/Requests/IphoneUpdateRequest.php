<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IphoneUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_iphone' => 'required|string|max:255',
            'merek' => 'required|string|max:255',
            'warna' => 'nullable|string|max:255',
            'kapasitas' => 'nullable|string|max:255',
            'harga_sewa_per_hari' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|max:2048',
            'status_unit' => 'required|in:Tersedia,Disewa,Maintenance',
            'deskripsi' => 'nullable|string',
        ];
    }
}
