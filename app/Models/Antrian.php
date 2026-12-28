<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Antrian extends Model
{
    protected $table = 'antrian';
    protected $primaryKey = 'id_antrean';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_pendaftaran',
        'nomor_antrean',
        'status_antrean',
        'estimasi_layanan',
        'kode_qr',
    ];

    // ⚠️ estimasi_layanan = kolom TIME, JANGAN di-cast ke datetime
    // (biarkan string '00:30:00' — aman untuk ditampilkan di view)

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'id_antrean', 'id_antrean');
    }
        public function pemeriksaan(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class, 'id_antrean', 'id_antrean')->latestOfMany('id_pemeriksaan');
    }

}