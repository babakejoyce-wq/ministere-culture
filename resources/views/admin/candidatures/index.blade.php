@extends('layouts.admin')

@section('title', 'Candidatures')

@section('content')
    @include('admin.partials.pills')

    <div class="flex items-center justify-between mb-6">
        <h1>Candidatures</h1>
    </div>

    <form method="GET" action="{{ route('admin.candidatures.index') }}" class="flex gap-3" style="margin:20px 0;flex-wrap:wrap;align-items:center">
        <select name="appel" class="rounded border-gray-300 text-sm">
            <option value="">Tous les appels à projets</option>
            @foreach ($appels as $appel)
                <option value="{{ $appel->id }}" @selected(request('appel') == $appel->id)>{{ $appel->titre }}</option>
            @endforeach
        </select>

        <select name="statut" class="rounded border-gray-300 text-sm">
            <option value="">Tous les statuts</option>
            @foreach ($statuts as $valeur => $libelle)
                <option value="{{ $valeur }}" @selected(request('statut') === $valeur)>{{ $libelle }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">Filtrer</button>
        @if (request()->hasAny(['appel', 'statut']))
            <a href="{{ route('admin.candidatures.index') }}" class="rounded border px-4 py-2 text-sm">Réinitialiser</a>
        @endif
    </form>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Candidat</th>
                    <th class="px-4 py-3">Projet</th>
                    <th class="px-4 py-3">Appel à projets</th>
                    <th class="px-4 py-3">Déposée le</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($candidatures as $candidature)
                    <tr>
                        <td class="px-4 py-3 font-medium">
                            {{ $candidature->nom_candidat }}
                            <span class="block text-xs text-gray-500">{{ $candidature->email }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $candidature->titre_projet }}</td>
                        <td class="px-4 py-3">{{ $candidature->appelProjet->titre }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $candidature->date_depot?->format('d/m/Y') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($candidature->statut === 'acceptee')
                                <span class="adm-pill adm-pill-ok">Acceptée</span>
                            @elseif ($candidature->statut === 'refusee')
                                <span class="adm-pill adm-pill-no">Refusée</span>
                            @else
                                <span class="adm-pill adm-pill-wait">En attente</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.candidatures.show', $candidature) }}" class="text-blue-700 hover:underline">Examiner</a>
                            <form action="{{ route('admin.candidatures.destroy', $candidature) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer cette candidature ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucune candidature pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $candidatures->links() }}
    </div>
@endsection
