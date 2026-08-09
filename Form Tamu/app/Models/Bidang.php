<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    protected $guarded = [];

    public function kepalaBidang()
    {
        return $this->belongsTo(Pegawai::class, 'kepala_bidang_id');
    }

    public function pegawais()
    {
        return $this->hasMany(Pegawai::class);
    }
}
