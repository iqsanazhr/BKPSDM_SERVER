<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TindakLanjutPengaduan extends Model
{
    protected $guarded = [];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
