@extends('layouts.admin')

@section('title', 'Artistes')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Artistes</h1>
        <a href="{{ route('admin.artistes.create') }}"
           class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Nouvel artiste
        </a>
    </div>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Photo</th>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Discipline</th>
                    <th class="px-4 py-3">Œuvres</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($artistes as $artiste)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($artiste->photo)
                                <img src="{{ asset('storage/'.$artiste->photo) }}" alt="{{ $artiste->nom }}"
                                     class="h-10 w-10 rounded-full object-cover">
                            @else
                                <span class="inline-block h-10 w-10 rounded-full bg-gray-200"></span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $artiste->nom }}</td>
                        <td class="px-4 py-3">{{ $artiste->discipline }}</td>
                        <td class="px-4 py-3">{{ $artiste->oeuvres_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.artistes.edit', $artiste) }}" class="text-blue-700 hover:underline">Modifier</a>
                            <form action="{{ route('admin.artistes.destroy', $artiste) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer cet artiste et toutes ses œuvres ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucun artiste pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $artistes->links() }}
    </div>
@endsection
