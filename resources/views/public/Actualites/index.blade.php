@extends('layouts.public')

@section('title', 'Actualités — Ministère de la Culture et des Industries Créatives')
@section('description', 'Toutes les actualités et communiqués du Ministère de la Culture et des Industries Créatives.')

@section('content')
    <h1 class="titre-section">Actualités et communiqués</h1>

    {{-- Filtre par catégorie --}}
    <nav class="mb-8 flex flex-wrap gap-2" aria-label="Filtrer par catégorie">
        <a href="{{ route('actualites.index') }}"
           class="rounded-full border px-4 py-1.5 text-sm font-medium transition
                  {{ $categorieId ? 'border-gray-300 text-gray-700 hover:bg-bordeaux-50' : 'border-bordeaux-700 bg-bordeaux-700 text-white' }}">
            Toutes
        </a>
        @foreach ($categories as $categorie)
            <a href="{{ route('actualites.index', ['categorie' => $categorie->id]) }}"
               class="rounded-full border px-4 py-1.5 text-sm font-medium transition
                      {{ (int) $categorieId === $categorie->id ? 'border-bordeaux-700 bg-bordeaux-700 text-white' : 'border-gray-300 text-gray-700 hover:bg-bordeaux-50' }}">
                {{ $categorie->nom }}
            </a>
        @endforeach
    </nav>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($actualites as $actualite)
            <article class="carte flex flex-col">
                @if ($actualite->image)
                    <img src="{{ asset('storage/' . $actualite->image) }}"
                         alt="{{ $actualite->titre }}"
                         class="mb-4 h-40 w-full rounded-md object-cover">
                @else
                    <div class="mb-4 flex h-40 w-full items-center justify-center rounded-md bg-gradient-to-br from-bordeaux-700 to-bordeaux-900" aria-hidden="true">
                        <x-logo-ministere class="h-14 w-14 opacity-80" />
                    </div>
                @endif

                <div class="flex items-center gap-2 text-xs">
                    @if ($actualite->categorie)
                        <span class="rounded bg-or-100 px-2 py-0.5 font-semibold text-or-600">{{ $actualite->categorie->nom }}</span>
                    @endif
                    <time datetime="{{ $actualite->date_publication->toDateString() }}" class="text-gray-500">
                        {{ $actualite->date_publication->locale('fr')->translatedFormat('d F Y') }}
                    </time>
                </div>

                <h2 class="mt-2 text-lg font-semibold">
                    <a href="{{ route('actualites.show', $actualite->id) }}" class="hover:underline">{{ $actualite->titre }}</a>
                </h2>
                <p class="mt-2 flex-1 text-sm text-gray-600">{{ $actualite->resume }}</p>

                <a href="{{ route('actualites.show', $actualite->id) }}" class="mt-4 text-sm font-semibold text-bordeaux-700 hover:underline">
                    Lire la suite →
                </a>
            </article>
        @empty
            <p class="text-gray-500">Aucune actualité dans cette catégorie pour le moment.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $actualites->links() }}
    </div>
@endsection