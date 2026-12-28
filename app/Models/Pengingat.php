<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengingat extends Model
{
    protected $table = 'pengingat';
    protected $primaryKey = 'id_pengingat';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
        'id_kontrol',
        'saluran',
        'jadwal_kirim',
        'status_kirim',
        'isi_pesan',
        'waktu_terkirim',
        'jumlah_retry',
        'pesan_error',
    ];

    protected $casts = [
        'jadwal_kirim' => 'datetime',
        'waktu_terkirim' => 'datetime',
    ];

    public function kontrolUlang(): BelongsTo
    {
        return $this->belongsTo(KontrolUlang::class, 'id_kontrol', 'id_kontrol');
    }

    public function scopeJatuhTempo($q)
    {
        return $q->where('status_kirim', 'terjadwal')
                 ->where('jadwal_kirim', '<=', now());
    }
}