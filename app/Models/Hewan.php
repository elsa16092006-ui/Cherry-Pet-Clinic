<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $table = 'hewan';
    protected $primaryKey = 'id_hewan';

    protected $fillable = [
        'id_pemilik',
        'no_rekam_medis',
        'nama_hewan',
        'jenis',
        'ras',
        'jenis_kelamin',
        'tgl_lahir',
    ];

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'id_pemilik', 'id_pemilik');
    }

    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'id_hewan', 'id_hewan');
    }
}