<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $guarded = [];

    public function kategori()
    {
        return $this->belongsTo(KategoriPengaduan::class, 'kategori_id');
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'bidang_tujuan_id');
    }

    public function lampirans()
    {
        return $this->hasMany(LampiranPengaduan::class);
    }

    public function disposisis()
    {
        return $this->hasMany(DisposisiPengaduan::class);
    }

    public function tindakLanjuts()
    {
        return $this->hasMany(TindakLanjutPengaduan::class);
    }

    public function appointment()
    {
        return $this->hasOne(Appointment::class);
    }
}
