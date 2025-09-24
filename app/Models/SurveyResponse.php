<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;
     protected $fillable = [
        'survey_id',
        'characteristic_id',
        'value',
    ];

    //RELACIONES
    
    //Relationship One to Many (Inverse) between Survey and SurveyResponse
    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    //Relationship One to Many (Inverse) between characteristic and SurveyResponse
     public function characteristic()
    {
        return $this->belongsTo(Characteristic::class);
    }
}
