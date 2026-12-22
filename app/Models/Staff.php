<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Staff extends Authenticatable
{
    use Notifiable;

    protected $table = 'staff';
    protected $primaryKey = 'id_staff';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_klinik', 'nama_staff', 'email', 'no_hp',
        'password_hash', 'role', 'email_terverifikasi',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'email_terverifikasi' => 'boolean',
        ];
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}