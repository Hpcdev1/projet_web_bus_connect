<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    //
    protected $table = 'destinations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    
    protected $fillable = [
        'ville_depart',
        'ville_arrivee',
        'prix',
        'heures_depart',
        'heures_arrivee',
        'duree',
        'description',
        'slug',
        'soft_delete',
    ];
}
