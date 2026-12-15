<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanJadwalUlang extends Model
{
    protected $table = 'permintaan_jadwal_ulang';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kontrol_ulang_id','jadwal_lama_tanggal','jadwal_lama_jam',
        'jadwal_baru_tanggal','jadwal_baru_jam','alasan_perubahan',
        'pengubah','status','catatan_admin','diproses_pada','diproses_oleh',
    ];

    protected $casts = [
        'jadwal_lama_tanggal' => 'date',
        'jadwal_baru_tanggal' => 'date',
        'diproses_pada' => 'datetime',
    ];

    public function kontrolUlang(): BelongsTo
    {
        return $this->belongsTo(KontrolUlang::class, 'kontrol_ulang_id', 'id');
    }

    public function scopeMenunggu($q)
    {
        return $q->where('status','menunggu');
    }
}