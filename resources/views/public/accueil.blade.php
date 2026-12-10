@extends('layouts.public')

@section('title', 'Accueil — Ministère de la Culture et des Industries Créatives')

@section('content')
    {{-- B : page d'accueil à concevoir (bandeau, mot du ministre fictif, etc.) --}}
    <h1 class="text-3xl font-bold mb-6">Ministère de la Culture et des Industries Créatives</h1>

    <section class="mb-10">
        <h2 class="text-xl font-semibold mb-3">Dernières actualités</h2>
        @forelse ($actualites as $actualite)
            <article class="mb-3">
                <h3 class="font-medium">{{ $actualite->titre }}</h3>
                <p class="text-sm text-gray-600">{{ $actualite->resume }}</p>
            </article>
        @empty
            <p class="text-gray-500">Aucune actualité pour le moment.</p>
        @endforelse
    </section>

    <section>
        <h2 class="text-xl font-semibold mb-3">Prochains événements</h2>
        @forelse ($evenements as $evenement)
            <article class="mb-3">
                <h3 class="font-medium">{{ $evenement->titre }}</h3>
                <p class="text-sm text-gray-600">
                    {{ $evenement->date_debut->format('d/m/Y') }} — {{ $evenement->lieu }}
                </p>
            </article>
        @empty
            <p class="text-gray-500">Aucun événement à venir.</p>
        @endforelse
    </section>
@endsection
