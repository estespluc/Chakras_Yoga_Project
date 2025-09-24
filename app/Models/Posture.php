<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Posture extends Model
{
    use HasFactory;

    //Fields fillable on the table "POSTURE"
    protected $fillable = [ 
        'name_en',
        'name_es',
        'description_en',
        'description_es',
        'image',
        'order',
        'min_time',
        'opt_time',
        'awareness_en',
        'awareness_es',
    ];



    //Relationship Many to Many between Posture and Routine
    public function routines():BelongsToMany{
        return $this->belongsToMany(Routine::class);
    }

    //Relationship Many to Many between Posture and Chackra
    public function chakras():BelongsToMany{
        return $this->belongsToMany(Chakra::class);
    }


    /**
     * Accessor para el nombre de la postura.
     *
     * @return string
     */
    public function getNameAttribute(): string
    {
        return App::getLocale() === 'es' ? $this->name_es : $this->name_en;
    }

    /**
     * Accessor para la descripción de la postura.
     *
     * @return string
     */
    public function getDescriptionAttribute(): string
    {
        return App::getLocale() === 'es' ? $this->description_es : $this->description_en;
    }

    /**
     * Accessor para la conciencia de la postura.
     *
     * @return string
     */
    public function getAwarenessAttribute(): string
    {
        return App::getLocale() === 'es' ? $this->awareness_es : $this->awareness_en;
    }



}



