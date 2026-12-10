{{-- Formulaire partagé par create et edit. Variable optionnelle : $document --}}
@php($document = $document ?? null)

<div class="space-y-5">

    <div>
        <label for="titre" class="block text-sm font-medium mb-1">Titre *</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $document?->titre) }}"
               class="w-full rounded border-gray-300">
        @error('titre') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-3">
        <div>
            <label for="type" class="block text-sm font-medium mb-1">Type *</label>
            <select id="type" name="type" class="w-full rounded border-gray-300">
                <option value="">— Choisir —</option>
                @foreach ($types as $valeur => $libelle)
                    <option value="{{ $valeur }}" @selected(old('type', $document?->type) === $valeur)>{{ $libelle }}</option>
                @endforeach
            </select>
            @error('type') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="direction_id" class="block text-sm font-medium mb-1">Direction</label>
            <select id="direction_id" name="direction_id" class="w-full rounded border-gray-300">
                <option value="">— Aucune —</option>
                @foreach ($directions as $direction)
                    <option value="{{ $direction->id }}"
                        @selected(old('direction_id', $document?->direction_id) == $direction->id)>
                        {{ $direction->nom }}
                    </option>
                @endforeach
            </select>
            @error('direction_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date_publication" class="block text-sm font-medium mb-1">Date de publication</label>
            <input type="date" id="date_publication" name="date_publication"
                   value="{{ old('date_publication', $document?->date_publication?->format('Y-m-d')) }}"
                   class="w-full rounded border-gray-300">
            @error('date_publication') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="fichier" class="block text-sm font-medium mb-1">
            Fichier (PDF, Word, Excel, PowerPoint, 5 Mo max) {{ $document ? '' : '*' }}
        </label>
        @if ($document?->fichier)
            <p class="text-sm mb-2">
                Fichier actuel :
                <a href="{{ asset('storage/'.$document->fichier) }}" target="_blank" class="text-blue-700 hover:underline">Ouvrir</a>
                <span class="text-xs text-gray-500">(choisir un nouveau fichier le remplace)</span>
            </p>
        @endif
        <input type="file" id="fichier" name="fichier" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
        @error('fichier') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Enregistrer
        </button>
        <a href="{{ route('admin.documents.index') }}" class="rounded border px-4 py-2 text-sm">Annuler</a>
    </div>

</div>
