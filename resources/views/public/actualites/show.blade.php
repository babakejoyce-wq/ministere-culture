@extends('layouts.public')

@section('title', $actualite->titre . ' — Ministère de la Culture et des Industries Créatives')
@section('description', $actualite->resume)

@section('content')
    <x-page-banner :titre="$actualite->titre"
        :surtitre="($actualite->categorie?->nom ? $actualite->categorie->nom . ' · ' : '') . $actualite->date_publication->locale('fr')->translatedFormat('j F Y')" />

    <section class="mx-auto max-w-7xl px-gutter-lg py-section-sm lg:px-gutter-xl">
        <nav class="mb-gutter-lg text-body-sm text-on-surface-muted" aria-label="Fil d'Ariane">
            <a href="{{ route('accueil') }}" class="hover:text-primary hover:underline">Accueil</a> /
            <a href="{{ route('actualites.index') }}" class="hover:text-primary hover:underline">Actualités</a> /
            <span class="text-on-surface">{{ $actualite->titre }}</span>
        </nav>

        <article class="mx-auto max-w-3xl">
            <p class="font-body text-body-lg text-on-surface-muted">{{ $actualite->resume }}</p>

            @if ($actualite->image)
                <img src="{{ asset('storage/' . $actualite->image) }}" alt="{{ $actualite->titre }}"
                     class="mt-gutter-xl w-full rounded-md border border-gold/30 object-cover shadow-sm">
            @endif

            {{-- e() protège contre les attaques XSS : le HTML collé par un administrateur s'affiche comme du texte --}}
            <div class="mt-gutter-xl space-y-gutter-md font-body text-body-md leading-relaxed text-on-surface">
                {!! nl2br(e($actualite->contenu)) !!}
            </div>

            <a href="{{ route('actualites.index') }}"
               class="mt-section-sm inline-flex items-center gap-gutter-xs rounded border border-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-primary transition-colors hover:bg-primary-container">
                <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                <span>Retour aux actualités</span>
            </a>
        </article>

        @if ($autres->isNotEmpty())
            <div class="mt-section-lg">
                <h2 class="mb-gutter-lg font-headline text-headline-lg text-primary">Dans la même catégorie</h2>
                <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
                    @foreach ($autres as $autre)
                        <article class="rounded-md border border-gold/30 bg-surface-card p-gutter-lg shadow-sm transition-transform duration-card-hover hover:-translate-y-1 hover:border-gold">
                            <p class="mb-gutter-xs text-body-sm text-on-surface-muted">{{ $autre->date_publication->locale('fr')->translatedFormat('j F Y') }}</p>
                            <h3 class="font-headline text-title-md text-primary">
                                <a href="{{ route('actualites.show', $autre->id) }}" class="hover:underline">{{ $autre->titre }}</a>
                            </h3>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
