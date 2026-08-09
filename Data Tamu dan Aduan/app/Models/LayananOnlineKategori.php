<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananOnlineKategori extends Model
{
    use HasFactory;

    protected $table = 'layanan_online_kategori';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'bidang_id',
        'default_staff_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    public function defaultStaff()
    {
        return $this->belongsTo(User::class, 'default_staff_id');
    }

    public function konsultasis()
    {
        return $this->hasMany(KonsultasiOnline::class, 'kategori_id');
    }
}
