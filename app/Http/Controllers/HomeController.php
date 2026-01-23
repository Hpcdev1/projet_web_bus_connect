<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //Affichage page d'accueil
    public function index()
    {
        return view('index');
    }

    //Affichage page des destinations
    public function destinations()
    {
        return view('destinations');
    }

    //Affichage page des destinations
    public function services()
    {
        return view('services');
    }

    //Affichage page a propos
    public function aPropos()
    {
        return view('a-propos');
    }

    //Affichage page contact
    public function contact()
    {
        return view('contact');
    }
}
