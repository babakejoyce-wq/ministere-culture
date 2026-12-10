@extends('layouts.admin')

@section('title', 'Actualités')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Actualités</h1>
        <a href="{{ route('admin.actualites.create') }}"
           class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Nouvelle actualité
        </a>
    </div>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Catégorie</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($actualites as $actualite)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $actualite->titre }}</td>
                        <td class="px-4 py-3">{{ $actualite->categorie->nom }}</td>
                        <td class="px-4 py-3">
                            @if ($actualite->statut === 'publie')
                                <span class="rounded bg-green-100 text-green-800 px-2 py-0.5">Publié</span>
                            @else
                                <span class="rounded bg-yellow-100 text-yellow-800 px-2 py-0.5">Brouillon</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $actualite->date_publication?->format('d/m/Y') ?? '—' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.actualites.edit', $actualite) }}" class="text-blue-700 hover:underline">Modifier</a>
                            <form action="{{ route('admin.actualites.destroy', $actualite) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer cette actualité ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucune actualité pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $actualites->links() }}
    </div>
@endsection
