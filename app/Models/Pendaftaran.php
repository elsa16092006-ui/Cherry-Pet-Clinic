<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';

    protected $fillable = [
        'id_hewan',
        'id_dokter',
        'id_layanan',
        'id_staff',
        'kode_reservasi',
        'tgl_kunjungan',
        'jam_kunjungan',
        'keluhan',
        'sumber',
        'status',
        'alasan_tolak',
    ];

    public function hewan()
    {
        return $this->belongsTo(Hewan::class, 'id_hewan', 'id_hewan');
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'id_dokter', 'id_dokter');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_layanan', 'id_layanan');
    }

    public function antrian()
    {
        return $this->hasOne(Antrian::class, 'id_pendaftaran', 'id_pendaftaran');
    }
}