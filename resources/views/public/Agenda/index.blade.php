@extends('layouts.public')

@section('title', 'Agenda — Ministère de la Culture et des Industries Créatives')
@section('description', 'Agenda des festivals, concerts, salons et événements culturels du Ministère de la Culture et des Industries Créatives.')

@section('content')
    <h1 class="titre-section">Agenda des événements</h1>

    {{-- Onglets À venir / Passés --}}
    <nav class="mb-8 flex gap-2" aria-label="Période">
        <a href="{{ route('agenda') }}"
           class="rounded-full border px-4 py-1.5 text-sm font-medium transition
                  {{ $passes ? 'border-gray-300 text-gray-700 hover:bg-bordeaux-50' : 'border-bordeaux-700 bg-bordeaux-700 text-white' }}">
            À venir
        </a>
        <a href="{{ route('agenda', ['periode' => 'passes']) }}"
           class="rounded-full border px-4 py-1.5 text-sm font-medium transition
                  {{ $passes ? 'border-bordeaux-700 bg-bordeaux-700 text-white' : 'border-gray-300 text-gray-700 hover:bg-bordeaux-50' }}">
            Passés
        </a>
    </nav>

    <div class="space-y-5">
        @forelse ($evenements as $evenement)
            @php
                $debut = $evenement->date_debut->copy()->locale('fr');
                $fin = $evenement->date_fin?->copy()->locale('fr');
                $plusieursJours = $fin && ! $fin->isSameDay($debut);
            @endphp

            <article class="carte flex gap-5">
                {{-- Pastille de date --}}
                <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-lg bg-bordeaux-700 text-white">
                    <span class="text-2xl font-bold leading-none">{{ $debut->format('d') }}</span>
                    <span class="mt-1 text-xs uppercase tracking-wide text-or-100">{{ $debut->translatedFormat('M Y') }}</span>
                </div>

                <div class="flex-1">
                    <h2 class="text-lg font-semibold">{{ $evenement->titre }}</h2>

                    <p class="mt-1 text-sm font-medium text-or-600">
                        @if ($plusieursJours)
                            Du {{ $debut->translatedFormat('d F') }} au {{ $fin->translatedFormat('d F Y') }}
                        @else
                            {{ $debut->translatedFormat('l d F Y') }} à {{ $debut->format('H\hi') }}
                        @endif
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        📍 {{ $evenement->lieu }}
                        @if ($evenement->direction)
                            · Organisé par {{ $evenement->direction->nom }}
                        @endif
                    </p>

                    <p class="mt-3 text-sm text-gray-600">{{ $evenement->description }}</p>
                </div>
            </article>
        @empty
            <p class="text-gray-500">
                {{ $passes ? 'Aucun événement passé.' : 'Aucun événement à venir pour le moment.' }}
            </p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $evenements->links() }}
    </div>
@endsection