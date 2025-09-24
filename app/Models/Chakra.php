<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\App;


class Chakra extends Model
{
    use HasFactory;

    protected $table = 'chakras';
    
    //Fields fillable on the table "PLAN"
    protected $fillable = [
        'name_en',
        'name_es',
        'alt_name',
        'description_en',
        'description_es',
        'location_en',
        'location_es',
        'shape_en',
        'shape_es',
        'element_en',
        'element_es',
        'colour_en',
        'colour_es',
        'animal_en',
        'animal_es',
        'lotus_petal',
        'mantra',

    ];

    //Relationship Many to Many between Posture and Chackra
    public function postures():BelongsToMany{
        return $this->belongsToMany(Posture::class);
    }

    //Relationship Many to Many between Characteristics and Chakra
    public function characteristics():BelongsToMany{
        return $this->belongsToMany(Characteristic::class);
    }


    //Relationship Many to Many between Plans and Chakras
    public function plans()
    {
        return $this->belongsToMany(Plan::class, 'chakra_plan');
    }








    //Métodos para obtener los campos en el idioma actual ("es" o "en").
    public function getNameAttribute(): string
        {
            return App::getLocale() === 'es' ? $this->name_es : $this->name_en;
        }

        public function getDescriptionAttribute(): string
        {
            return App::getLocale() === 'es' ? $this->description_es : $this->description_en;
        }

        public function getLocationAttribute(): string
        {
            return App::getLocale() === 'es' ? $this->location_es : $this->location_en;
        }

        public function getShapeAttribute(): string
        {
            return App::getLocale() === 'es' ? $this->shape_es : $this->shape_en;
        }

        public function getElementAttribute(): string
        {
            return App::getLocale() === 'es' ? $this->element_es : $this->element_en;
        }

        public function getColourAttribute(): string
        {
            return App::getLocale() === 'es' ? $this->colour_es : $this->colour_en;
        }

        public function getAnimalAttribute(): string
        {
            return App::getLocale() === 'es' ? $this->animal_es : $this->animal_en;
        }



}

