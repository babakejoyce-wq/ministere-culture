@extends('layouts.public')

@section('title', 'Agenda — Ministère de la Culture et des Industries Créatives')
@section('description', 'Agenda des festivals, concerts, salons et événements culturels du Ministère de la Culture et des Industries Créatives.')

@section('content')
    <x-page-banner titre="Agenda culturel" surtitre="Rendez-vous"
        description="Festivals, concerts, salons et rencontres : retrouvez tous les événements des industries créatives." />

    <section class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-lg py-section-sm lg:grid-cols-12 lg:px-gutter-xl">

        {{-- Calendrier visuel --}}
        <aside class="lg:col-span-4">
            <div class="rounded-md border border-gold/35 bg-surface-card p-gutter-lg shadow-sm">
                <div class="mb-gutter-md flex items-center justify-between">
                    <a href="{{ route('agenda', ['mois' => $moisPrecedent]) }}" aria-label="Mois précédent"
                       class="flex h-8 w-8 items-center justify-center rounded-full text-primary transition-colors hover:bg-gold-soft">
                        <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
                    </a>
                    <h2 class="font-headline text-title-md text-primary">{{ ucfirst($moisCalendrier->locale('fr')->translatedFormat('F Y')) }}</h2>
                    <a href="{{ route('agenda', ['mois' => $moisSuivant]) }}" aria-label="Mois suivant"
                       class="flex h-8 w-8 items-center justify-center rounded-full text-primary transition-colors hover:bg-gold-soft">
                        <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
                    </a>
                </div>

                <div class="mb-gutter-sm grid grid-cols-7 gap-gutter-xs text-center font-label text-label-sm text-on-surface-muted">
                    @foreach (['L', 'M', 'M', 'J', 'V', 'S', 'D'] as $initiale)
                        <span>{{ $initiale }}</span>
                    @endforeach
                </div>

                <div class="grid grid-cols-7 gap-gutter-xs text-center font-body text-body-sm tabular-nums">
                    @for ($vide = 0; $vide < $decalage; $vide++)
                        <span></span>
                    @endfor
                    @for ($jour = 1; $jour <= $nbJours; $jour++)
                        @php $aujourdhui = $moisCalendrier->copy()->day($jour)->isToday(); @endphp
                        @if (isset($jours[$jour]))
                            <span class="rounded-full bg-gold py-gutter-xs font-semibold text-on-gold {{ $aujourdhui ? 'ring-2 ring-primary' : '' }}" title="Événement ce jour-là">{{ $jour }}</span>
                        @elseif ($aujourdhui)
                            <span class="rounded-full bg-primary py-gutter-xs font-semibold text-on-primary">{{ $jour }}</span>
                        @else
                            <span class="py-gutter-xs">{{ $jour }}</span>
                        @endif
                    @endfor
                </div>

                <p class="mt-gutter-md flex items-center gap-gutter-sm text-body-sm text-on-surface-muted">
                    <span class="inline-block h-3 w-3 rounded-full bg-gold"></span> Jour avec un événement
                </p>
            </div>
        </aside>

        {{-- Liste des événements --}}
        <div class="lg:col-span-8">
            <nav class="mb-gutter-lg flex flex-wrap items-center gap-gutter-sm" aria-label="Période">
                <a href="{{ route('agenda') }}"
                   class="rounded-full border px-gutter-md py-gutter-sm font-label text-label-lg transition-all duration-state-change
                          {{ ! $passes && ! $moisFiltre ? 'border-gold bg-primary text-on-primary' : 'border-gold/40 bg-surface-card text-primary hover:border-gold' }}">
                    À venir
                </a>
                <a href="{{ route('agenda', ['periode' => 'passes']) }}"
                   class="rounded-full border px-gutter-md py-gutter-sm font-label text-label-lg transition-all duration-state-change
                          {{ $passes && ! $moisFiltre ? 'border-gold bg-primary text-on-primary' : 'border-gold/40 bg-surface-card text-primary hover:border-gold' }}">
                    Passés
                </a>
                @if ($moisFiltre)
                    <span class="rounded-full border border-gold bg-primary px-gutter-md py-gutter-sm font-label text-label-lg text-on-primary">
                        {{ ucfirst($moisCalendrier->locale('fr')->translatedFormat('F Y')) }}
                    </span>
                @endif
            </nav>

            <div class="flex flex-col gap-gutter-md">
                @forelse ($evenements as $evenement)
                    @php
                        $debut = $evenement->date_debut->copy()->locale('fr');
                        $fin = $evenement->date_fin?->copy()->locale('fr');
                        $plusieursJours = $fin && ! $fin->isSameDay($debut);
                    @endphp
                    <article class="flex flex-col items-start gap-gutter-lg rounded-md border border-gold/30 bg-surface-card p-gutter-lg shadow-sm transition-transform duration-card-hover hover:-translate-y-1 hover:border-gold sm:flex-row sm:items-center">
                        <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-md bg-gold text-center text-on-gold shadow-sm">
                            <span class="font-headline text-headline-md leading-none tabular-nums">{{ $debut->format('d') }}</span>
                            <span class="font-label text-label-sm uppercase">{{ $debut->translatedFormat('M') }}</span>
                        </div>
                        <div class="flex-1">
                            <p class="mb-gutter-xs font-label text-label-sm text-gold-text">
                                {{ $evenement->lieu }}@if ($evenement->direction) · {{ $evenement->direction->nom }}@endif
                            </p>
                            <h3 class="mb-gutter-xs font-headline text-title-md text-primary">{{ $evenement->titre }}</h3>
                            <p class="mb-gutter-xs font-label text-label-sm text-on-surface-muted">
                                @if ($plusieursJours)
                                    Du {{ $debut->translatedFormat('j F') }} au {{ $fin->translatedFormat('j F Y') }}
                                @else
                                    {{ ucfirst($debut->translatedFormat('l j F Y')) }} à {{ $debut->format('H\hi') }}
                                @endif
                            </p>
                            <p class="text-body-md text-on-surface-muted">{{ $evenement->description }}</p>
                        </div>
                    </article>
                @empty
                    <p class="text-on-surface-muted">
                        @if ($moisFiltre)
                            Aucun événement ce mois-ci.
                        @else
                            {{ $passes ? 'Aucun événement passé.' : 'Aucun événement à venir pour le moment.' }}
                        @endif
                    </p>
                @endforelse
            </div>

            {{ $evenements->links('vendor.pagination.public') }}
        </div>
    </section>
@endsection
