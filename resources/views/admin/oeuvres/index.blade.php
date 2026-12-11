@extends('layouts.admin')

@section('title', 'Œuvres')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Œuvres de la galerie</h1>
        <a href="{{ route('admin.oeuvres.create') }}"
           class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Nouvelle œuvre
        </a>
    </div>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Image</th>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Artiste</th>
                    <th class="px-4 py-3">Année</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($oeuvres as $oeuvre)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($oeuvre->image)
                                <img src="{{ asset('storage/'.$oeuvre->image) }}" alt="{{ $oeuvre->titre }}"
                                     class="h-12 w-16 rounded object-cover">
                            @else
                                <span class="inline-block h-12 w-16 rounded bg-gray-200"></span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $oeuvre->titre }}</td>
                        <td class="px-4 py-3">{{ $oeuvre->artiste->nom }}</td>
                        <td class="px-4 py-3">{{ $oeuvre->annee ?? '—' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.oeuvres.edit', $oeuvre) }}" class="text-blue-700 hover:underline">Modifier</a>
                            <form action="{{ route('admin.oeuvres.destroy', $oeuvre) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer cette œuvre ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucune œuvre pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $oeuvres->links() }}
    </div>
@endsection
