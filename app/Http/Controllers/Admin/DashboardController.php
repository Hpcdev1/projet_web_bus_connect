<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //Affichage du tableau de bord administrateur
    public function admin()
    {
        return view('admins.dashboard');   
    }

    

    //Affichage des utilisateurs administrateur
    public function users()
    {
        return view('admins.users');
    }

    //Affichage des réservations administrateur
    public function reservations()
    {
        return view('admins.reservations');
    }
    //Déconnexion administrateur
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
