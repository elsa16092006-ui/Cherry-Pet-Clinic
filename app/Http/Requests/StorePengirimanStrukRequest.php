<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengirimanStrukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_pembayaran' => ['required', 'integer', Rule::exists('pembayaran', 'id_pembayaran')],
            'saluran' => ['required', 'string', 'max:20', Rule::in(['whatsapp', 'email', 'cetak'])],
            'status_kirim' => ['required', 'string', 'max:30', Rule::in(['menunggu', 'terkirim', 'gagal'])],
            'waktu_kirim' => ['required', 'date'],
        ];
    }
}