<?php

use App\Http\Controllers\Admin\BusController;
use App\Http\Controllers\Admin\ChauffeurController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PayementController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('users/essai', [DashboardController::class, 'essai'])->name('users.essai');

//Route::get('/welcome', function () {
  //  return view('welcome');
//});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinations', [HomeController::class, 'destinations'])->name('destinations');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/a-propos',[HomeController::class,'aPropos'])->name('a-propos');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Auth::routes();
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::get('/register', [App\Http\Controllers\Auth\LoginController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [App\Http\Controllers\Auth\LoginController::class, 'register'])->name('register.post');

//Vérification email
Route::get('/verify-email/{id}/{token}', [EmailVerificationController::class, 'verify'])->name('verify.email');


// User::routes();

Route::middleware('auth')->group(function () {
    Route::get('/users/index', [DashboardController::class, 'index'])->name('users.index');
    Route::get('/users/historiques', [DashboardController::class, 'historiques'])->name('users.historiques');
    Route::get('/users/destinations', [DashboardController::class, 'destinations'])->name('users.destinations');
    Route::get('/users/billet', [DashboardController::class, 'billet'])->name('users.billet');
    Route::get('/users/profil', [DashboardController::class, 'profil'])->name('users.profil');
    Route::get('/users/settings', [DashboardController::class, 'settings'])->name('users.settings');
    Route::get('/users/step', [DashboardController::class, 'step'])->name('users.step');

    //Payement
    Route::get('/users/step_payment', [PayementController::class, 'step_payment'])->name('users.step_payment');
    Route::get('/users/payment', [DashboardController::class, 'payment'])->name('users.payment');

    //Déconnexion
    Route::post('users/logout', [AdminDashboardController::class, 'logout'])->name('users.logout');
});

// Admin::routes();
Route::middleware(['auth', IsAdmin::class])->group(function  () {
    Route::get('/admins/dashboard', [AdminDashboardController::class, 'admin'])->name('admins.dashboard');

    // Users Routes
    Route::get('/admins/users', [AdminDashboardController::class, 'users'])->name('admins.users');
    Route::patch('/admins/users/{id}/block', [AdminDashboardController::class, 'block'])->name('admins.users.block');
    Route::patch('/admins/users/{id}/unblock', [AdminDashboardController::class, 'unblock'])->name('admins.users.unblock');

    Route::get('/admins/reservations', [AdminDashboardController::class, 'reservations'])->name('admins.reservations');

    // Destinations Routes();
    Route::get('/admins/destinations/index', [DestinationController::class, 'index'])->name('admins.destinations.index');
    Route::get('/admins/destinations/create', [DestinationController::class, 'create'])->name('admins.destinations.create');
    Route::post('/admins/destinations/store', [DestinationController::class, 'store'])->name('admins.destinations.store');
    Route::delete('/admins/destinations/{id}/delete', [DestinationController::class, 'destroy'])->name('admins.destinations.delete');
    Route::patch('/admins/destinations/{id}/block', [DestinationController::class, 'block'])->name('admins.destinations.block');
    Route::patch('/admins/destinations/{id}/unblock', [DestinationController::class, 'unblock'])->name('admins.destinations.unblock');
    Route::get('/admins/destinations/{id}/edit', [DestinationController::class, 'edit'])->name('admins.destinations.edit');
    Route::put('/admins/destinations/{id}/update', [DestinationController::class, 'update'])->name('admins.destinations.update');


    //Bus Routes();
    Route::get('/admins/bus/index', [BusController::class, 'index'])->name('admins.bus.index');
    Route::get('/admins/bus/create', [BusController::class, 'create'])->name('admins.bus.create');
    Route::post('/admins/bus/store', [BusController::class, 'store'])->name('admins.bus.store');
    Route::delete('/admins/bus/{id}/delete', [BusController::class, 'destroy'])->name('admins.bus.delete');
    Route::patch('/admins/bus/{id}/block', [BusController::class, 'block'])->name('admins.bus.block');
    Route::patch('/admins/bus/{id}/unblock', [BusController::class, 'unblock'])->name('admins.bus.unblock');
    Route::get('/admins/bus/{id}/edit', [BusController::class, 'edit'])->name('admins.bus.edit');
    Route::put('/admins/bus/{id}/update', [BusController::class, 'update'])->name('admins.bus.update');

    //Chauffeur Routes();
    Route::get('/admins/chauffeurs/index', [ChauffeurController::class, 'index'])->name('admins.chauffeurs.index');
    Route::get('/admins/chauffeurs/create', [ChauffeurController::class, 'create'])->name('admins.chauffeurs.create');
    Route::post('/admins/chauffeurs/store', [ChauffeurController::class, 'store'])->name('admins.chauffeurs.store');
    Route::delete('/admins/chauffeurs/{id}/delete', [ChauffeurController::class, 'destroy'])->name('admins.chauffeurs.delete');
    Route::patch('/admins/chauffeurs/{id}/block', [ChauffeurController::class, 'block'])->name('admins.chauffeurs.block');
    Route::patch('/admins/chauffeurs/{id}/unblock', [ChauffeurController::class, 'unblock'])->name('admins.chauffeurs.unblock');
    Route::get('/admins/chauffeurs/{id}/edit', [ChauffeurController::class, 'edit'])->name('admins.chauffeurs.edit');
    Route::put('/admins/chauffeurs/{id}', [ChauffeurController::class, 'update'])->name('admins.chauffeurs.update');


    //Déconnexion
    Route::post('admins/logout', [AdminDashboardController::class, 'logout'])->name('admins.logout');
});
