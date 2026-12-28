<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'nama_barang',
        'kategori',
        'satuan',
        'stok_saat_ini',
        'stok_minimum',
        'harga_jual',
    ];

    protected function casts(): array
    {
        return [
            'stok_saat_ini' => 'integer',
            'stok_minimum' => 'integer',
            'harga_jual' => 'decimal:2',
        ];
    }

    public function mutasiStok(): HasMany
    {
        return $this->hasMany(MutasiStok::class, 'id_barang', 'id_barang');
    }

    public function detailObat(): HasMany
    {
        return $this->hasMany(DetailObat::class, 'id_barang', 'id_barang');
    }
}