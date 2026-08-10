<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $guarded = [];

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }

    public function bidangTujuan()
    {
        return $this->belongsTo(Bidang::class, 'bidang_tujuan_id');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function kategoriMasalah()
    {
        return $this->belongsTo(LayananOnlineKategori::class, 'masalah_id');
    }

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }

    public function kunjungan()
    {
        return $this->hasOne(Kunjungan::class)->latestOfMany();
    }
}
