# Deux petits ajouts à la main (tes fichiers, personne A)

## 1. routes/admin.php
En haut, avec les autres « use » :
    use App\Http\Controllers\Admin\DocumentController;
    use App\Http\Controllers\Admin\EvenementController;

Dans le groupe, sous la route des actualités :
    Route::resource('evenements', EvenementController::class)
        ->except('show')
        ->parameters(['evenements' => 'evenement']);

    Route::resource('documents', DocumentController::class)
        ->except('show')
        ->parameters(['documents' => 'document']);

## 2. resources/views/layouts/admin.blade.php
Dans le <nav>, sous le lien « Actualités » :
    <a href="{{ route('admin.evenements.index') }}" class="hover:underline">Événements</a>
    <a href="{{ route('admin.documents.index') }}" class="hover:underline">Documents</a>
