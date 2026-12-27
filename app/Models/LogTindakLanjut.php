<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogTindakLanjut extends Model
{
    protected $table = 'log_tindak_lanjut';
    protected $primaryKey = 'id_log';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
        'id_kontrol',
        'id_staff',
        'hasil',
        'catatan',
        'waktu',
        'jenis_tindakan',
        'petugas',
        'data_tambahan',
    ];

    protected $casts = [
        'waktu' => 'datetime',
        'data_tambahan' => 'array',
    ];

    public function kontrolUlang(): BelongsTo
    {
        return $this->belongsTo(KontrolUlang::class, 'id_kontrol', 'id_kontrol');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'id_staff', 'id_staff');
    }
}