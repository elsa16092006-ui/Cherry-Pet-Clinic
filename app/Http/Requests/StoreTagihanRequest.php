<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_pemeriksaan' => ['required', 'integer', Rule::exists('pemeriksaan', 'id_pemeriksaan')],
            'id_staff' => ['nullable', 'integer', Rule::exists('staff', 'id_staff')],
            'kode_pembayaran' => ['required', 'string', 'max:30', Rule::unique('tagihan', 'kode_pembayaran')],
            'total_tagihan' => ['required', 'numeric', 'min:0'],
            'status_tagihan' => ['required', 'string', 'max:30', Rule::in(['belum_lunas', 'sebagian', 'lunas', 'dibatalkan'])],
            'tgl_dibuat' => ['required', 'date'],
        ];
    }
}