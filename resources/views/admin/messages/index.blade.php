@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
    @include('admin.partials.pills')

    <div class="flex items-center justify-between mb-6">
        <h1>Messages de contact</h1>
    </div>

    <div class="bg-white rounded shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Expéditeur</th>
                    <th class="px-4 py-3">Sujet</th>
                    <th class="px-4 py-3">Reçu le</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($messages as $message)
                    <tr>
                        <td class="px-4 py-3 {{ $message->lu ? '' : 'font-medium' }}">
                            @unless ($message->lu)<span class="adm-dot" title="Non lu"></span>@endunless
                            {{ $message->nom }}
                            <span class="block text-xs text-gray-500">{{ $message->email }}</span>
                        </td>
                        <td class="px-4 py-3 {{ $message->lu ? '' : 'font-medium' }}">{{ $message->sujet }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $message->date_envoi?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-blue-700 hover:underline">Lire</a>
                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer ce message ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">Aucun message pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $messages->links() }}
    </div>
@endsection
