{{-- Formulaire partagé par create et edit. Variable optionnelle : $artiste --}}
@php($artiste = $artiste ?? null)

<div class="space-y-5">

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="nom" class="block text-sm font-medium mb-1">Nom *</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $artiste?->nom) }}"
                   class="w-full rounded border-gray-300">
            @error('nom') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="discipline" class="block text-sm font-medium mb-1">Discipline *</label>
            <input type="text" id="discipline" name="discipline" value="{{ old('discipline', $artiste?->discipline) }}"
                   placeholder="Ex. : Illustration et manga" class="w-full rounded border-gray-300">
            @error('discipline') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="biographie" class="block text-sm font-medium mb-1">Biographie</label>
        <textarea id="biographie" name="biographie" rows="6"
                  class="w-full rounded border-gray-300">{{ old('biographie', $artiste?->biographie) }}</textarea>
        @error('biographie') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="photo" class="block text-sm font-medium mb-1">Photo (jpg, png, webp, 2 Mo max)</label>
        @if ($artiste?->photo)
            <img src="{{ asset('storage/'.$artiste->photo) }}" alt="Photo actuelle" class="h-24 rounded mb-2">
            <p class="text-xs text-gray-500 mb-2">Choisir un nouveau fichier remplace la photo actuelle.</p>
        @endif
        <input type="file" id="photo" name="photo" accept="image/*">
        @error('photo') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Enregistrer
        </button>
        <a href="{{ route('admin.artistes.index') }}" class="rounded border px-4 py-2 text-sm">Annuler</a>
    </div>

</div>
