<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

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

        // A : ajouter ici les CRUD (actualités, événements, documents, galerie,
        // directions, appels à projets, messages, comptes...).
    });
