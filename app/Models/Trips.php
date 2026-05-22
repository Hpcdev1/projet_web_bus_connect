<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trips extends Model
{
    protected $casts = [
    'date_depart'   => 'date',
    'heure_depart'  => 'datetime:H:i',   // ← Important
    'statut'        => 'string',
];

    //
    protected $fillable = [
        'bus_id',
        'chauffeur_id',
        'destination_id',
        'date_depart',
        'heure_depart',
        'prix',
        'status',
    ];

    //Relation avec le bus
    public function bus()
    {
        return $this->belongsTo(Buses::class);
    }

    //Relation avec la destination
    public function destination(){
        return $this->belongsTo(Destination::class);
    }
}
