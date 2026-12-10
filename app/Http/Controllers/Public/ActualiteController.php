<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use App\Models\Categorie;
use Illuminate\Http\Request;

class ActualiteController extends Controller
{
    // Liste des actualités publiées, avec filtre par catégorie et pagination
    public function index(Request $request)
    {
        $categories = Categorie::orderBy('nom')->get();
        $categorieId = $request->query('categorie');

        $actualites = Actualite::publiees()
            ->with('categorie')
            ->when($categorieId, fn ($query) => $query->where('categorie_id', $categorieId))
            ->paginate(6)
            ->withQueryString();

        return view('public.actualites.index', compact('actualites', 'categories', 'categorieId'));
    }

    // Détail d'une actualité (404 si elle n'existe pas ou n'est pas publiée)
    public function show(int $id)
    {
        $actualite = Actualite::publiees()->with('categorie')->findOrFail($id);

        $autres = Actualite::publiees()
            ->where('id', '!=', $actualite->id)
            ->where('categorie_id', $actualite->categorie_id)
            ->take(3)
            ->get();

        return view('public.actualites.show', compact('actualite', 'autres'));
    }
}