<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    //Affichage des destinations administrateur
    public function index()
    {
        $destinations = Destination::all()->where('soft_delete', false);
        return view('admins.destinations.index', compact('destinations'));
    }

    //Affichage du formulaire de création de destination
    public function create()
    {
        return view('admins.destinations.create');  
    }

    //Traitement de la création de destination
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'ville_depart' => 'required|string|max:255',
            'ville_arrivee' => 'required|string|max:255',
            'heures_depart' => 'required',
            'heures_arrivee' => 'required',
            'prix' => 'required|numeric|min:0',
            'duree' => 'required|integer|min:1|max:24',
            'description' => 'nullable|string',
        ]);

        $data = $request->only('ville_depart', 'ville_arrivee', 'heures_depart', 'heures_arrivee', 'prix', 'duree', 'description');

        $data['slug'] = Str::slug($request->ville_depart . '-' . $request->ville_arrivee . '-' . time());

        // Logique de création de la destination à implémenter ici
        Destination::create($data);

        return redirect()->route('admins.destinations.create')->with('success', 'Destination créée avec succès.');
    }

    //Suppression d'une destination
    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);
        $destination->soft_delete = true;
        $destination->save();

        return redirect()->route('admins.destinations.index')->with('success', 'Destination supprimée avec succès.');
    }

    //Blocage d'une destination
    public function block($id)
    {
        $destination = Destination::findOrFail($id);
        $destination->status = false;
        $destination->save();

        return redirect()->route('admins.destinations.index')->with('success', 'Destination bloquée avec succès.');
    }

    //Déblocage d'une destination
    public function unblock($id)
    {
        $destination = Destination::findOrFail($id);
        $destination->status = true;
        $destination->save();

        return redirect()->route('admins.destinations.index')->with('success', 'Destination débloquée avec succès.');
    }
}
