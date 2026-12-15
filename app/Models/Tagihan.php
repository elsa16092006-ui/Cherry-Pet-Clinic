<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';

    protected $fillable = [
        'id_pemeriksaan',
        'id_staff',
        'kode_pembayaran',
        'total_tagihan',
        'status_tagihan',
        'tgl_dibuat',
    ];

    protected function casts(): array
    {
        return [
            'total_tagihan' => 'decimal:2',
            'tgl_dibuat' => 'date',
        ];
    }

    public function detailTindakan(): HasMany
    {
        return $this->hasMany(DetailTindakan::class, 'id_tagihan', 'id_tagihan');
    }

    public function detailObat(): HasMany
    {
        return $this->hasMany(DetailObat::class, 'id_tagihan', 'id_tagihan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_tagihan', 'id_tagihan');
    }

    public function pengirimanStruk(): HasManyThrough
    {
        return $this->hasManyThrough(
            PengirimanStruk::class,
            Pembayaran::class,
            'id_tagihan',
            'id_pembayaran',
            'id_tagihan',
            'id_pembayaran'
        );
    }

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'id_staff', 'id_staff');
    }
}