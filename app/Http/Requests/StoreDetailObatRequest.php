<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDetailObatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_tagihan' => ['required', 'integer', Rule::exists('tagihan', 'id_tagihan')],
            'id_barang' => ['required', 'integer', Rule::exists('barang', 'id_barang')],
            'jumlah' => ['required', 'integer', 'min:1'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
        ];
    }
}