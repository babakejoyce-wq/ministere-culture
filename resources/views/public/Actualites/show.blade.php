@extends('layouts.public')

@section('title', $actualite->titre . ' — Ministère de la Culture et des Industries Créatives')
@section('description', $actualite->resume)

@section('content')
    <nav class="mb-6 text-sm text-gray-500" aria-label="Fil d'Ariane">
        <a href="{{ route('accueil') }}" class="hover:underline">Accueil</a> /
        <a href="{{ route('actualites.index') }}" class="hover:underline">Actualités</a> /
        <span class="text-gray-700">{{ $actualite->titre }}</span>
    </nav>

    <article class="mx-auto max-w-3xl">
        <div class="flex items-center gap-2 text-sm">
            @if ($actualite->categorie)
                <a href="{{ route('actualites.index', ['categorie' => $actualite->categorie_id]) }}"
                   class="rounded bg-or-100 px-2 py-0.5 font-semibold text-or-600 hover:bg-or-400">
                    {{ $actualite->categorie->nom }}
                </a>
            @endif
            <time datetime="{{ $actualite->date_publication->toDateString() }}" class="text-gray-500">
                {{ $actualite->date_publication->locale('fr')->translatedFormat('d F Y') }}
            </time>
        </div>

        <h1 class="mt-3 text-3xl font-bold md:text-4xl">{{ $actualite->titre }}</h1>
        <p class="mt-4 text-lg text-gray-600">{{ $actualite->resume }}</p>

        @if ($actualite->image)
            <img src="{{ asset('storage/' . $actualite->image) }}"
                 alt="{{ $actualite->titre }}"
                 class="mt-6 w-full rounded-lg object-cover">
        @endif

        <div class="mt-8 space-y-4 leading-relaxed">
            {!! nl2br(e($actualite->contenu)) !!}
        </div>

        <a href="{{ route('actualites.index') }}" class="btn btn-outline mt-10">← Retour aux actualités</a>
    </article>

    @if ($autres->isNotEmpty())
        <section class="mx-auto mt-16 max-w-5xl">
            <h2 class="titre-section">Dans la même catégorie</h2>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($autres as $autre)
                    <article class="carte">
                        <time class="text-xs text-gray-500">{{ $autre->date_publication->locale('fr')->translatedFormat('d F Y') }}</time>
                        <h3 class="mt-1 font-semibold">
                            <a href="{{ route('actualites.show', $autre->id) }}" class="hover:underline">{{ $autre->titre }}</a>
                        </h3>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection