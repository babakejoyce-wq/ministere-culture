<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use App\Models\Evenement;

class AccueilController extends Controller
{
    public function index()
    {
        $actualites = Actualite::publiees()->take(3)->get();
        $evenements = Evenement::aVenir()->take(3)->get();

        return view('public.accueil', compact('actualites', 'evenements'));
    }
}
