<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ActualiteController;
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
        // directions, appels à projets, messages, comptes...).
    });
