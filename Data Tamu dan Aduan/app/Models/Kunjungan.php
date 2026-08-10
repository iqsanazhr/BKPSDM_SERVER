<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $guarded = [];

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function bidangTujuan()
    {
        return $this->belongsTo(Bidang::class, 'bidang_tujuan_id');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function resepsionis()
    {
        return $this->belongsTo(User::class, 'resepsionis_id');
    }

    public function getKeperluanAttribute($value)
    {
        if ($value) return $value;
        return $this->appointment->keperluan ?? $this->appointment->pengaduan->isi_aduan ?? 'Konsultasi Kepegawaian';
    }
}
