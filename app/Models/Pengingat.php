<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengingat extends Model
{
    protected $table = 'pengingat';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kontrol_ulang_id','jenis','status',
        'waktu_terjadwal','waktu_terkirim','isi_pesan','jumlah_retry','pesan_error',
    ];

    protected $casts = [
        'waktu_terjadwal' => 'datetime',
        'waktu_terkirim' => 'datetime',
    ];

    public function kontrolUlang(): BelongsTo
    {
        return $this->belongsTo(KontrolUlang::class, 'kontrol_ulang_id', 'id');
    }

    public function scopeJatuhTempo($q)
    {
        return $q->where('status','terjadwal')->where('waktu_terjadwal','<=', now());
    }
}