<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buses extends Model
{
    //
    protected $table = 'buses';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'matricule',
        'marque',
        'modele',
        'places',
        'chauffeur_id',
    ];

    //Relation avec le chauffeur
    public function chauffeur(){
        return $this->belongsTo(Chauffeur::class, 'chauffeur_id');
    }
}
