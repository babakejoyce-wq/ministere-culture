@extends('layouts.admin')

@section('title', 'Membres')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Membres de l'organigramme</h1>
        <a href="{{ route('admin.membres.create') }}"
           class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Nouveau membre
        </a>
    </div>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Photo</th>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Fonction</th>
                    <th class="px-4 py-3">Direction</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($membres as $membre)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($membre->photo)
                                <img src="{{ asset('storage/'.$membre->photo) }}" alt="{{ $membre->nom }}"
                                     class="h-10 w-10 rounded-full object-cover">
                            @else
                                <span class="inline-block h-10 w-10 rounded-full bg-gray-200"></span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $membre->nom }}</td>
                        <td class="px-4 py-3">{{ $membre->fonction }}</td>
                        <td class="px-4 py-3">{{ $membre->direction->sigle ?? $membre->direction->nom }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.membres.edit', $membre) }}" class="text-blue-700 hover:underline">Modifier</a>
                            <form action="{{ route('admin.membres.destroy', $membre) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer ce membre ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucun membre pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $membres->links() }}
    </div>
@endsection
