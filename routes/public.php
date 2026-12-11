<?php

use App\Http\Controllers\Public\AccueilController;
use App\Http\Controllers\Public\ActualiteController;
use App\Http\Controllers\Public\AgendaController;
use App\Http\Controllers\Public\AppelProjetController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\DocumentController;
use App\Http\Controllers\Public\GalerieController;
use App\Http\Controllers\Public\MinistereController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de l'espace PUBLIC — fichier de la personne B
|--------------------------------------------------------------------------
*/

Route::get('/', [AccueilController::class, 'index'])->name('accueil');

// Le ministère (mission, organigramme, valeurs)
Route::get('/le-ministere', [MinistereController::class, 'index'])->name('ministere');

// Actualités
Route::get('/actualites', [ActualiteController::class, 'index'])->name('actualites.index');
Route::get('/actualites/{id}', [ActualiteController::class, 'show'])
    ->whereNumber('id')
    ->name('actualites.show');

// Agenda
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda');

// Galerie (œuvres et artistes)
Route::get('/galerie', [GalerieController::class, 'index'])->name('galerie');

// Documents officiels
Route::get('/documents', [DocumentController::class, 'index'])->name('documents');
Route::get('/documents/{id}/telecharger', [DocumentController::class, 'telecharger'])
    ->whereNumber('id')
    ->name('documents.telecharger');

// Contact : le POST est limité à 5 envois par minute (anti-spam)
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'envoyer'])
    ->middleware('throttle:5,1')
    ->name('contact.envoyer');

// Appels à projets et candidature en ligne (5 envois par minute au maximum)
Route::get('/appels-a-projets', [AppelProjetController::class, 'index'])->name('appels.index');
Route::get('/appels-a-projets/{id}', [AppelProjetController::class, 'show'])
    ->whereNumber('id')
    ->name('appels.show');
Route::post('/appels-a-projets/{id}/candidater', [AppelProjetController::class, 'candidater'])
    ->whereNumber('id')
    ->middleware('throttle:5,1')
    ->name('appels.candidater');
