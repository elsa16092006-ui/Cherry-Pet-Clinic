<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanJadwalUlang extends Model
{
    protected $table = 'permintaan_jadwal_ulang';
    protected $primaryKey = 'id_permintaan';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
        'id_kontrol',
        'tgl_diminta',
        'jam_diminta',
        'alasan',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tgl_diminta' => 'date',
    ];

    public function kontrolUlang(): BelongsTo
    {
        return $this->belongsTo(KontrolUlang::class, 'id_kontrol', 'id_kontrol');
    }

    public function scopeMenunggu($q)
    {
        return $q->where('status', 'menunggu');
    }
}