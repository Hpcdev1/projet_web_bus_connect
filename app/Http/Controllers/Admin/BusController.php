<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BusController extends Controller
{

    //Affichage de la liste des bus
    public function index()
    {
        return view('admins.bus.index');
    }

    //Création d'un bus
    public function create()
    {
        return view('admins.bus.create');
    }


}
