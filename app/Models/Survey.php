<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    //Fields fillable on the table "SURVEY"
    protected $fillable = [
        'user_id',
        
    ];


    //RELACIONES
    
    //Relationship One to One (Inverse) between User and Survey
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //Relationship One to Many (Inverse) between Survey and SurveyResponse
    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }
}
