<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KonsultasiOnline extends Model
{
    use HasFactory;

    protected $table = 'konsultasi_onlines';

    protected $fillable = [
        'kode_tiket',
        'asn_id',
        'nama_pemohon',
        'nip_pemohon',
        'instansi_pemohon',
        'no_hp_pemohon',
        'kategori_id',
        'bidang_id',
        'staff_id',
        'judul',
        'deskripsi',
        'status',
        'metode_penanganan',
        'jadwal_pertemuan',
        'link_gmeet',
        'catatan_staff',
        'closed_at',
    ];

    protected $casts = [
        'jadwal_pertemuan' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function asn()
    {
        return $this->belongsTo(User::class, 'asn_id');
    }

    public function kategori()
    {
        return $this->belongsTo(LayananOnlineKategori::class, 'kategori_id');
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function messages()
    {
        return $this->hasMany(KonsultasiMessage::class, 'konsultasi_id');
    }

    // Helper untuk masking nama, NIP, instansi publik (sensor)
    public function getNamaMaskedAttribute()
    {
        $name = $this->nama_pemohon ?? ($this->asn->name ?? 'Pemohon');
        return self::maskString($name);
    }

    public function getNipMaskedAttribute()
    {
        $nip = $this->nip_pemohon ?? ($this->asn->nip ?? '');
        if (!$nip) return '-';
        if (strlen($nip) > 8) {
            return substr($nip, 0, 4) . '****' . substr($nip, -4);
        }
        return self::maskString($nip);
    }

    public function getInstansiMaskedAttribute()
    {
        $instansi = $this->instansi_pemohon ?? '-';
        if ($instansi === '-') return '-';
        return self::maskString($instansi);
    }

    private static function maskString($str)
    {
        $words = explode(' ', $str);
        $maskedWords = array_map(function ($word) {
            $len = strlen($word);
            if ($len <= 2) return $word;
            return substr($word, 0, 1) . str_repeat('*', max($len - 2, 2)) . substr($word, -1);
        }, $words);
        return implode(' ', $maskedWords);
    }
}
