@extends('layouts.admin')

@section('title', 'Événements')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Événements</h1>
        <a href="{{ route('admin.evenements.create') }}"
           class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Nouvel événement
        </a>
    </div>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Lieu</th>
                    <th class="px-4 py-3">Début</th>
                    <th class="px-4 py-3">Fin</th>
                    <th class="px-4 py-3">Direction</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($evenements as $evenement)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $evenement->titre }}</td>
                        <td class="px-4 py-3">{{ $evenement->lieu ?? '—' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $evenement->date_debut->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $evenement->date_fin?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $evenement->direction?->sigle ?? '—' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.evenements.edit', $evenement) }}" class="text-blue-700 hover:underline">Modifier</a>
                            <form action="{{ route('admin.evenements.destroy', $evenement) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer cet événement ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucun événement pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $evenements->links() }}
    </div>
@endsection
