<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Antrean extends Model
{
    protected $table = 'antrean';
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

    protected $casts = [
        'estimasi_layanan' => 'datetime',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'id_antrean', 'id_antrean');
    }
}