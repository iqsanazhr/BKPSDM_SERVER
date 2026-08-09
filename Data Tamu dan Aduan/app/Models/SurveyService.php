<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyService extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'tahun' => 'integer',
        'urutan' => 'integer',
    ];

    protected $appends = ['jumlah_responden', 'status'];

    public function questions()
    {
        return $this->hasMany(SurveyQuestion::class);
    }

    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }

    public function getJumlahRespondenAttribute()
    {
        return $this->responses()->count();
    }

    public function getStatusAttribute()
    {
        return $this->jumlah_responden > 0 ? 'On Progress' : 'Belum Ada Responden';
    }
}
