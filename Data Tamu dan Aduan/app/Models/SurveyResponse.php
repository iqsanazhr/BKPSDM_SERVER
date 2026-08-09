<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    protected $guarded = [];

    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class);
    }

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }

    public function service()
    {
        return $this->belongsTo(SurveyService::class, 'survey_service_id');
    }
}
