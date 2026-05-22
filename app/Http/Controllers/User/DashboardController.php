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
        $user = auth()->user();

        // Statistiques de l'utilisateur
        $totalReservations = \App\Models\Reservation::where('user_id', $user->id)->count();
        $activeTickets = \App\Models\Reservation::where('user_id', $user->id)
                            ->where('statut', 'confirmé')
                            ->whereHas('trip', function($q) {
                                $q->where('date_depart', '>=', now()->toDateString());
                            })->count();

        $completedTrips = \App\Models\Reservation::where('user_id', $user->id)
                            ->where('statut', 'confirmé')
                            ->whereHas('trip', function($q) {
                                $q->where('date_depart', '<', now()->toDateString());
                            })->count();

        $nextTrip = \App\Models\Reservation::with('trip')
                        ->where('user_id', $user->id)
                        ->where('statut', 'confirmé')
                        ->whereHas('trip', function($q) {
                            $q->where('date_depart', '>=', now()->toDateString());
                        })
                        ->orderBy('created_at', 'desc')
                        ->first();

        return view('users.index', compact('user', 'totalReservations', 'activeTickets', 'completedTrips', 'nextTrip'));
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

    public function essai()
    {
        return  view('users.essai');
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


    
}
