<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Artiste;
use App\Models\Oeuvre;

class GalerieController extends Controller
{
    // Galerie : mosaïque des œuvres (avec visionneuse) et cartes des artistes
    public function index()
    {
        $oeuvres = Oeuvre::with('artiste')
            ->orderByDesc('annee')
            ->orderBy('titre')
            ->paginate(12);

        $artistes = Artiste::withCount('oeuvres')->orderBy('nom')->get();

        return view('public.galerie.index', compact('oeuvres', 'artistes'));
    }
}
