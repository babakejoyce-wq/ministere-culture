@extends('layouts.public')

@section('title', 'Accueil — Ministère de la Culture et des Industries Créatives')

@section('content')
    {{-- Bandeau d'accueil --}}
    <section class="mb-12 rounded-xl bg-bordeaux-800 px-6 py-12 text-center text-white md:px-12">
        <h1 class="font-serif text-3xl font-bold !text-white md:text-4xl">Ministère de la Culture et des Industries Créatives</h1>
        <p class="mx-auto mt-4 max-w-2xl text-or-100">
            Soutenir la création, valoriser les artistes et faire rayonner les industries créatives : musique, cinéma, édition, mode, jeux vidéo.
        </p>
    </section>

    <section class="mb-12">
        <h2 class="titre-section">Dernières actualités</h2>
        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($actualites as $actualite)
                <article class="carte">
                    <h3 class="text-lg font-semibold">{{ $actualite->titre }}</h3>
                    <p class="mt-2 text-sm text-gray-600">{{ $actualite->resume }}</p>
                </article>
            @empty
                <p class="text-gray-500">Aucune actualité pour le moment.</p>
            @endforelse
        </div>
                <a href="{{ route('actualites.index') }}" class="btn btn-primary mt-6">Toutes les actualités</a>
                        <
    

    <section>
        <h2 class="titre-section">Prochains événements</h2>
        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($evenements as $evenement)
                              <article class="carte">
                    <h3 class="text-lg font-semibold">
                        <a href="{{ route('actualites.show', $actualite->id) }}" class="hover:underline">{{ $actualite->titre }}</a>
                    </h3>
                    <p class="mt-2 text-sm text-gray-600">{{ $actualite->resume }}</p>
                </article>  
            @empty
                <p class="text-gray-500">Aucun événement à venir.</p>
            @endforelse
        </div>
        </section>a href="{{ route('agenda') }}" class="btn btn-primary mt-6">Voir tout l'agenda</a>
    </section>
@endsection