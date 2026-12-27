# Un seul ajout à la main : routes/admin.php (personne A)

En haut, avec les autres « use » :
    use App\Http\Controllers\Admin\AppelProjetController;
    use App\Http\Controllers\Admin\CandidatureController;
    use App\Http\Controllers\Admin\MessageController;

Dans le groupe, sous les routes des membres :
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

Le menu et le tableau de bord affichent ces modules tout seuls dès que les routes existent.
