<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hewan extends Model
{
    protected $table = 'hewan';
    protected $primaryKey = 'id_hewan';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'nama',
        'id_pemilik',
        'jenis',
        'ras',
    ];

    public function getNamaLengkapAttribute(): string
    {
        return $this->nama . ' (' . ucfirst($this->jenis) . ' ' . ucfirst($this->ras) . ')';
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class, 'id_pemilik', 'id_pemilik');
    }

    public function kontrolUlangs(): HasMany
    {
        return $this->hasMany(KontrolUlang::class, 'hewan_id', 'id_hewan');
    }
}