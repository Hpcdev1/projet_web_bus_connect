<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buses;
use App\Models\Chauffeur;
use Illuminate\Http\Request;

class BusController extends Controller
{

    //Affichage de la liste des bus
    public function index()
    {
        $bus = Buses::with('chauffeur')->get();
        return view('admins.bus.index', compact('bus'));
    }

    //Création d'un bus
    public function create()
    {
        $chauffeurs = Chauffeur::where('soft_delete', false)->get();
        return view('admins.bus.create', compact('chauffeurs'));
    }

    //Enregistrement d'un bus
    public function store(Request $request){
        // Validation des données du formulaire
        $request->validate([
            'marque' => 'nullable|string|max:255',
            'modele' => 'nullable|string|max:255',
            'places' => 'required|integer|min:1',
            'chauffeur_id' => 'nullable|exists:chauffeurs,id',
        ]);

        $data = $request->only('marque', 'modele', 'places', 'chauffeur_id');
        // Générer une matricule unique pour le bus commaçant par les premières lettres MAT- suivies de 4 chiffres aléatoires
        $data['matricule'] = 'MAT-' . rand(1000, 9999);
        // Logique de création du bus à implémenter ici
        Buses::create($data);

        //Message de succès et redirection vers la liste des bus
        return redirect()->route('admins.bus.index')->with('success', 'Bus créé avec succès.');

    }

    //suppression d'un bus
    public function destroy($id){
        $bus = Buses::findOrFail($id);
        $bus->delete();

        return redirect()->route('admins.bus.index')->with('success', 'Bus supprimé avec succès.');
    }

    //Affichage du formulaire de modification d'un bus
    public function edit($id){
        $bus = Buses::findOrFail($id);
        $chauffeurs = Chauffeur::all();
        return view('admins.bus.edit', compact('bus', 'chauffeurs'));
    }

    //Modification d'un bus
    public function update(Request $request, $id){
        // Validation des données du formulaire
        $request->validate([
            'marque' => 'nullable|string|max:255',
            'modele' => 'nullable|string|max:255',
            'places' => 'required|integer|min:1',
            'chauffeur_id' => 'nullable|exists:chauffeurs,id',
        ]);

        $bus = Buses::findOrFail($id);
        $data = $request->only('marque', 'modele', 'places', 'chauffeur_id');
        $bus->update($data);

        return redirect()->route('admins.bus.index')->with('success', 'Bus modifié avec succès.');
    }

}
