<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ActualiteController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\EvenementController;
use App\Http\Controllers\Admin\ArtisteController;
use App\Http\Controllers\Admin\OeuvreController;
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
    });
