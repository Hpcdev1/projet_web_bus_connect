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

    //Affichage du formulaire d'édition de destination
    public function edit($id)
    {
        $destination = Destination::findOrFail($id);
        return view('admins.destinations.edit', compact('destination'));
    }

    //Traitement de la mise à jour de destination
    public function update(Request $request, $id)
    {
        // Validation des données du formulaire
        $request->validate([
            'ville_depart' => 'nullable|string|max:255',
            'ville_arrivee' => 'nullable|string|max:255',
            'heures_depart' => 'nullable',
            'heures_arrivee' => 'nullable',
            'prix' => 'nullable|numeric|min:0',
            'duree' => 'nullable|integer|min:1|max:24',
            'description' => 'nullable|string',
        ]);

        $destination = Destination::findOrFail($id);

        $destination->ville_depart = $request->ville_depart;
        $destination->ville_arrivee = $request->ville_arrivee;
        $destination->heures_depart = $request->heures_depart;
        $destination->heures_arrivee = $request->heures_arrivee;
        $destination->prix = $request->prix;
        $destination->duree = $request->duree;
        $destination->description = $request->description;

        $destination->save();

        return redirect()->route('admins.destinations.index')->with('success', 'Destination modifée avec succès.');
    }
}
