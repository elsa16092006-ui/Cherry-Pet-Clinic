<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KontrolUlang extends Model
{
    use SoftDeletes;

    protected $table = 'kontrol_ulang';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_reservasi', 'hewan_id', 'pemilik_id', 'dokter_id', 'pemeriksaan_id',
        'tanggal_kontrol', 'jam_kontrol', 'alasan_kontrol',
        'status', 'sumber', 'no_hp_pemilik',
        'jumlah_reschedule', 'terakhir_dihubungi', 'konfirmasi_hadir_at',
    ];

    protected $casts = [
        'tanggal_kontrol' => 'date',
        'terakhir_dihubungi' => 'datetime',
        'konfirmasi_hadir_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($k) {
            if (!$k->kode_reservasi) {
                $seq = (static::max('id') ?? 0) + 1;
                $k->kode_reservasi = 'RES-' . date('Ymd') . '-' . str_pad($seq, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class, 'hewan_id', 'id_hewan');
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class, 'pemilik_id', 'id_pemilik');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id', 'id_dokter');
    }

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'pemeriksaan_id', 'id_pemeriksaan');
    }

    public function pengingats(): HasMany
    {
        return $this->hasMany(Pengingat::class, 'kontrol_ulang_id', 'id');
    }

    public function logTindakLanjut(): HasMany
    {
        return $this->hasMany(LogTindakLanjut::class, 'kontrol_ulang_id', 'id');
    }

    public function getHariTerlambatAttribute(): int
    {
        if ($this->tanggal_kontrol->isFuture() || $this->tanggal_kontrol->isToday()) {
            return 0;
        }
        return (int) now()->diffInDays($this->tanggal_kontrol);
    }

    public function getTanggalFormattedAttribute(): string
    {
        return $this->tanggal_kontrol->locale('id')->isoFormat('dddd, D MMM YYYY');
    }

    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal_kontrol', today())
                     ->whereIn('status', ['terjadwal', 'belum_datang']);
    }

    public function scopeTerlambat($query)
    {
        return $query->whereDate('tanggal_kontrol', '<', today())
                     ->whereIn('status', ['terjadwal', 'belum_datang', 'terlambat']);
    }

    public function scopeMendatang($query)
    {
        return $query->whereDate('tanggal_kontrol', '>', today())
                     ->where('status', 'terjadwal');
    }

    public function scopeVerifikasi($query, $kode, $noHp)
    {
        $clean = preg_replace('/[^0-9]/', '', $noHp);
        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        }
        
        return $query->where('kode_reservasi', $kode)
                     ->where('no_hp_pemilik', $clean);
    }
}