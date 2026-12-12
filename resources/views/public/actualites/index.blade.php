@extends('layouts.public')

@section('title', 'Actualités — Ministère de la Culture et des Industries Créatives')
@section('description', 'Toutes les actualités et communiqués du Ministère de la Culture et des Industries Créatives.')

@php
    $degrades = [
        'bg-gradient-to-br from-primary to-primary-deep',
        'bg-gradient-to-tr from-primary-deep via-primary to-gold/50',
        'bg-gradient-to-bl from-primary-hover to-primary-deep',
        'bg-gradient-to-r from-primary to-gold/40',
        'bg-gradient-to-tl from-primary-deep to-primary',
    ];
@endphp

@section('content')
    <x-page-banner titre="Actualités" surtitre="Communiqués & dossiers"
        description="Suivez les annonces, les dispositifs de soutien et la vie des industries créatives." />

    <section class="mx-auto max-w-7xl px-gutter-lg py-section-sm lg:px-gutter-xl">

        {{-- Filtres par catégorie --}}
        <nav class="mb-gutter-xl flex flex-wrap items-center gap-gutter-sm" aria-label="Filtrer par catégorie">
            <a href="{{ route('actualites.index') }}"
               class="rounded-full border px-gutter-md py-gutter-sm font-label text-label-lg transition-all duration-state-change
                      {{ $categorieId ? 'border-gold/40 bg-surface-card text-primary hover:border-gold' : 'border-gold bg-primary text-on-primary' }}">
                Toutes
            </a>
            @foreach ($categories as $categorie)
                <a href="{{ route('actualites.index', ['categorie' => $categorie->id]) }}"
                   class="rounded-full border px-gutter-md py-gutter-sm font-label text-label-lg transition-all duration-state-change
                          {{ (int) $categorieId === $categorie->id ? 'border-gold bg-primary text-on-primary' : 'border-gold/40 bg-surface-card text-primary hover:border-gold' }}">
                    {{ $categorie->nom }}
                </a>
            @endforeach
        </nav>

        {{-- Grille de cartes en cascade --}}
        <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-2 lg:grid-cols-3">
            @forelse ($actualites as $i => $actualite)
                <article class="news-card flex h-full flex-col overflow-hidden rounded-md border border-gold/30 bg-surface-card shadow-sm transition-transform duration-card-hover hover:-translate-y-1 hover:border-gold"
                         style="animation-delay: {{ $i * 60 }}ms">
                    <a href="{{ route('actualites.show', $actualite->id) }}" class="flex h-full flex-col focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                        @if ($actualite->image)
                            <img src="{{ asset('storage/' . $actualite->image) }}" alt="{{ $actualite->titre }}" class="h-40 w-full object-cover">
                        @else
                            <div class="flex h-40 items-end p-gutter-md {{ $degrades[$i % count($degrades)] }}">
                                @if ($actualite->categorie)
                                    <span class="rounded-full bg-gold px-gutter-md py-gutter-xs font-label text-label-sm text-on-gold">{{ $actualite->categorie->nom }}</span>
                                @endif
                            </div>
                        @endif
                        <div class="flex-1 p-gutter-lg">
                            @if ($actualite->image && $actualite->categorie)
                                <span class="mb-gutter-xs inline-block rounded-full bg-gold px-gutter-md py-gutter-xs font-label text-label-sm text-on-gold">{{ $actualite->categorie->nom }}</span>
                            @endif
                            <p class="mb-gutter-xs text-body-sm text-on-surface-muted">{{ $actualite->date_publication->locale('fr')->translatedFormat('j F Y') }}</p>
                            <h2 class="mb-gutter-sm font-headline text-title-md text-primary">{{ $actualite->titre }}</h2>
                            <p class="text-body-md text-on-surface-muted">{{ $actualite->resume }}</p>
                        </div>
                    </a>
                </article>
            @empty
                <p class="text-on-surface-muted md:col-span-3">Aucune actualité dans cette catégorie pour le moment.</p>
            @endforelse
        </div>

        {{ $actualites->links('vendor.pagination.public') }}
    </section>
@endsection
