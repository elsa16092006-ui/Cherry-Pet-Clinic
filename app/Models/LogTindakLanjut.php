<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogTindakLanjut extends Model
{
    protected $table = 'log_tindak_lanjut';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kontrol_ulang_id','user_id','jenis_tindakan',
        'hasil_kontak','catatan','petugas','data_tambahan',
    ];

    protected $casts = ['data_tambahan' => 'array'];

    public function kontrolUlang(): BelongsTo
    {
        return $this->belongsTo(KontrolUlang::class, 'kontrol_ulang_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}