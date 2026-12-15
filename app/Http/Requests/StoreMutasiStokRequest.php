<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMutasiStokRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_barang' => ['required', 'integer', Rule::exists('barang', 'id_barang')],
            'tipe' => ['required', 'string', 'max:20', Rule::in(['masuk', 'keluar', 'penyesuaian'])],
            'jumlah' => ['required', 'integer', 'min:1'],
            'ref_tipe' => ['nullable', 'string', 'max:30'],
            'ref_id' => ['nullable', 'string', 'max:30'],
            'waktu' => ['nullable', 'date'],
        ];
    }
}