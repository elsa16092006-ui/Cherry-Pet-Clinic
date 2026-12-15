<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemilik extends Model
{
    protected $table = 'pemilik';
    protected $primaryKey = 'id_pemilik';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'nama_pemilik', 
        'no_hp', 
        'email', 
        'alamat'
    ];

    public function getNamaAttribute()
    {
        return $this->attributes['nama_pemilik'] ?? null;
    }

    public function getNomorHpAttribute()
    {
        return $this->attributes['no_hp'] ?? null;
    }

    public function hewans(): HasMany
    {
        return $this->hasMany(Hewan::class, 'id_pemilik', 'id_pemilik');
    }

    public function kontrolUlangs(): HasMany
    {
        return $this->hasMany(KontrolUlang::class, 'pemilik_id', 'id_pemilik');
    }
}