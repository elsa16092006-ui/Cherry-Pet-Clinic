<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokter';
    protected $primaryKey = 'id_dokter';
    protected $fillable = ['nama_dokter', 'spesialisasi', 'foto'];
    public $timestamps = true;

    
    public function jadwal()
    {
        return $this->hasMany(JadwalPraktik::class, 'id_dokter', 'id_dokter');
    }
}