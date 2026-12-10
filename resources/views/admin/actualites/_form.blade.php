{{-- Formulaire partagé par create et edit. Variable optionnelle : $actualite --}}
@php($actualite = $actualite ?? null)

<div class="space-y-5">

    <div>
        <label for="titre" class="block text-sm font-medium mb-1">Titre *</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $actualite?->titre) }}"
               class="w-full rounded border-gray-300">
        @error('titre') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="resume" class="block text-sm font-medium mb-1">Résumé</label>
        <textarea id="resume" name="resume" rows="2"
                  class="w-full rounded border-gray-300">{{ old('resume', $actualite?->resume) }}</textarea>
        @error('resume') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="contenu" class="block text-sm font-medium mb-1">Contenu *</label>
        <textarea id="contenu" name="contenu" rows="8"
                  class="w-full rounded border-gray-300">{{ old('contenu', $actualite?->contenu) }}</textarea>
        @error('contenu') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-3">
        <div>
            <label for="categorie_id" class="block text-sm font-medium mb-1">Catégorie *</label>
            <select id="categorie_id" name="categorie_id" class="w-full rounded border-gray-300">
                <option value="">— Choisir —</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}"
                        @selected(old('categorie_id', $actualite?->categorie_id) == $categorie->id)>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
            @error('categorie_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="statut" class="block text-sm font-medium mb-1">Statut *</label>
            <select id="statut" name="statut" class="w-full rounded border-gray-300">
                <option value="brouillon" @selected(old('statut', $actualite?->statut ?? 'brouillon') === 'brouillon')>Brouillon</option>
                <option value="publie" @selected(old('statut', $actualite?->statut) === 'publie')>Publié</option>
            </select>
            @error('statut') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date_publication" class="block text-sm font-medium mb-1">Date de publication</label>
            <input type="date" id="date_publication" name="date_publication"
                   value="{{ old('date_publication', $actualite?->date_publication?->format('Y-m-d')) }}"
                   class="w-full rounded border-gray-300">
            @error('date_publication') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium mb-1">Image (jpg, png, webp, 2 Mo max)</label>
        @if ($actualite?->image)
            <img src="{{ asset('storage/'.$actualite->image) }}" alt="Image actuelle" class="h-24 rounded mb-2">
            <p class="text-xs text-gray-500 mb-2">Choisir un nouveau fichier remplace l'image actuelle.</p>
        @endif
        <input type="file" id="image" name="image" accept="image/*">
        @error('image') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Enregistrer
        </button>
        <a href="{{ route('admin.actualites.index') }}" class="rounded border px-4 py-2 text-sm">Annuler</a>
    </div>

</div>
