{{-- Formulaire partagé par create et edit. Variable optionnelle : $oeuvre --}}
@php($oeuvre = $oeuvre ?? null)

<div class="space-y-5">

    <div>
        <label for="titre" class="block text-sm font-medium mb-1">Titre *</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $oeuvre?->titre) }}"
               class="w-full rounded border-gray-300">
        @error('titre') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="artiste_id" class="block text-sm font-medium mb-1">Artiste *</label>
            <select id="artiste_id" name="artiste_id" class="w-full rounded border-gray-300">
                <option value="">— Choisir —</option>
                @foreach ($artistes as $artiste)
                    <option value="{{ $artiste->id }}"
                        @selected(old('artiste_id', $oeuvre?->artiste_id) == $artiste->id)>
                        {{ $artiste->nom }}
                    </option>
                @endforeach
            </select>
            @error('artiste_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="annee" class="block text-sm font-medium mb-1">Année</label>
            <input type="number" id="annee" name="annee" min="1900" max="2100"
                   value="{{ old('annee', $oeuvre?->annee) }}" class="w-full rounded border-gray-300">
            @error('annee') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Description</label>
        <textarea id="description" name="description" rows="4"
                  class="w-full rounded border-gray-300">{{ old('description', $oeuvre?->description) }}</textarea>
        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium mb-1">
            Image (jpg, png, webp, 4 Mo max) {{ $oeuvre ? '' : '*' }}
        </label>
        @if ($oeuvre?->image)
            <img src="{{ asset('storage/'.$oeuvre->image) }}" alt="Image actuelle" class="h-24 rounded mb-2">
            <p class="text-xs text-gray-500 mb-2">Choisir un nouveau fichier remplace l'image actuelle.</p>
        @endif
        <input type="file" id="image" name="image" accept="image/*">
        @error('image') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Enregistrer
        </button>
        <a href="{{ route('admin.oeuvres.index') }}" class="rounded border px-4 py-2 text-sm">Annuler</a>
    </div>

</div>
