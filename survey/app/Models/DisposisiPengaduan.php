<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisposisiPengaduan extends Model
{
    protected $guarded = [];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function dariUser()
    {
        return $this->belongsTo(User::class, 'dari_user_id');
    }

    public function keBidang()
    {
        return $this->belongsTo(Bidang::class, 'ke_bidang_id');
    }
}
