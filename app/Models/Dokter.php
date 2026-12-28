<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    protected $table = 'dokter';
    protected $primaryKey = 'id_dokter';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_dokter',
        'spesialisasi',
        'foto',
    ];

    public function getNamaAttribute()
    {
        return $this->attributes['nama_dokter'] ?? null;
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalPraktik::class, 'id_dokter', 'id_dokter');
    }

    public function kontrolUlangs(): HasMany
    {
        return $this->hasMany(KontrolUlang::class, 'id_dokter', 'id_dokter');
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'id_dokter', 'id_dokter');
    }
}