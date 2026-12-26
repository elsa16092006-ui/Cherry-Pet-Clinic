<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Hewan extends Model
{
    protected $table = 'hewan';
    protected $primaryKey = 'id_hewan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_pemilik',
        'no_rekam_medis',
        'nama_hewan',
        'jenis',
        'ras',
        'jenis_kelamin',
        'tgl_lahir',
    ];

    // Isi nomor rekam medis otomatis kalau tidak diberikan
    protected static function booted(): void
    {
        static::creating(function (Hewan $hewan) {
            $hewan->no_rekam_medis ??= 'RM-' . strtoupper(Str::random(6));
        });
    }

    public function getNamaAttribute(): string
    {
        return $this->nama_hewan;
    }

    public function getNamaLengkapAttribute(): string
    {
        return $this->nama_hewan . ' (' . ucfirst($this->jenis) . ' ' . ucfirst($this->ras ?? '') . ')';
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class, 'id_pemilik', 'id_pemilik');
    }

    public function kontrolUlang(): HasMany
    {
        return $this->hasMany(KontrolUlang::class, 'hewan_id', 'id_hewan');
    }
}