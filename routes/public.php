<?php

use App\Http\Controllers\Public\AccueilController;
use App\Http\Controllers\Public\ActualiteController;
use App\Http\Controllers\Public\AgendaController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Routes de l'espace PUBLIC — fichier de la personne B
|--------------------------------------------------------------------------
*/

Route::get('/', [AccueilController::class, 'index'])->name('accueil');

// Actualités
Route::get('/actualites', [ActualiteController::class, 'index'])->name('actualites.index');
Route::get('/actualites/{id}', [ActualiteController::class, 'show'])
    ->whereNumber('id')
    ->name('actualites.show');


    // Agenda
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda');

// B : ajouter ici les autres routes publiques (galerie, documents,
// appels à projets, contact...).

// B : ajouter ici les autres routes publiques (agenda, galerie,
// documents, appels à projets, contact...).