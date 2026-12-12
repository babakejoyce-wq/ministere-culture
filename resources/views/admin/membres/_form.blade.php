{{-- Formulaire partagé par create et edit. Variable optionnelle : $membre --}}
@php($membre = $membre ?? null)

<div class="space-y-5">

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="nom" class="block text-sm font-medium mb-1">Nom *</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $membre?->nom) }}"
                   class="w-full rounded border-gray-300">
            @error('nom') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="fonction" class="block text-sm font-medium mb-1">Fonction *</label>
            <input type="text" id="fonction" name="fonction" value="{{ old('fonction', $membre?->fonction) }}"
                   placeholder="Ex. : Directrice du Cinéma" class="w-full rounded border-gray-300">
            @error('fonction') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="direction_id" class="block text-sm font-medium mb-1">Direction *</label>
        <select id="direction_id" name="direction_id" class="w-full rounded border-gray-300">
            <option value="">— Choisir —</option>
            @foreach ($directions as $direction)
                <option value="{{ $direction->id }}"
                    @selected(old('direction_id', $membre?->direction_id) == $direction->id)>
                    {{ $direction->nom }}
                </option>
            @endforeach
        </select>
        @error('direction_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="photo" class="block text-sm font-medium mb-1">Photo (jpg, png, webp, 2 Mo max)</label>
        @if ($membre?->photo)
            <img src="{{ asset('storage/'.$membre->photo) }}" alt="Photo actuelle" class="h-24 rounded mb-2">
            <p class="text-xs text-gray-500 mb-2">Choisir un nouveau fichier remplace la photo actuelle.</p>
        @endif
        <input type="file" id="photo" name="photo" accept="image/*">
        @error('photo') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Enregistrer
        </button>
        <a href="{{ route('admin.membres.index') }}" class="rounded border px-4 py-2 text-sm">Annuler</a>
    </div>

</div>
