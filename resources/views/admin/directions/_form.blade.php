{{-- Formulaire partagé par create et edit. Variable optionnelle : $direction --}}
@php($direction = $direction ?? null)

<div class="space-y-5">

    <div class="grid gap-5 sm:grid-cols-3">
        <div class="sm:col-span-2">
            <label for="nom" class="block text-sm font-medium mb-1">Nom *</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $direction?->nom) }}"
                   class="w-full rounded border-gray-300">
            @error('nom') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sigle" class="block text-sm font-medium mb-1">Sigle</label>
            <input type="text" id="sigle" name="sigle" value="{{ old('sigle', $direction?->sigle) }}"
                   class="w-full rounded border-gray-300">
            @error('sigle') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Description</label>
        <textarea id="description" name="description" rows="5"
                  class="w-full rounded border-gray-300">{{ old('description', $direction?->description) }}</textarea>
        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Enregistrer
        </button>
        <a href="{{ route('admin.directions.index') }}" class="rounded border px-4 py-2 text-sm">Annuler</a>
    </div>

</div>
