# Trois petits ajouts à la main (tes fichiers, personne A)

## 1. routes/admin.php
En haut, avec les autres « use » :
    use App\Http\Controllers\Admin\DirectionController;
    use App\Http\Controllers\Admin\MembreController;

Dans le groupe, sous les routes de la galerie :
    Route::resource('directions', DirectionController::class)
        ->except('show')
        ->parameters(['directions' => 'direction']);

    Route::resource('membres', MembreController::class)
        ->except('show')
        ->parameters(['membres' => 'membre']);

## 2. resources/views/layouts/admin.blade.php — liens du menu
Dans le <nav>, sous le lien « Œuvres » :
    <a href="{{ route('admin.directions.index') }}" class="hover:underline">Directions</a>
    <a href="{{ route('admin.membres.index') }}" class="hover:underline">Membres</a>

## 3. resources/views/layouts/admin.blade.php — message d'erreur
Juste sous le bloc @if (session('success')) ... @endif, ajouter :
    @if (session('error'))
        <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-2">{{ session('error') }}</div>
    @endif
