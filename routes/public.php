<?php

use App\Http\Controllers\Public\AccueilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de l'espace PUBLIC — fichier de la personne B
|--------------------------------------------------------------------------
*/

Route::get('/', [AccueilController::class, 'index'])->name('accueil');

// B : ajouter ici les autres routes publiques (actualités, agenda, galerie,
// documents, appels à projets, contact...).
