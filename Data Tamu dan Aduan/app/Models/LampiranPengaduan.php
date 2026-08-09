<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LampiranPengaduan extends Model
{
    protected $guarded = [];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }
}
