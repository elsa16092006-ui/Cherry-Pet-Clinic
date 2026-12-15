<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDetailTindakanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_tagihan' => ['required', 'integer', Rule::exists('tagihan', 'id_tagihan')],
            'id_layanan' => ['required', 'integer', Rule::exists('layanan', 'id_layanan')],
            'jumlah' => ['required', 'integer', 'min:1'],
            'harga' => ['required', 'numeric', 'min:0'],
        ];
    }
}