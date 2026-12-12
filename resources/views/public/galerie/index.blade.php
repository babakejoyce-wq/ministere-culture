@extends('layouts.public')

@section('title', 'Galerie — Ministère de la Culture et des Industries Créatives')
@section('description', 'Galerie des œuvres et des artistes soutenus par le Ministère de la Culture et des Industries Créatives.')

@php
    // Variété visuelle de la mosaïque (hauteurs et dégradés en alternance)
    $hauteurs = ['h-64', 'h-44', 'h-72', 'h-52'];
    $fonds = [
        'bg-gradient-to-br from-primary-deep via-primary to-gold/50',
        'bg-gradient-to-tr from-primary to-primary-hover',
        'bg-gradient-to-b from-primary-hover via-primary-deep to-primary',
        'bg-gradient-to-bl from-gold/45 via-primary to-primary-deep',
    ];
    $initiales = fn (string $nom) => collect(preg_split('/\s+/', trim($nom)))
        ->take(2)->map(fn ($mot) => mb_strtoupper(mb_substr($mot, 0, 1)))->implode('');
@endphp

@section('content')
    <x-page-banner titre="Galerie des créations" surtitre="Exposition numérique"
        description="Œuvres et artistes soutenus par le ministère : cliquez sur une œuvre pour l'agrandir." />

    {{-- Mosaïque des œuvres --}}
    <section class="mx-auto max-w-7xl px-gutter-lg py-section-sm lg:px-gutter-xl">
        <h2 class="mb-gutter-lg font-headline text-headline-lg text-primary">Œuvres en mosaïque</h2>

        @if ($oeuvres->isEmpty())
            <p class="text-on-surface-muted">Aucune œuvre pour le moment.</p>
        @else
            <div class="columns-1 gap-gutter-lg space-y-gutter-lg sm:columns-2 lg:columns-3">
                @foreach ($oeuvres as $i => $oeuvre)
                    <figure data-lb-item
                            data-title="{{ $oeuvre->titre }}"
                            data-sub="{{ $oeuvre->artiste?->nom }}{{ $oeuvre->annee ? ' · ' . $oeuvre->annee : '' }}"
                            data-text="{{ $oeuvre->description }}"
                            data-image="{{ $oeuvre->image ? asset('storage/' . $oeuvre->image) : '' }}"
                            tabindex="0" role="button" aria-label="Agrandir l'œuvre : {{ $oeuvre->titre }}"
                            class="group cursor-pointer break-inside-avoid overflow-hidden rounded-md border border-gold/30 bg-surface-card shadow-sm transition-transform duration-card-hover hover:-translate-y-1 hover:border-gold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                        @if ($oeuvre->image)
                            <img src="{{ asset('storage/' . $oeuvre->image) }}" alt="{{ $oeuvre->titre }}" class="w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="flex items-center justify-center overflow-hidden {{ $hauteurs[$i % 4] }} {{ $fonds[$i % 4] }}">
                                <svg class="h-3/4 w-3/4 transition-transform duration-500 group-hover:scale-110" viewBox="0 0 240 200" fill="none" aria-hidden="true">
                                    <circle cx="120" cy="100" r="{{ 45 + ($i % 3) * 10 }}" stroke="#ECC246" stroke-width="2"/>
                                    <path d="M55 150 Q120 {{ 35 + ($i % 4) * 12 }} 185 150" stroke="#C9A227" stroke-width="2"/>
                                </svg>
                            </div>
                        @endif
                        <figcaption class="p-gutter-md">
                            <h3 class="font-headline text-title-md text-primary">{{ $oeuvre->titre }}</h3>
                            <p class="text-body-sm text-on-surface-muted">
                                {{ $oeuvre->artiste?->nom }}@if ($oeuvre->annee) · {{ $oeuvre->annee }}@endif
                            </p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            {{ $oeuvres->links('vendor.pagination.public') }}
        @endif
    </section>

    {{-- Artistes : cartes qui se retournent --}}
    <section class="border-t border-outline-subtle bg-surface-muted px-gutter-lg py-section-lg lg:px-gutter-xl">
        <div class="mx-auto max-w-7xl">
            <h2 class="mb-gutter-sm font-headline text-headline-lg text-primary">Artistes soutenus</h2>
            <p class="mb-gutter-xl text-body-md text-on-surface-muted">Survolez ou touchez une carte pour lire la biographie de l'artiste.</p>

            <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
                @forelse ($artistes as $artiste)
                    <div class="flip-card h-64 cursor-pointer" tabindex="0" role="button" aria-label="Biographie de {{ $artiste->nom }}">
                        <div class="flip-inner h-full w-full">
                            <div class="flip-front absolute inset-0 flex flex-col items-center justify-center rounded-md border border-gold/40 bg-surface-card p-gutter-xl text-center shadow-sm">
                                @if ($artiste->photo)
                                    <img src="{{ asset('storage/' . $artiste->photo) }}" alt="{{ $artiste->nom }}" class="mb-gutter-md h-16 w-16 rounded-full border border-gold object-cover">
                                @else
                                    <div class="mb-gutter-md flex h-16 w-16 items-center justify-center rounded-full bg-primary font-headline text-headline-md text-gold">{{ $initiales($artiste->nom) }}</div>
                                @endif
                                <h3 class="font-headline text-title-md text-primary">{{ $artiste->nom }}</h3>
                                <p class="mt-gutter-xs text-body-sm text-gold-text">{{ $artiste->discipline }}</p>
                            </div>
                            <div class="flip-back absolute inset-0 flex flex-col justify-center rounded-md border border-gold bg-primary p-gutter-xl text-center text-on-primary shadow-md">
                                <h3 class="mb-gutter-sm font-headline text-title-md text-gold">{{ $artiste->nom }}</h3>
                                <p class="text-body-sm text-on-primary/90">{{ \Illuminate\Support\Str::limit($artiste->biographie, 170) }}</p>
                                <p class="mt-gutter-sm font-label text-label-sm text-gold">{{ $artiste->oeuvres_count }} œuvre{{ $artiste->oeuvres_count > 1 ? 's' : '' }} exposée{{ $artiste->oeuvres_count > 1 ? 's' : '' }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-on-surface-muted md:col-span-3">Aucun artiste pour le moment.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Visionneuse plein écran (pilotée par public.js) --}}
    <dialog id="gallery-lightbox" aria-labelledby="lb-title" class="w-full max-w-2xl overflow-hidden rounded-lg border border-gold/50 bg-primary-deep p-0 text-on-primary shadow-2xl">
        <header class="flex items-center justify-between border-b border-gold/30 p-gutter-lg">
            <div>
                <h2 id="lb-title" class="font-headline text-headline-md text-gold">Œuvre</h2>
                <p id="lb-sub" class="text-body-sm text-on-primary/80"></p>
            </div>
            <button type="button" id="lb-close" aria-label="Fermer la visionneuse" class="flex h-9 w-9 items-center justify-center rounded-full text-on-primary hover:bg-primary">
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </header>
        <div class="flex h-72 items-center justify-center bg-gradient-to-br from-primary-deep via-primary to-gold/40">
            <img id="lb-img" src="" alt="" class="hidden h-full w-full object-contain">
            <span id="lb-placeholder" class="material-symbols-outlined text-display-xl text-gold" aria-hidden="true">auto_awesome</span>
        </div>
        <p id="lb-text" class="border-t border-gold/30 px-gutter-lg py-gutter-md text-body-sm text-on-primary/85"></p>
        <footer class="flex items-center justify-between border-t border-gold/30 bg-primary-deep p-gutter-md">
            <button type="button" id="lb-prev" class="inline-flex items-center gap-gutter-xs rounded border border-gold/40 px-gutter-md py-gutter-sm text-gold hover:bg-primary">
                <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span><span>Précédent</span>
            </button>
            <span id="lb-count" class="font-label text-label-sm text-on-primary/70"></span>
            <button type="button" id="lb-next" class="inline-flex items-center gap-gutter-xs rounded border border-gold/40 px-gutter-md py-gutter-sm text-gold hover:bg-primary">
                <span>Suivant</span><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
            </button>
        </footer>
    </dialog>
@endsection
