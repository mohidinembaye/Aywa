<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil d'AYWA (Landing page).
     */
    public function index(): View
    {
        return view('home');
    }
}
