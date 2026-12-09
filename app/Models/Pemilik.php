<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemilik extends Model
{
    protected $table = 'pemilik';
    protected $primaryKey = 'id_pemilik';

    protected $fillable = [
        'nama_pemilik',
        'no_hp',
        'email',
        'alamat',
    ];

    public function hewan()
    {
        return $this->hasMany(Hewan::class, 'id_pemilik', 'id_pemilik');
    }
}