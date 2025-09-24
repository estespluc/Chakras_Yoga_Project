<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\App;

class Characteristic extends Model
{
    use HasFactory;
    protected $table = 'characteristics';
    
    //Fields fillable on the table "Characteristics"
    protected $fillable = [
        
        'description_en',
        'description_es',
        'chakra_state',
        'type',

    ];

    //Relationship Many to Many between Characteristics and Chakra
    public function chakras():BelongsToMany{
        return $this->belongsToMany(Chakra::class);
    }

    //Relationship Many to Many between Characteristics and SurveyResponse
    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }

    //Métodos para obtener los campos en el idioma actual ("es" o "en").
    
        public function getDescriptionAttribute(): string
        {
            return App::getLocale() === 'es' ? $this->description_es : $this->description_en;
        }



}
