<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $table = 'antrian';
    protected $primaryKey = 'id_antrean';

    protected $fillable = [
        'id_pendaftaran',
        'nomor_antrean',
        'status_antrean',
        'estimasi_layanan',
        'kode_qr',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    protected $casts = ['estimasi_layanan' => 'datetime'];

    public function pemeriksaans()
    {
    return $this->hasMany(Pemeriksaan::class, 'id_antrean', 'id_antrean');
    }
}