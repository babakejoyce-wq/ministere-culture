<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ATTENTION : ce fichier ne se modifie plus après l'étape 0.
| Les routes publiques vont dans routes/public.php (personne B),
| les routes d'administration dans routes/admin.php (personne A).
|--------------------------------------------------------------------------
*/

// Routes Breeze (profil) : Breeze redirige vers « dashboard » après la connexion.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/public.php';
require __DIR__.'/admin.php';
require __DIR__.'/auth.php';
