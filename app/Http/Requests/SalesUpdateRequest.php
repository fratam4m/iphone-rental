<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalesUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_sales' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'komisi_persen' => 'required|numeric|min:0|max:100',
            'keterangan' => 'nullable|string',
            'status_aktif' => 'required|boolean',
        ];
    }
}
