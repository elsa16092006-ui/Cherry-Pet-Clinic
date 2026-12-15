<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiStok extends Model
{
    use HasFactory;

    protected $table = 'mutasi_stok';
    protected $primaryKey = 'id_mutasi';

    protected $fillable = [
        'id_barang',
        'tipe',
        'jumlah',
        'saldo_akhir',
        'ref_tipe',
        'ref_id',
        'waktu',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'saldo_akhir' => 'integer',
            'waktu' => 'datetime',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}