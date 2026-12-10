{{-- Formulaire partagé par create et edit. Variable optionnelle : $evenement --}}
@php($evenement = $evenement ?? null)

<div class="space-y-5">

    <div>
        <label for="titre" class="block text-sm font-medium mb-1">Titre *</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $evenement?->titre) }}"
               class="w-full rounded border-gray-300">
        @error('titre') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Description</label>
        <textarea id="description" name="description" rows="5"
                  class="w-full rounded border-gray-300">{{ old('description', $evenement?->description) }}</textarea>
        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="lieu" class="block text-sm font-medium mb-1">Lieu</label>
        <input type="text" id="lieu" name="lieu" value="{{ old('lieu', $evenement?->lieu) }}"
               class="w-full rounded border-gray-300">
        @error('lieu') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-3">
        <div>
            <label for="date_debut" class="block text-sm font-medium mb-1">Début *</label>
            <input type="datetime-local" id="date_debut" name="date_debut"
                   value="{{ old('date_debut', $evenement?->date_debut?->format('Y-m-d\TH:i')) }}"
                   class="w-full rounded border-gray-300">
            @error('date_debut') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date_fin" class="block text-sm font-medium mb-1">Fin</label>
            <input type="datetime-local" id="date_fin" name="date_fin"
                   value="{{ old('date_fin', $evenement?->date_fin?->format('Y-m-d\TH:i')) }}"
                   class="w-full rounded border-gray-300">
            @error('date_fin') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="direction_id" class="block text-sm font-medium mb-1">Direction</label>
            <select id="direction_id" name="direction_id" class="w-full rounded border-gray-300">
                <option value="">— Aucune —</option>
                @foreach ($directions as $direction)
                    <option value="{{ $direction->id }}"
                        @selected(old('direction_id', $evenement?->direction_id) == $direction->id)>
                        {{ $direction->nom }}
                    </option>
                @endforeach
            </select>
            @error('direction_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium mb-1">Image (jpg, png, webp, 2 Mo max)</label>
        @if ($evenement?->image)
            <img src="{{ asset('storage/'.$evenement->image) }}" alt="Image actuelle" class="h-24 rounded mb-2">
            <p class="text-xs text-gray-500 mb-2">Choisir un nouveau fichier remplace l'image actuelle.</p>
        @endif
        <input type="file" id="image" name="image" accept="image/*">
        @error('image') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Enregistrer
        </button>
        <a href="{{ route('admin.evenements.index') }}" class="rounded border px-4 py-2 text-sm">Annuler</a>
    </div>

</div>
