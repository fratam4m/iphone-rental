<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransaksiUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_penyewa' => 'required|string|max:255',
            'no_hp_penyewa' => 'nullable|string|max:20',
            'alamat_penyewa' => 'required|string',
            'iphone_id' => 'required|exists:iphones,id',
            'sales_id' => 'nullable|exists:sales,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'catatan' => 'nullable|string',
        ];
    }
}
