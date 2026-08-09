<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyQuestion extends Model
{
    protected $guarded = [];

    protected $casts = [
        'opsi_jawaban' => 'array',
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class);
    }

    public function service()
    {
        return $this->belongsTo(SurveyService::class, 'survey_service_id');
    }
}
