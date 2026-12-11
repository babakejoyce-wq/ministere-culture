@extends('layouts.public')

@section('title', 'Documents officiels — Ministère de la Culture et des Industries Créatives')
@section('description', 'Guides, règlements et rapports du Ministère de la Culture et des Industries Créatives à télécharger.')

@php
    // Libellé et icône selon le type enregistré en base (guide, reglement, rapport...)
    $presentation = [
        'guide'     => ['Guide pratique', 'menu_book', 'bg-gold-soft text-on-gold-soft'],
        'reglement' => ['Règlement', 'gavel', 'bg-primary-container text-on-primary-container'],
        'rapport'   => ['Rapport annuel', 'analytics', 'bg-gold-soft text-on-gold-soft'],
    ];
    $infos = fn (?string $type) => $presentation[$type] ?? [ucfirst($type ?: 'Document'), 'description', 'bg-primary-container text-on-primary-container'];
@endphp

@section('content')
    <x-page-banner titre="Documents officiels" surtitre="Centre de ressources"
        description="Guides, règlements et rapports à télécharger." />

    <section class="mx-auto max-w-5xl px-gutter-lg py-section-sm lg:px-gutter-xl">

        {{-- Filtre par type --}}
        @if ($types->isNotEmpty())
            <nav class="mb-gutter-xl flex flex-wrap items-center gap-gutter-sm" aria-label="Filtrer par type">
                <a href="{{ route('documents') }}"
                   class="rounded-full border px-gutter-md py-gutter-sm font-label text-label-lg transition-all duration-state-change
                          {{ $type ? 'border-gold/40 bg-surface-card text-primary hover:border-gold' : 'border-gold bg-primary text-on-primary' }}">
                    Tous
                </a>
                @foreach ($types as $t)
                    <a href="{{ route('documents', ['type' => $t]) }}"
                       class="rounded-full border px-gutter-md py-gutter-sm font-label text-label-lg transition-all duration-state-change
                              {{ $type === $t ? 'border-gold bg-primary text-on-primary' : 'border-gold/40 bg-surface-card text-primary hover:border-gold' }}">
                        {{ $infos($t)[0] }}
                    </a>
                @endforeach
            </nav>
        @endif

        <div class="flex flex-col gap-gutter-md">
            @forelse ($documents as $document)
                @php [$libelle, $icone, $couleurs] = $infos($document->type); @endphp
                <article class="doc-card reveal-on-scroll flex flex-col items-start justify-between gap-gutter-lg rounded-md border border-gold/30 bg-surface-card p-gutter-lg shadow-sm transition-colors duration-state-change hover:border-gold sm:flex-row sm:items-center">
                    <div class="flex items-start gap-gutter-md">
                        <div class="doc-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-md transition-transform duration-state-change {{ $couleurs }}">
                            <span class="material-symbols-outlined" aria-hidden="true">{{ $icone }}</span>
                        </div>
                        <div>
                            <span class="mb-gutter-xs inline-block rounded-full px-gutter-sm py-gutter-xs font-label text-label-sm {{ $couleurs }}">{{ $libelle }}</span>
                            <h2 class="font-headline text-title-md text-primary">{{ $document->titre }}</h2>
                            <p class="mt-gutter-xs text-body-sm text-on-surface-muted">
                                @if ($document->disponible)
                                    {{ $document->format }} · {{ $document->taille }} ·
                                @endif
                                Publié le {{ $document->date_publication?->locale('fr')->translatedFormat('j F Y') }}
                                @if ($document->direction) · {{ $document->direction->nom }}@endif
                            </p>
                        </div>
                    </div>

                    @if ($document->disponible)
                        <a href="{{ route('documents.telecharger', $document->id) }}"
                           class="dl-btn inline-flex shrink-0 items-center gap-gutter-sm rounded border border-gold/40 bg-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-on-primary transition-all duration-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                            <span class="material-symbols-outlined" aria-hidden="true">download</span>
                            <span>Télécharger</span>
                        </a>
                    @else
                        <span class="inline-flex shrink-0 items-center gap-gutter-sm rounded border border-outline bg-surface-muted px-gutter-lg py-gutter-sm font-label text-label-lg text-on-surface-muted">
                            <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
                            <span>Bientôt disponible</span>
                        </span>
                    @endif
                </article>
            @empty
                <p class="text-on-surface-muted">Aucun document pour le moment.</p>
            @endforelse
        </div>

        {{ $documents->links('vendor.pagination.public') }}
    </section>
@endsection
