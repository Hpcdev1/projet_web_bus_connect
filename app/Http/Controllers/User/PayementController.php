<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PayementController extends Controller
{
    //
    public function step_payment()
    {
        return view('users.step_payment');
    }
}
