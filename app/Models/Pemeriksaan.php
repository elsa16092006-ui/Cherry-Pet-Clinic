<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Pemeriksaan extends Model
{
    use SoftDeletes;

    protected $table = 'pemeriksaan';
    protected $primaryKey = 'id_pemeriksaan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_antrean', 'nomor_rekam_medis', 'diagnosis', 'catatan',
        'waktu_selesai', 'perlu_kontrol', 'interval_kontrol_hari', 'status',
    ];

    protected $casts = [
        'waktu_selesai' => 'datetime',
        'perlu_kontrol' => 'boolean',
        'interval_kontrol_hari' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($p) {
            if (!$p->nomor_rekam_medis) {
                $p->nomor_rekam_medis = 'RM-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    public function antrean(): BelongsTo
    {
        return $this->belongsTo(Antrian::class, 'id_antrean', 'id_antrean');
    }

    public function kontrolUlangs(): HasMany
    {
        return $this->hasMany(KontrolUlang::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    // ===== ACCESSOR: lewat antrian → pendaftaran → hewan =====
    public function getHewanAttribute()
    {
        return $this->antrean?->pendaftaran?->hewan;
    }

    public function getPemilikAttribute()
    {
        return $this->antrean?->pendaftaran?->hewan?->pemilik;
    }
    public function tagihan()
{
    return $this->hasOne(Tagihan::class, 'id_pemeriksaan', 'id_pemeriksaan');
}
    public function antrian(): BelongsTo
{
    return $this->belongsTo(Antrian::class, 'id_antrean', 'id_antrean');
}

}
