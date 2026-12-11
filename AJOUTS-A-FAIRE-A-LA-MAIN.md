# Deux petits ajouts à la main (tes fichiers, personne A)

## 1. routes/admin.php
En haut, avec les autres « use » :
    use App\Http\Controllers\Admin\ArtisteController;
    use App\Http\Controllers\Admin\OeuvreController;

Dans le groupe, sous les routes des documents :
    Route::resource('artistes', ArtisteController::class)
        ->except('show')
        ->parameters(['artistes' => 'artiste']);

    Route::resource('oeuvres', OeuvreController::class)
        ->except('show')
        ->parameters(['oeuvres' => 'oeuvre']);

## 2. resources/views/layouts/admin.blade.php
Dans le <nav>, sous le lien « Documents » :
    <a href="{{ route('admin.artistes.index') }}" class="hover:underline">Artistes</a>
    <a href="{{ route('admin.oeuvres.index') }}" class="hover:underline">Œuvres</a>
