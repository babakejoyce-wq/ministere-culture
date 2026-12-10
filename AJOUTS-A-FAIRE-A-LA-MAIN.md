# Deux petits ajouts à faire à la main (fichiers de la personne A)

## 1. routes/admin.php
En haut, avec les autres « use » :
    use App\Http\Controllers\Admin\ActualiteController;

Dans le groupe, à la place du commentaire « A : ajouter ici les CRUD » :
    Route::resource('actualites', ActualiteController::class)
        ->except('show')
        ->parameters(['actualites' => 'actualite']);

## 2. resources/views/layouts/admin.blade.php
Dans le <nav>, sous le lien « Tableau de bord » :
    <a href="{{ route('admin.actualites.index') }}" class="hover:underline">Actualités</a>
