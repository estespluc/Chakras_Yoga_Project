<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;



class Plan extends Model
{
    use HasFactory;

    //Fields fillable on the table "PLAN"
    protected $fillable = [
        'title',
        'type_en',
        'type_es',
        'user_id',
        'date',
        
    ];

    /**
     * The attributes that should be cast.
     */
    //protected $casts = [
    //    'date' => 'date',
    //];


    //Relationship One to Many (Inverse) between User and Plans
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    

    //Relationship One to Many between Plans and Routines
    public function routines(): HasMany
    {
        return $this->hasMany(Routine::class);
    }


    //Relationship Many to Many between Plans and Chakras
        public function chakras()
    {
        return $this->belongsToMany(Chakra::class, 'chakra_plan');
    }




    // Accessor para el campo 'type' basado en locale
    public function getTypeAttribute(): string
    {
        return App::getLocale() === 'es' ? $this->type_es : $this->type_en;
    }

    // Setter para 'type' para asignar el valor a 'type_en' y 'type_es'
    public function setTypeAttribute($value)
    {
        $locale = App::getLocale(); // Obtener el idioma actual
        $localeOther = App::getLocale() === 'es' ? 'en' : 'es'; // Obtener el idioma contrario

        // Asignar el valor al idioma actual
        $this->attributes['type_' . $locale] = $value;

        // Asignar la traducción al idioma contrario
        $this->attributes['type_' . $localeOther] = Lang::get('yoga_plan.' . $value, [], $localeOther);
    }



}
