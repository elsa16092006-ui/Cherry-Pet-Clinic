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
    protected $primaryKey = 'id_kontrol';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
        'kode_reservasi',
        'id_pemeriksaan',
        'id_dokter',
        'id_staff',
        'tgl_kontrol',
        'jam_kontrol',
        'alasan',
        'status_kontrol',
        'sumber',
        'no_hp_pemilik',
        'jumlah_reschedule',
        'terakhir_dihubungi',
        'konfirmasi_hadir_at',
    ];

    protected $casts = [
        'tgl_kontrol' => 'date',
        'terakhir_dihubungi' => 'datetime',
        'konfirmasi_hadir_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($k) {
            if (!$k->kode_reservasi) {
                $prefix = 'RSV-' . date('Ymd') . '-';

                // Cari nomor terbesar hari ini, termasuk data yang sudah dihapus (soft delete)
                $terbesar = static::withTrashed()
                    ->where('kode_reservasi', 'like', $prefix . '%')
                    ->lockForUpdate()
                    ->pluck('kode_reservasi')
                    ->map(fn ($kode) => (int) substr($kode, strlen($prefix)))
                    ->max();

                $k->kode_reservasi = $prefix . str_pad(($terbesar ?? 0) + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    // ===== RELASI =====
    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id_dokter', 'id_dokter');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'id_staff', 'id_staff');
    }

    public function pengingats(): HasMany
    {
        return $this->hasMany(Pengingat::class, 'id_kontrol', 'id_kontrol');
    }

    public function logTindakLanjut(): HasMany
    {
        return $this->hasMany(LogTindakLanjut::class, 'id_kontrol', 'id_kontrol');
    }

    // ===== ACCESSOR: Akses hewan/pemilik lewat pemeriksaan =====
    public function getHewanAttribute()
    {
        return $this->pemeriksaan?->hewan;
    }

    public function getPemilikAttribute()
    {
        return $this->pemeriksaan?->hewan?->pemilik;
    }

    // ===== ACCESSOR: Helper untuk view =====
    public function getHariTerlambatAttribute(): int
    {
        if (!$this->tgl_kontrol) return 0;
        if ($this->tgl_kontrol->isFuture() || $this->tgl_kontrol->isToday()) {
            return 0;
        }
        return (int) now()->diffInDays($this->tgl_kontrol);
    }

    public function getTanggalFormattedAttribute(): string
    {
        return $this->tgl_kontrol->locale('id')->isoFormat('dddd, D MMMM YYYY');
    }

    // ===== SCOPES =====
    public function scopeHariIni($query)
    {
        return $query->whereDate('tgl_kontrol', today())
                     ->whereIn('status_kontrol', ['terjadwal', 'belum_datang']);
    }

    public function scopeTerlambat($query)
    {
        return $query->whereDate('tgl_kontrol', '<', today())
                     ->whereIn('status_kontrol', ['terjadwal', 'belum_datang', 'terlambat']);
    }

    public function scopeMendatang($query)
    {
        return $query->whereDate('tgl_kontrol', '>', today())
                     ->where('status_kontrol', 'terjadwal');
    }

    public function scopeVerifikasi($query, $kode, $noHp)
    {
        $clean = preg_replace('/[^0-9]/', '', $noHp);
        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        }

        return $query->where(function ($q) use ($kode) {
                $q->where('kode_reservasi', $kode)
                  ->orWhereHas('pemeriksaan.antrean.pendaftaran', function ($qp) use ($kode) {
                      $qp->where('kode_reservasi', $kode);
                  });
            })
            ->where(function ($q) use ($clean, $noHp) {
                $q->where('no_hp_pemilik', $clean)
                  ->orWhere('no_hp_pemilik', $noHp)
                  ->orWhereHas('pemeriksaan.antrean.pendaftaran.hewan.pemilik', function ($qp) use ($clean, $noHp) {
                      $qp->where('no_hp', $clean)
                         ->orWhere('no_hp', $noHp);
                  });
            });
    }
}