<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IOSAController extends Controller
{
    public function dashboard()
    {
        return view('iosa.dashboard');
    }
}