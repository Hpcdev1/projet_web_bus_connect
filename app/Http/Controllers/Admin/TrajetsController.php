<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buses;
use App\Models\Destination;
use App\Models\Trajet;
use App\Models\Trips;
use Illuminate\Http\Request;

class TrajetsController extends Controller
{
    //Affichage de la liste des trajets
    public function index(){
        $trips = Trips::all();
        $totalTrips = $trips->count();
        return view('admins.trajets.index', compact('trips', 'totalTrips'));
    }

    //affichage du formulaire de création d'un trajet
    public function create(){

        $destinations = Destination::all();
        $buses = Buses::all();
        return view('admins.trajets.create', compact('destinations', 'buses'));
    }

    //Enregistrement d'un trajet
    public function store(Request $request){
        $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'destination_id' => 'required|exists:destinations,id',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
        ]);

        Trips::create([
            'bus_id' => $request->bus_id,
            'destination_id' => $request->destination_id,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
        ]);

        return redirect()->route('admins.trajets.create')->with('success', 'Trajet créé avec succès.');

    }


}