@extends('layouts.admin')

@section('title', 'Appels à projets')

@section('content')
    @include('admin.partials.pills')

    <div class="flex items-center justify-between mb-6">
        <h1>Appels à projets</h1>
        <a href="{{ route('admin.appels-projets.create') }}"
           class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Nouvel appel à projets
        </a>
    </div>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Direction</th>
                    <th class="px-4 py-3">Ouverture</th>
                    <th class="px-4 py-3">Date limite</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Candidatures</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($appels as $appel)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $appel->titre }}</td>
                        <td class="px-4 py-3">{{ $appel->direction->sigle ?? $appel->direction->nom }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $appel->date_ouverture->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $appel->date_limite->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            @if ($appel->statut === 'ouvert')
                                <span class="adm-pill adm-pill-ok">Ouvert</span>
                            @else
                                <span class="adm-pill adm-pill-wait">Clos</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.candidatures.index', ['appel' => $appel->id]) }}" class="text-blue-700 hover:underline">
                                {{ $appel->candidatures_count }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.appels-projets.edit', $appel) }}" class="text-blue-700 hover:underline">Modifier</a>
                            <form action="{{ route('admin.appels-projets.destroy', $appel) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer cet appel à projets et toutes ses candidatures ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">Aucun appel à projets pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $appels->links() }}
    </div>
@endsection
