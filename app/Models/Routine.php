<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Routine extends Model
{
    use HasFactory;

    //Fields fillable in the table "ROUTINE"
    protected $fillable = [
        'name',
        'duration',
        'plan_id',
        
    ];

    //Relationship One to Many (Inverse) between Routines and Plans
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    //Relationship Many to Many between Routines and Postures
    public function postures():BelongsToMany{
        return $this->belongsToMany(Posture::class);

    }


}
