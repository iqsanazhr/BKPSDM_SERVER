<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AsnUser extends Authenticatable
{
    use Notifiable;

    protected $table = 'asn_users';

    protected $fillable = [
        'nip',
        'nama',
        'email',
        'no_hp',
        'wa_id',
        'password',
        'instansi_opd',
        'jabatan',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }
}
