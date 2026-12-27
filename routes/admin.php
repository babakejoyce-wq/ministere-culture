<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ActualiteController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\EvenementController;
use App\Http\Controllers\Admin\ArtisteController;
use App\Http\Controllers\Admin\OeuvreController;
use App\Http\Controllers\Admin\DirectionController;
use App\Http\Controllers\Admin\MembreController;
use App\Http\Controllers\Admin\AppelProjetController;
use App\Http\Controllers\Admin\CandidatureController;
use App\Http\Controllers\Admin\MessageController;
/*
|--------------------------------------------------------------------------
| Routes de l'espace ADMINISTRATION — fichier de la personne A
| Accès réservé : utilisateur connecté + rôle « admin » (middleware IsAdmin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('actualites', ActualiteController::class)
            ->except('show')
            ->parameters(['actualites' => 'actualite']);
        Route::resource('evenements', EvenementController::class)
            ->except('show')
            ->parameters(['evenements' => 'evenement']);

        Route::resource('documents', DocumentController::class)
            ->except('show')
            ->parameters(['documents' => 'document']);

        Route::resource('artistes', ArtisteController::class)
            ->except('show')
            ->parameters(['artistes' => 'artiste']);

        Route::resource('oeuvres', OeuvreController::class)
            ->except('show')
            ->parameters(['oeuvres' => 'oeuvre']);

        Route::resource('directions', DirectionController::class)
            ->except('show')
            ->parameters(['directions' => 'direction']);

        Route::resource('membres', MembreController::class)
            ->except('show')
            ->parameters(['membres' => 'membre']);  
            
        Route::resource('appels-projets', AppelProjetController::class)
            ->except('show')
            ->parameters(['appels-projets' => 'appel_projet']);

        Route::resource('candidatures', CandidatureController::class)
            ->only(['index', 'show', 'destroy']);
        Route::patch('candidatures/{candidature}/statut', [CandidatureController::class, 'changerStatut'])
             ->name('candidatures.statut');

        Route::resource('messages', MessageController::class)
              ->only(['index', 'show', 'destroy']);
        Route::patch('messages/{message}/non-lu', [MessageController::class, 'marquerNonLu'])
            ->name('messages.non-lu');
    });
