{{-- Formulaire partagé par create et edit. Variable optionnelle : $appelProjet --}}
@php($appelProjet = $appelProjet ?? null)

<div class="space-y-5">

    <div>
        <label for="titre" class="block text-sm font-medium mb-1">Titre *</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $appelProjet?->titre) }}"
               class="w-full rounded border-gray-300">
        @error('titre') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Description *</label>
        <textarea id="description" name="description" rows="6"
                  class="w-full rounded border-gray-300">{{ old('description', $appelProjet?->description) }}</textarea>
        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="date_ouverture" class="block text-sm font-medium mb-1">Date d'ouverture *</label>
            <input type="date" id="date_ouverture" name="date_ouverture"
                   value="{{ old('date_ouverture', $appelProjet?->date_ouverture?->format('Y-m-d')) }}"
                   class="w-full rounded border-gray-300">
            @error('date_ouverture') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date_limite" class="block text-sm font-medium mb-1">Date limite *</label>
            <input type="date" id="date_limite" name="date_limite"
                   value="{{ old('date_limite', $appelProjet?->date_limite?->format('Y-m-d')) }}"
                   class="w-full rounded border-gray-300">
            @error('date_limite') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="statut" class="block text-sm font-medium mb-1">Statut *</label>
            <select id="statut" name="statut" class="w-full rounded border-gray-300">
                <option value="ouvert" @selected(old('statut', $appelProjet?->statut ?? 'ouvert') === 'ouvert')>Ouvert</option>
                <option value="clos" @selected(old('statut', $appelProjet?->statut) === 'clos')>Clos</option>
            </select>
            @error('statut') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="direction_id" class="block text-sm font-medium mb-1">Direction *</label>
            <select id="direction_id" name="direction_id" class="w-full rounded border-gray-300">
                <option value="">— Choisir —</option>
                @foreach ($directions as $direction)
                    <option value="{{ $direction->id }}"
                        @selected(old('direction_id', $appelProjet?->direction_id) == $direction->id)>
                        {{ $direction->nom }}
                    </option>
                @endforeach
            </select>
            @error('direction_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Enregistrer
        </button>
        <a href="{{ route('admin.appels-projets.index') }}" class="rounded border px-4 py-2 text-sm">Annuler</a>
    </div>

</div>
