<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppController extends Controller
{
    public function index()
    {
        return view('accueil');
    }




    public function tracking()
    {
        return view('track');
    }
}
