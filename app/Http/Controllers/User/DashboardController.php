<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //Affichage du tableau de bord utilisateur
    public function index()
    {
        return view('users.index');
    }

    //Affichage des destinations utilisateur
    public function destinations()
    {
        $destinations = Destination::latest()->paginate(10);
        return view('users.destinations', compact('destinations'));
    }

    //Affichage de l'historique des réservations utilisateur
    public function historiques()
    {
        return view('users.historiques');
    }

    //Affichage du billet utilisateur
    public function billet()
    {
        return view('users.billet');
    }

    //Affichage du profil utilisateur
    public function profil()
    {
        return  view('users.profil');
    }

    //Affichage des paramètres utilisateur
    public function settings()
    {
        return view('users.settings');
    }

    //Déconnexion utilisateur
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function payment()
    {
        return view('users.payment');
    }

    public function step()
    {
        return view('users.step');
    }

    
}
