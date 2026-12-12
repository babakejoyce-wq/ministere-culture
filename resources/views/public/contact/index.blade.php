@extends('layouts.public')

@section('title', 'Contact — Ministère de la Culture et des Industries Créatives')
@section('description', 'Contactez les services du Ministère de la Culture et des Industries Créatives.')

@php
    // Classes communes des champs du formulaire
    $champ = 'peer w-full rounded border-outline px-gutter-md py-gutter-md text-body-md focus:border-gold focus:ring-gold';
    $etiquette = 'pointer-events-none absolute left-gutter-md top-gutter-md origin-left text-body-md text-on-surface-muted transition-all duration-200';
@endphp

@section('content')
    <x-page-banner titre="Contacter le ministère" surtitre="Accueil du public"
        description="Une question, une suggestion ? Écrivez à nos services." />

    <section class="mx-auto grid max-w-6xl grid-cols-1 gap-gutter-xl px-gutter-lg py-section-lg lg:grid-cols-12 lg:px-gutter-xl">

        <div class="flex flex-col gap-gutter-lg lg:col-span-5">
            <div class="rounded-md border border-gold/35 bg-surface-card p-gutter-lg shadow-sm">
                <h2 class="mb-gutter-sm font-headline text-title-md text-primary">Adresse postale</h2>
                <p class="text-body-md text-on-surface-muted">12, avenue des Arts<br>Cité de la Création<br><span class="text-body-sm">(adresse fictive)</span></p>
            </div>
            <div class="rounded-md border border-gold/35 bg-surface-card p-gutter-lg shadow-sm">
                <h2 class="mb-gutter-sm font-headline text-title-md text-primary">Standard &amp; presse</h2>
                <p class="text-body-md tabular-nums text-on-surface-muted">00 00 00 00 (numéro fictif)<br>contact@culture-creative.example (fictif)</p>
            </div>
            <div class="rounded-md border border-gold/35 bg-surface-card p-gutter-lg shadow-sm">
                <h2 class="mb-gutter-sm font-headline text-title-md text-primary">Horaires</h2>
                <p class="text-body-md text-on-surface-muted">Du lundi au vendredi<br>de 8 h 00 à 16 h 00</p>
            </div>
        </div>

        <div class="rounded-lg border border-gold/40 bg-surface-card p-gutter-xl shadow-sm lg:col-span-7">
            <h2 class="mb-gutter-lg font-headline text-headline-md text-primary">Écrire à nos services</h2>

            @if (session('succes'))
                <div class="success-pop py-gutter-xl text-center" role="status">
                    <span class="material-symbols-outlined mb-gutter-sm text-display-lg text-success" aria-hidden="true">mark_email_read</span>
                    <h3 class="mb-gutter-xs font-headline text-headline-md text-primary">Message envoyé avec succès</h3>
                    <p class="mb-gutter-lg text-body-md text-on-surface-muted">Nos équipes vous répondront dans les meilleurs délais.</p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs rounded border border-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-primary transition-colors hover:bg-primary-container">Envoyer un autre message</a>
                </div>
            @else
                <form method="POST" action="{{ route('contact.envoyer') }}" class="flex flex-col gap-gutter-lg" novalidate>
                    @csrf

                    {{-- Champ piège anti-robots : invisible pour les visiteurs --}}
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label for="site_web">Ne pas remplir</label>
                        <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <div class="float-field relative">
                            <input id="nom" name="nom" type="text" value="{{ old('nom') }}" required placeholder=" " class="{{ $champ }}">
                            <label for="nom" class="{{ $etiquette }}">Nom et prénom</label>
                        </div>
                        @error('nom') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="float-field relative">
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder=" " class="{{ $champ }}">
                            <label for="email" class="{{ $etiquette }}">Adresse électronique</label>
                        </div>
                        @error('email') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="float-field relative">
                            <input id="sujet" name="sujet" type="text" value="{{ old('sujet') }}" required placeholder=" " class="{{ $champ }}">
                            <label for="sujet" class="{{ $etiquette }}">Objet du message</label>
                        </div>
                        @error('sujet') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="float-field relative">
                            <textarea id="contenu" name="contenu" rows="5" required placeholder=" " class="{{ $champ }}">{{ old('contenu') }}</textarea>
                            <label for="contenu" class="{{ $etiquette }}">Votre message</label>
                        </div>
                        @error('contenu') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded border border-gold/40 bg-primary px-gutter-xl py-gutter-md font-label text-label-lg text-on-primary transition-transform duration-state-change hover:-translate-y-0.5 hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                        <span>Envoyer le message</span>
                        <span class="material-symbols-outlined" aria-hidden="true">send</span>
                    </button>
                </form>
            @endif
        </div>
    </section>
@endsection
