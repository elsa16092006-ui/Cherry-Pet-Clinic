<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_tagihan' => ['required', 'integer', Rule::exists('tagihan', 'id_tagihan')],
            'id_staff' => ['nullable', 'integer', Rule::exists('staff', 'id_staff')],
            'no_transaksi' => ['required', 'string', 'max:30', Rule::unique('pembayaran', 'no_transaksi')],
            'metode' => ['required', 'string', 'max:30', Rule::in(['tunai', 'transfer', 'qris', 'debit', 'ewallet'])],
            'nominal' => ['required', 'numeric', 'min:0.01'],
            'waktu_bayar' => ['required', 'date'],
        ];
    }
}