@extends('layouts.public')

@section('title', 'Appels à projets — Ministère de la Culture et des Industries Créatives')
@section('description', 'Appels à projets et fonds de soutien du Ministère de la Culture et des Industries Créatives : conditions, dates limites et candidature en ligne.')

@section('content')
    <x-page-banner titre="Appels à projets" surtitre="Soutien financier"
        description="Découvrez les dispositifs ouverts aux artistes, auteurs et studios, et déposez votre candidature en ligne." />

    <section class="mx-auto max-w-7xl px-gutter-lg py-section-sm lg:px-gutter-xl">

        {{-- Appels ouverts --}}
        <h2 class="mb-gutter-lg font-headline text-headline-lg text-primary">Appels ouverts</h2>
        <div class="mb-section-sm grid grid-cols-1 gap-gutter-lg md:grid-cols-2">
            @forelse ($ouverts as $appel)
                <article class="gold-draw-card reveal-on-scroll flex flex-col rounded-md border border-gold/35 bg-surface-card p-gutter-lg shadow-sm transition-transform duration-card-hover hover:-translate-y-1">
                    <div class="mb-gutter-sm flex items-center justify-between gap-gutter-sm">
                        <span class="rounded-full bg-gold-soft px-gutter-sm py-gutter-xs font-label text-label-sm text-on-gold-soft">
                            {{ $appel->jours_restants <= 14 ? 'Clôture proche' : 'Ouvert' }}
                        </span>
                        <span class="font-label text-label-sm tabular-nums {{ $appel->jours_restants <= 14 ? 'text-error' : 'text-gold-text' }}">
                            {{ $appel->jours_restants }} jour{{ $appel->jours_restants > 1 ? 's' : '' }} restant{{ $appel->jours_restants > 1 ? 's' : '' }}
                        </span>
                    </div>
                    <h3 class="mb-gutter-xs font-headline text-title-md text-primary">{{ $appel->titre }}</h3>
                    @if ($appel->direction)
                        <p class="mb-gutter-xs font-label text-label-sm text-gold-text">{{ $appel->direction->nom }}</p>
                    @endif
                    <p class="mb-gutter-md flex-1 text-body-md text-on-surface-muted">{{ $appel->description }}</p>

                    <div class="mb-gutter-xs flex justify-between text-body-sm text-on-surface-muted">
                        <span>Ouverture : {{ $appel->date_ouverture->locale('fr')->translatedFormat('j F Y') }}</span>
                        <span>Clôture : {{ $appel->date_limite->locale('fr')->translatedFormat('j F Y') }}</span>
                    </div>
                    <div class="mb-gutter-lg h-2 w-full overflow-hidden rounded-full bg-surface-muted" role="progressbar" aria-valuenow="{{ $appel->progression }}" aria-valuemin="0" aria-valuemax="100" aria-label="Temps écoulé">
                        <div class="h-full rounded-full {{ $appel->jours_restants <= 14 ? 'bg-primary' : 'bg-gold' }}" style="width: {{ $appel->progression }}%"></div>
                    </div>

                    <a href="{{ route('appels.show', $appel->id) }}"
                       class="inline-flex items-center justify-center gap-gutter-sm rounded border border-gold/40 bg-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                        <span>Voir et candidater</span>
                        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                    </a>
                </article>
            @empty
                <p class="text-on-surface-muted md:col-span-2">Aucun appel à projets ouvert pour le moment.</p>
            @endforelse
        </div>

        {{-- Appels clos --}}
        @if ($clos->isNotEmpty())
            <h2 class="mb-gutter-lg font-headline text-headline-lg text-primary">Appels clos</h2>
            <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2">
                @foreach ($clos as $appel)
                    <article class="rounded-md border border-outline bg-surface-muted p-gutter-lg">
                        <div class="mb-gutter-sm flex items-center justify-between gap-gutter-sm">
                            <span class="rounded-full bg-outline-subtle px-gutter-sm py-gutter-xs font-label text-label-sm text-on-surface-muted">Clos</span>
                            <span class="font-label text-label-sm text-on-surface-muted">Clôturé le {{ $appel->date_limite->locale('fr')->translatedFormat('j F Y') }}</span>
                        </div>
                        <h3 class="mb-gutter-xs font-headline text-title-md text-on-surface-muted">{{ $appel->titre }}</h3>
                        <p class="text-body-md text-on-surface-muted">{{ $appel->description }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
