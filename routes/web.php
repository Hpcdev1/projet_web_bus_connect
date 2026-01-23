<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinations', [HomeController::class, 'destinations'])->name('destinations');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/a-propos',[HomeController::class,'aPropos'])->name('a-propos');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Auth::routes();
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::get('/register', [App\Http\Controllers\Auth\LoginController::class, 'showRegistrationForm'])->name('register');

// User::routes();
Route::get('/users/index', [DashboardController::class, 'index'])->name('users.index');
Route::get('/users/historiques', [DashboardController::class, 'historiques'])->name('users.historiques');
Route::get('/users/destinations', [DashboardController::class, 'destinations'])->name('users.destinations');
Route::get('/users/billet', [DashboardController::class, 'billet'])->name('users.billet');
Route::get('/users/profil', [DashboardController::class, 'profil'])->name('users.profil');
Route::get('/users/settings', [DashboardController::class, 'settings'])->name('users.settings');

// Admin::routes();
Route::get('/admins/dashboard', [AdminDashboardController::class, 'admin'])->name('admins.dashboard');
Route::get('/admins/destinations', [AdminDashboardController::class, 'destinations'])->name('admins.destinations');
Route::get('/admins/users', [AdminDashboardController::class, 'users'])->name('admins.users');
Route::get('/admins/reservations', [AdminDashboardController::class, 'reservations'])->name('admins.reservations');