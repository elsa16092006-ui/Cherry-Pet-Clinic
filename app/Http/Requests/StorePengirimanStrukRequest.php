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
            'id_pembayaran' => ['nullable', 'integer', Rule::exists('pembayaran', 'id_pembayaran')],
            'kanal' => ['required', 'string', 'max:20', Rule::in(['whatsapp', 'email', 'cetak'])],
            'tujuan' => ['required', 'string', 'max:255'],
            'status_kirim' => ['nullable', 'string', 'max:30', Rule::in(['menunggu', 'terkirim', 'gagal'])],
            'waktu_kirim' => ['nullable', 'date'],
        ];
    }
}