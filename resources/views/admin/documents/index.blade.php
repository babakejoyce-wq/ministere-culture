@extends('layouts.admin')

@section('title', 'Documents')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Documents officiels</h1>
        <a href="{{ route('admin.documents.create') }}"
           class="rounded bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700">
            Nouveau document
        </a>
    </div>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Direction</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Fichier</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($documents as $document)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $document->titre }}</td>
                        <td class="px-4 py-3">{{ $types[$document->type] ?? $document->type }}</td>
                        <td class="px-4 py-3">{{ $document->direction?->sigle ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $document->date_publication?->format('d/m/Y') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($document->fichier)
                                <a href="{{ asset('storage/'.$document->fichier) }}" target="_blank"
                                   class="text-blue-700 hover:underline">Ouvrir</a>
                            @else
                                <span class="text-gray-400">Aucun</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.documents.edit', $document) }}" class="text-blue-700 hover:underline">Modifier</a>
                            <form action="{{ route('admin.documents.destroy', $document) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer ce document ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucun document pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $documents->links() }}
    </div>
@endsection
