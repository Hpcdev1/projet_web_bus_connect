<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chauffeur;
use Illuminate\Http\Request;

class ChauffeurController extends Controller
{
    //Afficher la liste des chauffeurs
    public function index()
    {
        $chauffeurs = Chauffeur::where('soft_delete', false)->get();
        return view('admins.chauffeurs.index', compact('chauffeurs'));
    }

    //Enregistrer un nouveau chauffeur
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:chauffeurs,email',
            'telephone' => 'required|string|max:20',
            'date_naissance' => 'required|date',
            'adresse' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120', // max 5MB
        ]);

        // Générer une matricule unique pour le chauffeur
        $matricule = strtoupper(substr($request->nom, 0, 3)) . rand(1000, 9999);

        // Enregistrer le chauffeur dans la base de données
        $chauffeur = new Chauffeur();
        $chauffeur->nom = $request->nom;
        $chauffeur->prenom = $request->prenom;
        $chauffeur->email = $request->email;
        $chauffeur->telephone = $request->telephone;
        $chauffeur->date_naissance = $request->date_naissance;
        $chauffeur->adresse = $request->adresse;
        $chauffeur->matricule = $matricule;

        // Gérer l'upload de la photo si elle est présente
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('chauffeurs', 'public');
            $chauffeur->photo = $photoPath;
        }

        $chauffeur->save();

        return redirect()->route('admins.chauffeurs.index')->with('success', 'Chauffeur ajouté avec succès !');
    }

    
}
