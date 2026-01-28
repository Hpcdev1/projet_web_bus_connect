<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //Affichage du tableau de bord administrateur
    public function admin()
    {
        $admin = auth()->user();
        return view('admins.dashboard',
            [
            'notifications' => $admin->notifications()->latest()->take(10)->get(),
            'unreadCount'   => $admin->unreadNotifications()->count(),
        ]);  
    }

    

    //Affichage des utilisateurs administrateur
    public function users()
    {
        $users = User::all();
        return view('admins.users', compact('users'));
    }

    //Blocage d'un utilisateur
    public function block($id)
    {
        $user = User::findOrFail($id);
        $user->status = false;
        $user->save();

        return redirect()->route('admins.users')->with('success', 'Utilisateur bloqué avec succès.');
    }

    //Déblocage d'un utilisateur
    public function unblock($id)
    {
        $user = User::findOrFail($id);
        $user->status = true;
        $user->save();

        return redirect()->route('admins.users')->with('success', 'Utilisateur débloqué avec succès.');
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
