<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use App\Models\AppelProjet;
use App\Models\Direction;
use App\Models\Evenement;

class AccueilController extends Controller
{
    public function index()
    {
        $actualites = Actualite::publiees()->with('categorie')->take(3)->get();
        $evenements = Evenement::aVenir()->take(3)->get();
        $directions = Direction::orderBy('nom')->take(4)->get();
        // Prochain appel à projets ouvert (pour la bannière avec compte à rebours)
        $appel = AppelProjet::ouverts()->where('date_limite', '>=', today())->first();

        return view('public.accueil', compact('actualites', 'evenements', 'directions', 'appel'));
    }
}
