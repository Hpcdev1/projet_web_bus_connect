<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\MailService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{

    protected MailService $mailService;
    protected NotificationService $notificationService;


    public function __construct(MailService $mailService, NotificationService $notificationService)
    {
        $this->mailService = $mailService;
        $this->notificationService = $notificationService;
    }

    // Affichage du formulaire de connexion
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Affichage du formulaire d'inscription
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Traitement de l'inscription
    public function register(Request $request, MailService $mailService)
    {
        // Validation des données du formulaire
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:15',
            'password' => 'required|string|min:8',
        ]);

        // Logique d'inscription (création de l'utilisateur, etc.) à implémenter ici
        $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'country_code' => $request->country_code,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
            ]);

        // Générer le lien de vérification
        $token = sha1($user->email);
        $link = route('verify.email', ['id' => $user->id, 'token' => $token]);

        // Envoyer l'email
            Mail::raw("Cliquez ici pour vérifier votre adresse email : $link", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Vérification de votre adresse email');
            });

        Auth::login($user);

        // Envoyer l'email de bienvenue et notification aux admins
        $mailService->sendWelcomeAndNotifyAdmin($user);

        // Notification aux admins
        $this->notificationService->notifyAdminsNewUser($user);


        // Redirection après inscription réussie
        return redirect()->back()->with('success', 'Inscription réussie ! Veuillez vérifier votre email pour activer votre compte.');
    }

    //Traitement de la connexion
    public function login(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        //Si le compte est inactif
        $user = User::where('email', $request->email)->first();
        if ($user && !$user->status) {
            return redirect()->back()->withErrors(['email' => 'Votre compte est bloqué. Veuillez contacter l\'administrateur.']);
        }

        //Traiter l'authentification
        if (Auth::attempt($credentials)) {
            // Authentification réussie
            switch (Auth::user()->role) {
                // Redirection vers le tableau de bord utilisateur
                case 'admin':
                return redirect()->route('admins.dashboard');

                case 'customer':
                //Redirection vers le tableau de bord admin
                return redirect()->route('users.index');
                default:
                    return redirect()->route('home');
            }
        }

        // Échec de l'authentification
        return redirect()->back()->withErrors(['email' => 'Les informations d\'identification sont incorrectes.']);
    }
}
